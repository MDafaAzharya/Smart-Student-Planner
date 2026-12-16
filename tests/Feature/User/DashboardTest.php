<?php

namespace Tests\Feature\User;

use App\Models\Account;
use App\Models\JadwalBelajar;
use App\Models\MataKuliah;
use App\Models\Tugas;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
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

    public function test_dashboard_displays_real_user_data_and_quick_action_to_schedule(): void
    {
        [$accountA, $userA] = $this->createStudent('Budi Mahasiswa');
        [, $userB] = $this->createStudent('Siti Rahasia');

        $matkulA = MataKuliah::tambahMatkul([
            'user_id' => $userA->id,
            'nama_mata_kuliah' => 'Rekayasa Perangkat Lunak',
        ]);
        $matkulB = MataKuliah::tambahMatkul([
            'user_id' => $userB->id,
            'nama_mata_kuliah' => 'Matkul Rahasia B',
        ]);

        Tugas::tambahTugas([
            'user_id' => $userA->id,
            'id_matkul' => $matkulA->id_mata_kuliah,
            'nama_tugas' => 'Laporan Sprint 1',
            'jenis_tugas' => 'Tugas',
            'tempat_pengumpulan' => 'Google Classroom',
            'deadline' => now()->addDays(2),
            'status' => Tugas::STATUS_PROSES,
        ]);

        Tugas::tambahTugas([
            'user_id' => $userA->id,
            'id_matkul' => $matkulA->id_mata_kuliah,
            'nama_tugas' => 'Quiz UML',
            'jenis_tugas' => 'Kuis',
            'tempat_pengumpulan' => 'Quizizz',
            'deadline' => now()->subDay(),
            'status' => Tugas::STATUS_TERLAMBAT,
        ]);

        Tugas::tambahTugas([
            'user_id' => $userA->id,
            'id_matkul' => $matkulA->id_mata_kuliah,
            'nama_tugas' => 'Ringkasan Agile',
            'jenis_tugas' => 'Tugas',
            'deadline' => now()->subDays(3),
            'status' => Tugas::STATUS_SELESAI,
        ]);

        JadwalBelajar::tambahJadwal([
            'user_id' => $userA->id,
            'id_matakuliah' => $matkulA->id_mata_kuliah,
            'materi' => 'Belajar Use Case Diagram',
            'tanggal_belajar' => today()->toDateString(),
            'durasi_belajar' => 75,
            'status' => JadwalBelajar::STATUS_BELUM,
        ]);

        // User B's task must not leak into User A's dashboard
        Tugas::tambahTugas([
            'user_id' => $userB->id,
            'id_matkul' => $matkulB->id_mata_kuliah,
            'nama_tugas' => 'Tugas Rahasia B',
            'jenis_tugas' => 'Tugas',
            'deadline' => now()->addDay(),
            'status' => Tugas::STATUS_BELUM,
        ]);

        $response = $this->actingAs($accountA)->get(route('dashboard'));

        $response->assertStatus(200)
            ->assertViewIs('dashboard.pages.user.index')
            ->assertViewHas('totalTugas', 3)
            ->assertViewHas('selesaiCount', 1)
            ->assertViewHas('prosesCount', 1)
            ->assertViewHas('perluPerhatianCount', 1)
            ->assertSee('Laporan Sprint 1')
            ->assertSee('Belajar Use Case Diagram')
            ->assertSee('Rekayasa Perangkat Lunak')
            ->assertSee('Lihat Schedule Lengkap')
            ->assertSee(route('user.schedule.index'))
            ->assertSee('Budi Mahasiswa')
            ->assertDontSee('Mini Calendar')
            ->assertDontSee('Progress belajar')
            ->assertDontSee('Tugas Rahasia B')
            ->assertDontSee('Matkul Rahasia B');
    }
}
