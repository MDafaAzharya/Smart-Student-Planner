<?php

namespace Tests\Feature\User;

use App\Models\Account;
use App\Models\Admin;
use App\Models\MataKuliah;
use App\Models\Tugas;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MataKuliahAndTugasTest extends TestCase
{
    use RefreshDatabase;

    private function createStudent(string $nama = 'Mahasiswa Test'): array
    {
        $account = Account::factory()->create(['role' => Account::ROLE_USER]);
        $user = User::factory()->create([
            'account_id' => $account->id,
            'nama' => $nama,
        ]);

        return [$account, $user];
    }

    public function test_guest_and_admin_cannot_access_student_mata_kuliah_or_tugas_pages(): void
    {
        $this->get(route('user.mata-kuliah.index'))->assertRedirect(route('login'));
        $this->get(route('user.tugas.index'))->assertRedirect(route('login'));

        $adminAccount = Account::factory()->admin()->create();
        Admin::factory()->create(['account_id' => $adminAccount->id]);

        $this->actingAs($adminAccount)
            ->get(route('user.mata-kuliah.index'))
            ->assertStatus(403);

        $this->actingAs($adminAccount)
            ->get(route('user.tugas.index'))
            ->assertStatus(403);
    }

    public function test_student_can_crud_own_mata_kuliah_with_datatables_ajax(): void
    {
        [$account, $user] = $this->createStudent();

        $this->actingAs($account)
            ->get(route('user.mata-kuliah.index'))
            ->assertStatus(200)
            ->assertSee('Master Data Mata Kuliah')
            ->assertSee('Tambah Mata Kuliah')
            ->assertSee('mataKuliahTable');

        $this->actingAs($account)
            ->post(route('user.mata-kuliah.store'), [
                'nama_mata_kuliah' => 'Rekayasa Perangkat Lunak',
            ])
            ->assertRedirect(route('user.mata-kuliah.index'));

        $this->assertDatabaseHas('mata_kuliah', [
            'user_id' => $user->id,
            'nama_mata_kuliah' => 'Rekayasa Perangkat Lunak',
        ]);

        $matkul = MataKuliah::where('user_id', $user->id)->firstOrFail();

        $ajaxResponse = $this->actingAs($account)
            ->getJson(route('user.mata-kuliah.index', [
                'draw' => 1,
                'start' => 0,
                'length' => 10,
                'search' => ['value' => 'Rekayasa'],
                'columns' => [
                    ['data' => 'DT_RowIndex', 'name' => 'DT_RowIndex', 'searchable' => 'false', 'orderable' => 'false'],
                    ['data' => 'nama_mata_kuliah', 'name' => 'nama_mata_kuliah', 'searchable' => 'true', 'orderable' => 'true'],
                    ['data' => 'tugas_count', 'name' => 'tugas_count', 'searchable' => 'false', 'orderable' => 'true'],
                    ['data' => 'aksi', 'name' => 'aksi', 'searchable' => 'false', 'orderable' => 'false'],
                ],
                'order' => [['column' => 1, 'dir' => 'asc']],
            ]), ['X-Requested-With' => 'XMLHttpRequest']);

        $ajaxResponse->assertStatus(200)
            ->assertJsonPath('recordsTotal', 1)
            ->assertJsonPath('recordsFiltered', 1)
            ->assertSee('Rekayasa Perangkat Lunak');

        $this->actingAs($account)
            ->put(route('user.mata-kuliah.update', $matkul->id_mata_kuliah), [
                'nama_mata_kuliah' => 'Basis Data Lanjut',
            ])
            ->assertRedirect(route('user.mata-kuliah.index'));

        $this->assertDatabaseHas('mata_kuliah', [
            'id_mata_kuliah' => $matkul->id_mata_kuliah,
            'nama_mata_kuliah' => 'Basis Data Lanjut',
        ]);

        $this->actingAs($account)
            ->delete(route('user.mata-kuliah.destroy', $matkul->id_mata_kuliah))
            ->assertRedirect(route('user.mata-kuliah.index'));

        $this->assertDatabaseMissing('mata_kuliah', [
            'id_mata_kuliah' => $matkul->id_mata_kuliah,
        ]);
    }

    public function test_mata_kuliah_and_tugas_are_isolated_per_user(): void
    {
        [$accountA, $userA] = $this->createStudent('Mahasiswa A');
        [$accountB, $userB] = $this->createStudent('Mahasiswa B');

        $matkulB = MataKuliah::tambahMatkul([
            'user_id' => $userB->id,
            'nama_mata_kuliah' => 'Matkul Rahasia B',
        ]);

        $tugasB = Tugas::tambahTugas([
            'user_id' => $userB->id,
            'id_matkul' => $matkulB->id_mata_kuliah,
            'nama_tugas' => 'Tugas Rahasia B',
            'jenis_tugas' => 'Tugas',
            'deadline' => now()->addDays(3),
            'status' => Tugas::STATUS_BELUM,
        ]);

        // User A's DataTables requests return 0 records
        $this->actingAs($accountA)
            ->getJson(route('user.mata-kuliah.index', ['draw' => 1, 'start' => 0, 'length' => 10]), ['X-Requested-With' => 'XMLHttpRequest'])
            ->assertStatus(200)
            ->assertJsonPath('recordsTotal', 0)
            ->assertDontSee('Matkul Rahasia B');

        $this->actingAs($accountA)
            ->getJson(route('user.tugas.index', ['draw' => 1, 'start' => 0, 'length' => 10]), ['X-Requested-With' => 'XMLHttpRequest'])
            ->assertStatus(200)
            ->assertJsonPath('recordsTotal', 0)
            ->assertDontSee('Tugas Rahasia B');

        // User A cannot modify or delete User B's course
        $this->actingAs($accountA)
            ->put(route('user.mata-kuliah.update', $matkulB->id_mata_kuliah), [
                'nama_mata_kuliah' => 'Diubah A',
            ])
            ->assertStatus(403);

        $this->actingAs($accountA)
            ->delete(route('user.mata-kuliah.destroy', $matkulB->id_mata_kuliah))
            ->assertStatus(403);

        // User A cannot assign User B's course when creating a task
        $this->actingAs($accountA)
            ->post(route('user.tugas.store'), [
                'id_matkul' => $matkulB->id_mata_kuliah,
                'nama_tugas' => 'Tugas Coba',
                'jenis_tugas' => 'Tugas',
                'deadline' => now()->addDay()->format('Y-m-d\TH:i'),
                'status' => Tugas::STATUS_BELUM,
            ])
            ->assertSessionHasErrors('id_matkul');

        // User A cannot edit, change status, or delete User B's task
        $this->actingAs($accountA)
            ->patch(route('user.tugas.status', $tugasB->id), [
                'status' => Tugas::STATUS_SELESAI,
            ])
            ->assertStatus(403);

        $this->actingAs($accountA)
            ->delete(route('user.tugas.destroy', $tugasB->id))
            ->assertStatus(403);
    }

    public function test_student_can_crud_tugas_with_files_status_and_datatables_filters(): void
    {
        Storage::fake('local');

        [$account, $user] = $this->createStudent();

        $matkul1 = MataKuliah::tambahMatkul([
            'user_id' => $user->id,
            'nama_mata_kuliah' => 'Matematika',
        ]);
        $matkul2 = MataKuliah::tambahMatkul([
            'user_id' => $user->id,
            'nama_mata_kuliah' => 'Fisika',
        ]);

        // Page renders DataTables container without inline "Klik untuk menambah tugas baru" row
        $this->actingAs($account)
            ->get(route('user.tugas.index'))
            ->assertStatus(200)
            ->assertSee('tugasTable')
            ->assertDontSee('Klik untuk menambah tugas baru');

        // Store task with file uploads
        $response = $this->actingAs($account)
            ->post(route('user.tugas.store'), [
                'id_matkul' => $matkul1->id_mata_kuliah,
                'nama_tugas' => 'Matematika PR Bab 4',
                'jenis_tugas' => 'Tugas',
                'tempat_pengumpulan' => 'Google Classroom',
                'deadline' => now()->addDays(2)->format('Y-m-d\TH:i'),
                'notes' => 'Latihan soal integral',
                'file_tugas' => UploadedFile::fake()->create('PR_Bab4.pdf', 120, 'application/pdf'),
                'file_jawaban_tugas' => UploadedFile::fake()->create('Jawaban_Bab4.pdf', 100, 'application/pdf'),
                'status' => Tugas::STATUS_PROSES,
            ]);

        $response->assertRedirect(route('user.tugas.index'));

        $tugas = Tugas::where('user_id', $user->id)->firstOrFail();
        $this->assertNotNull($tugas->file_tugas);
        $this->assertNotNull($tugas->file_jawaban_tugas);
        Storage::disk('local')->assertExists($tugas->file_tugas);
        Storage::disk('local')->assertExists($tugas->file_jawaban_tugas);

        // Download own files
        $this->actingAs($account)
            ->get(route('user.tugas.download', [$tugas->id, 'tugas']))
            ->assertStatus(200);

        // Create second overdue task on matkul2
        Tugas::tambahTugas([
            'user_id' => $user->id,
            'id_matkul' => $matkul2->id_mata_kuliah,
            'nama_tugas' => 'Fisika Kuis Bab 3',
            'jenis_tugas' => 'Kuis',
            'tempat_pengumpulan' => 'Quizizz',
            'deadline' => now()->subDay(),
            'notes' => 'Terlambat dikumpulkan',
            'status' => Tugas::STATUS_TERLAMBAT,
        ]);

        $dtColumns = [
            ['data' => 'DT_RowIndex', 'name' => 'DT_RowIndex', 'searchable' => 'false', 'orderable' => 'false'],
            ['data' => 'nama_tugas', 'name' => 'tugas.nama_tugas', 'searchable' => 'true', 'orderable' => 'true'],
            ['data' => 'jenis_tugas', 'name' => 'jenis_tugas', 'searchable' => 'true', 'orderable' => 'true'],
            ['data' => 'tempat_pengumpulan', 'name' => 'tempat_pengumpulan', 'searchable' => 'true', 'orderable' => 'true'],
            ['data' => 'deadline', 'name' => 'deadline', 'searchable' => 'true', 'orderable' => 'true'],
            ['data' => 'notes', 'name' => 'notes', 'searchable' => 'true', 'orderable' => 'true'],
            ['data' => 'file_tugas', 'name' => 'file_tugas', 'searchable' => 'false', 'orderable' => 'false'],
            ['data' => 'file_jawaban_tugas', 'name' => 'file_jawaban_tugas', 'searchable' => 'false', 'orderable' => 'false'],
            ['data' => 'status', 'name' => 'status', 'searchable' => 'true', 'orderable' => 'true'],
            ['data' => 'aksi', 'name' => 'aksi', 'searchable' => 'false', 'orderable' => 'false'],
        ];

        // Yajra DataTables filter by matkul
        $this->actingAs($account)
            ->getJson(route('user.tugas.index', [
                'draw' => 1,
                'start' => 0,
                'length' => 10,
                'matkul' => $matkul1->id_mata_kuliah,
                'columns' => $dtColumns,
            ]), ['X-Requested-With' => 'XMLHttpRequest'])
            ->assertStatus(200)
            ->assertJsonPath('recordsFiltered', 1)
            ->assertSee('Matematika PR Bab 4')
            ->assertDontSee('Fisika Kuis Bab 3');

        // Yajra DataTables filter by status + urgent row class check
        $this->actingAs($account)
            ->getJson(route('user.tugas.index', [
                'draw' => 2,
                'start' => 0,
                'length' => 10,
                'status' => Tugas::STATUS_TERLAMBAT,
                'columns' => $dtColumns,
            ]), ['X-Requested-With' => 'XMLHttpRequest'])
            ->assertStatus(200)
            ->assertJsonPath('recordsFiltered', 1)
            ->assertJsonPath('data.0.DT_RowClass', 'ssp-row-urgent')
            ->assertSee('Fisika Kuis Bab 3')
            ->assertDontSee('Matematika PR Bab 4');

        // Yajra DataTables search by mata kuliah name
        $this->actingAs($account)
            ->getJson(route('user.tugas.index', [
                'draw' => 3,
                'start' => 0,
                'length' => 10,
                'search' => ['value' => 'Fisika'],
                'columns' => $dtColumns,
            ]), ['X-Requested-With' => 'XMLHttpRequest'])
            ->assertStatus(200)
            ->assertJsonPath('recordsFiltered', 1)
            ->assertSee('Fisika Kuis Bab 3');

        // Quick status change via JSON
        $this->actingAs($account)
            ->patchJson(route('user.tugas.status', $tugas->id), [
                'status' => Tugas::STATUS_SELESAI,
            ])
            ->assertStatus(200)
            ->assertJsonPath('status', Tugas::STATUS_SELESAI);

        $this->assertSame(Tugas::STATUS_SELESAI, $tugas->fresh()->status);

        // Update task
        $this->actingAs($account)
            ->put(route('user.tugas.update', $tugas->id), [
                'id_matkul' => $matkul1->id_mata_kuliah,
                'nama_tugas' => 'Matematika PR Bab 4 Revisi',
                'jenis_tugas' => 'Tugas',
                'tempat_pengumpulan' => 'LMS',
                'deadline' => now()->addDays(4)->format('Y-m-d\TH:i'),
                'notes' => 'Sudah direvisi',
                'status' => Tugas::STATUS_SELESAI,
            ])
            ->assertRedirect(route('user.tugas.index'));

        $this->assertSame('Matematika PR Bab 4 Revisi', $tugas->fresh()->nama_tugas);

        // Delete task cleans up files
        $storedFile = $tugas->file_tugas;
        $this->actingAs($account)
            ->delete(route('user.tugas.destroy', $tugas->id))
            ->assertRedirect(route('user.tugas.index'));

        $this->assertDatabaseMissing('tugas', ['id' => $tugas->id]);
        Storage::disk('local')->assertMissing($storedFile);
    }

    public function test_class_diagram_methods_work_on_mata_kuliah_and_tugas(): void
    {
        [, $user] = $this->createStudent();

        $matkul = MataKuliah::tambahMatkul([
            'user_id' => $user->id,
            'nama_mata_kuliah' => 'Algoritma & Struktur Data',
        ]);

        $this->assertTrue($matkul->editMatkul(['nama_mata_kuliah' => 'Struktur Data']));
        $this->assertSame('Struktur Data', $matkul->lihatMatkul()->nama_mata_kuliah);

        $tugas = Tugas::tambahTugas([
            'user_id' => $user->id,
            'id_matkul' => $matkul->id_mata_kuliah,
            'nama_tugas' => 'Implementasi Stack',
            'jenis_tugas' => 'Praktikum',
            'deadline' => now()->addDays(5),
            'status' => Tugas::STATUS_BELUM,
        ]);

        $this->assertTrue($tugas->ubahStatus(Tugas::STATUS_PROSES));
        $this->assertSame(Tugas::STATUS_PROSES, $tugas->lihatTugas()->status);
        $this->assertSame('Struktur Data', $tugas->lihatTugas()->mataKuliah->nama_mata_kuliah);

        $this->assertTrue($tugas->editTugas(['nama_tugas' => 'Implementasi Queue']));
        $this->assertSame('Implementasi Queue', $tugas->fresh()->nama_tugas);

        $this->assertTrue($tugas->hapusTugas());
        $this->assertTrue($matkul->hapusMatkul());
    }
}
