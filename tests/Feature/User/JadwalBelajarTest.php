<?php

namespace Tests\Feature\User;

use App\Models\Account;
use App\Models\Admin;
use App\Models\JadwalBelajar;
use App\Models\MataKuliah;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class JadwalBelajarTest extends TestCase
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

    public function test_guest_and_admin_cannot_access_jadwal_belajar_page(): void
    {
        $this->get(route('user.jadwal-belajar.index'))->assertRedirect(route('login'));

        $adminAccount = Account::factory()->admin()->create();
        Admin::factory()->create(['account_id' => $adminAccount->id]);

        $this->actingAs($adminAccount)
            ->get(route('user.jadwal-belajar.index'))
            ->assertStatus(403);
    }

    public function test_jadwal_belajar_is_isolated_per_user(): void
    {
        [$accountA, $userA] = $this->createStudent('Mahasiswa A');
        [$accountB, $userB] = $this->createStudent('Mahasiswa B');

        $matkulB = MataKuliah::tambahMatkul([
            'user_id' => $userB->id,
            'nama_mata_kuliah' => 'Kimia Organik',
        ]);

        $jadwalB = JadwalBelajar::tambahJadwal([
            'user_id' => $userB->id,
            'id_matakuliah' => $matkulB->id_mata_kuliah,
            'materi' => 'Materi Rahasia B',
            'tanggal_belajar' => now()->addDay()->toDateString(),
            'durasi_belajar' => 90,
            'status' => JadwalBelajar::STATUS_BELUM,
        ]);

        // User A cannot see User B's study schedule via DataTables AJAX
        $this->actingAs($accountA)
            ->getJson(route('user.jadwal-belajar.index', ['draw' => 1, 'start' => 0, 'length' => 10]), ['X-Requested-With' => 'XMLHttpRequest'])
            ->assertStatus(200)
            ->assertJsonPath('recordsTotal', 0)
            ->assertDontSee('Materi Rahasia B');

        // User A cannot attach User B's course
        $this->actingAs($accountA)
            ->post(route('user.jadwal-belajar.store'), [
                'id_matakuliah' => $matkulB->id_mata_kuliah,
                'materi' => 'Coba Jadwal',
                'tanggal_belajar' => now()->addDay()->toDateString(),
                'durasi_belajar' => 60,
                'status' => JadwalBelajar::STATUS_BELUM,
            ])
            ->assertSessionHasErrors('id_matakuliah');

        // User A cannot update, toggle status, or delete User B's schedule
        $this->actingAs($accountA)
            ->put(route('user.jadwal-belajar.update', $jadwalB->id), [
                'id_matakuliah' => $matkulB->id_mata_kuliah,
                'materi' => 'Diubah A',
                'tanggal_belajar' => now()->addDay()->toDateString(),
                'durasi_belajar' => 45,
                'status' => JadwalBelajar::STATUS_SELESAI,
            ])
            ->assertStatus(403);

        $this->actingAs($accountA)
            ->patchJson(route('user.jadwal-belajar.status', $jadwalB->id), [
                'status' => JadwalBelajar::STATUS_SELESAI,
            ])
            ->assertStatus(403);

        $this->actingAs($accountA)
            ->delete(route('user.jadwal-belajar.destroy', $jadwalB->id))
            ->assertStatus(403);
    }

    public function test_student_can_crud_jadwal_belajar_with_datatables_filters_and_status_toggle(): void
    {
        [$account, $user] = $this->createStudent();

        $matkul1 = MataKuliah::tambahMatkul([
            'user_id' => $user->id,
            'nama_mata_kuliah' => 'Matematika',
        ]);
        $matkul2 = MataKuliah::tambahMatkul([
            'user_id' => $user->id,
            'nama_mata_kuliah' => 'Fisika',
        ]);

        $this->actingAs($account)
            ->get(route('user.jadwal-belajar.index'))
            ->assertStatus(200)
            ->assertSee('Manajemen Jadwal Belajar')
            ->assertSee('jadwalBelajarTable');

        // Create schedule via POST
        $this->actingAs($account)
            ->post(route('user.jadwal-belajar.store'), [
                'id_matakuliah' => $matkul1->id_mata_kuliah,
                'materi' => 'Matematika PR',
                'tanggal_belajar' => now()->addDays(2)->toDateString(),
                'durasi_belajar' => 60,
                'status' => JadwalBelajar::STATUS_BELUM,
            ])
            ->assertRedirect(route('user.jadwal-belajar.index'));

        $jadwal1 = JadwalBelajar::where('user_id', $user->id)->firstOrFail();

        // Create second overdue schedule on matkul2
        JadwalBelajar::tambahJadwal([
            'user_id' => $user->id,
            'id_matakuliah' => $matkul2->id_mata_kuliah,
            'materi' => 'Fisika Bab 3',
            'tanggal_belajar' => now()->subDays(2)->toDateString(),
            'durasi_belajar' => 90,
            'status' => JadwalBelajar::STATUS_BELUM,
        ]);

        $dtColumns = [
            ['data' => 'status', 'name' => 'status', 'searchable' => 'true', 'orderable' => 'true'],
            ['data' => 'materi', 'name' => 'materi', 'searchable' => 'true', 'orderable' => 'true'],
            ['data' => 'matkul', 'name' => 'matkul', 'searchable' => 'true', 'orderable' => 'false'],
            ['data' => 'tanggal_belajar', 'name' => 'tanggal_belajar', 'searchable' => 'true', 'orderable' => 'true'],
            ['data' => 'durasi_belajar', 'name' => 'durasi_belajar', 'searchable' => 'true', 'orderable' => 'true'],
            ['data' => 'aksi', 'name' => 'aksi', 'searchable' => 'false', 'orderable' => 'false'],
        ];

        // Filter by matkul
        $this->actingAs($account)
            ->getJson(route('user.jadwal-belajar.index', [
                'draw' => 1,
                'start' => 0,
                'length' => 10,
                'matkul' => $matkul1->id_mata_kuliah,
                'columns' => $dtColumns,
            ]), ['X-Requested-With' => 'XMLHttpRequest'])
            ->assertStatus(200)
            ->assertJsonPath('recordsFiltered', 1)
            ->assertSee('Matematika PR')
            ->assertDontSee('Fisika Bab 3');

        // Filter by Terlambat & check ssp-row-urgent class
        $this->actingAs($account)
            ->getJson(route('user.jadwal-belajar.index', [
                'draw' => 2,
                'start' => 0,
                'length' => 10,
                'status' => 'Terlambat',
                'columns' => $dtColumns,
            ]), ['X-Requested-With' => 'XMLHttpRequest'])
            ->assertStatus(200)
            ->assertJsonPath('recordsFiltered', 1)
            ->assertJsonPath('data.0.DT_RowClass', 'ssp-row-urgent')
            ->assertSee('Fisika Bab 3')
            ->assertDontSee('Matematika PR');

        // Search by course name
        $this->actingAs($account)
            ->getJson(route('user.jadwal-belajar.index', [
                'draw' => 3,
                'start' => 0,
                'length' => 10,
                'search' => ['value' => 'Fisika'],
                'columns' => $dtColumns,
            ]), ['X-Requested-With' => 'XMLHttpRequest'])
            ->assertStatus(200)
            ->assertJsonPath('recordsFiltered', 1)
            ->assertSee('Fisika Bab 3');

        // Toggle status via JSON PATCH
        $this->actingAs($account)
            ->patchJson(route('user.jadwal-belajar.status', $jadwal1->id), [
                'status' => JadwalBelajar::STATUS_SELESAI,
            ])
            ->assertStatus(200)
            ->assertJsonPath('status', JadwalBelajar::STATUS_SELESAI);

        $this->assertSame(JadwalBelajar::STATUS_SELESAI, $jadwal1->fresh()->status);

        // Update schedule
        $this->actingAs($account)
            ->put(route('user.jadwal-belajar.update', $jadwal1->id), [
                'id_matakuliah' => $matkul1->id_mata_kuliah,
                'materi' => 'Matematika PR Revisi',
                'tanggal_belajar' => now()->addDays(4)->toDateString(),
                'durasi_belajar' => 120,
                'status' => JadwalBelajar::STATUS_SELESAI,
            ])
            ->assertRedirect(route('user.jadwal-belajar.index'));

        $this->assertSame('Matematika PR Revisi', $jadwal1->fresh()->materi);
        $this->assertSame(120, $jadwal1->fresh()->durasi_belajar);

        // Delete schedule
        $this->actingAs($account)
            ->delete(route('user.jadwal-belajar.destroy', $jadwal1->id))
            ->assertRedirect(route('user.jadwal-belajar.index'));

        $this->assertDatabaseMissing('jadwal_belajar', ['id' => $jadwal1->id]);
    }

    public function test_class_diagram_methods_work_on_jadwal_belajar(): void
    {
        [, $user] = $this->createStudent();

        $matkul = MataKuliah::tambahMatkul([
            'user_id' => $user->id,
            'nama_mata_kuliah' => 'Basis Data',
        ]);

        $jadwal = JadwalBelajar::tambahJadwal([
            'user_id' => $user->id,
            'id_matakuliah' => $matkul->id_mata_kuliah,
            'materi' => 'Normalisasi 3NF',
            'tanggal_belajar' => now()->addDays(3)->toDateString(),
            'durasi_belajar' => 75,
            'status' => JadwalBelajar::STATUS_BELUM,
        ]);

        $this->assertTrue($jadwal->ubahStatus(JadwalBelajar::STATUS_SELESAI));
        $this->assertSame(JadwalBelajar::STATUS_SELESAI, $jadwal->lihatJadwal()->status);
        $this->assertSame('Basis Data', $jadwal->lihatJadwal()->mataKuliah->nama_mata_kuliah);

        $this->assertTrue($jadwal->editJadwal(['materi' => 'Indexing B-Tree', 'durasi_belajar' => 90]));
        $this->assertSame('Indexing B-Tree', $jadwal->fresh()->materi);
        $this->assertSame(90, $jadwal->fresh()->durasi_belajar);

        $this->assertTrue($jadwal->hapusJadwal());
        $this->assertDatabaseMissing('jadwal_belajar', ['id' => $jadwal->id]);
    }
}
