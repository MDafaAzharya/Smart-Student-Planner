<?php

namespace Tests\Feature\User;

use App\Models\Account;
use App\Models\Admin;
use App\Models\JadwalBelajar;
use App\Models\MataKuliah;
use App\Models\Schedule;
use App\Models\Tugas;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ScheduleTest extends TestCase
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

    public function test_guest_and_admin_cannot_access_schedule_page(): void
    {
        $this->get(route('user.schedule.index'))->assertRedirect(route('login'));

        $adminAccount = Account::factory()->admin()->create();
        Admin::factory()->create(['account_id' => $adminAccount->id]);

        $this->actingAs($adminAccount)
            ->get(route('user.schedule.index'))
            ->assertStatus(403);
    }

    public function test_schedule_combines_tugas_and_jadwal_belajar_and_isolates_per_user(): void
    {
        [$accountA, $userA] = $this->createStudent('Mahasiswa A');
        [$accountB, $userB] = $this->createStudent('Mahasiswa B');

        $matkulA1 = MataKuliah::tambahMatkul([
            'user_id' => $userA->id,
            'nama_mata_kuliah' => 'Matematika',
        ]);
        $matkulA2 = MataKuliah::tambahMatkul([
            'user_id' => $userA->id,
            'nama_mata_kuliah' => 'Fisika',
        ]);
        $matkulB = MataKuliah::tambahMatkul([
            'user_id' => $userB->id,
            'nama_mata_kuliah' => 'Biologi B',
        ]);

        $anchorDate = now()->startOfMonth()->addDays(10);

        $tugasA = Tugas::tambahTugas([
            'user_id' => $userA->id,
            'id_matkul' => $matkulA1->id_mata_kuliah,
            'nama_tugas' => 'Matematika PR Bab 4',
            'jenis_tugas' => 'Tugas',
            'tempat_pengumpulan' => 'Google Classroom',
            'deadline' => $anchorDate->copy()->setTime(18, 0),
            'notes' => 'Latihan integral',
            'status' => Tugas::STATUS_BELUM,
        ]);

        $jadwalA = JadwalBelajar::tambahJadwal([
            'user_id' => $userA->id,
            'id_matakuliah' => $matkulA2->id_mata_kuliah,
            'materi' => 'Fisika Bab 3',
            'tanggal_belajar' => $anchorDate->copy()->addDay()->toDateString(),
            'durasi_belajar' => 90,
            'status' => JadwalBelajar::STATUS_BELUM,
        ]);

        // User B data in same month should never appear for User A
        Tugas::tambahTugas([
            'user_id' => $userB->id,
            'id_matkul' => $matkulB->id_mata_kuliah,
            'nama_tugas' => 'Tugas Rahasia B',
            'jenis_tugas' => 'Ujian',
            'deadline' => $anchorDate->copy()->addDays(2),
            'status' => Tugas::STATUS_BELUM,
        ]);

        $this->actingAs($accountA)
            ->get(route('user.schedule.index', ['date' => $anchorDate->toDateString()]))
            ->assertStatus(200)
            ->assertSee('Schedule')
            ->assertSee('Deadline Mendatang')
            ->assertSee('Pilih Aktivitas')
            ->assertDontSee('Tugas Rahasia B');

        // JSON response combines both tables & excludes user B
        $json = $this->actingAs($accountA)
            ->getJson(route('user.schedule.index', [
                'view' => 'month',
                'date' => $anchorDate->toDateString(),
            ]))
            ->assertStatus(200)
            ->assertJsonCount(2, 'activities')
            ->assertDontSee('Tugas Rahasia B')
            ->json();

        $titles = collect($json['activities'])->pluck('title')->all();
        $this->assertContains('Matematika PR Bab 4', $titles);
        $this->assertContains('Fisika Bab 3', $titles);

        // Filter by mata kuliah
        $this->actingAs($accountA)
            ->getJson(route('user.schedule.index', [
                'date' => $anchorDate->toDateString(),
                'matkul' => $matkulA2->id_mata_kuliah,
            ]))
            ->assertStatus(200)
            ->assertJsonCount(1, 'activities')
            ->assertJsonPath('activities.0.title', 'Fisika Bab 3');

        // Filter by tipe = tugas
        $this->actingAs($accountA)
            ->getJson(route('user.schedule.index', [
                'date' => $anchorDate->toDateString(),
                'tipe' => Schedule::JENIS_TUGAS,
            ]))
            ->assertStatus(200)
            ->assertJsonCount(1, 'activities')
            ->assertJsonPath('activities.0.title', 'Matematika PR Bab 4');

        // Week view works
        $this->actingAs($accountA)
            ->getJson(route('user.schedule.index', [
                'view' => 'week',
                'date' => $anchorDate->toDateString(),
            ]))
            ->assertStatus(200)
            ->assertJsonPath('view', 'week')
            ->assertJsonCount(7, 'days_in_range');

        // Activity detail endpoint works & enforces ownership
        $this->actingAs($accountA)
            ->getJson(route('user.schedule.detail', ['tugas', $tugasA->id]))
            ->assertStatus(200)
            ->assertJsonPath('title', 'Matematika PR Bab 4');

        $this->actingAs($accountB)
            ->getJson(route('user.schedule.detail', ['jadwal_belajar', $jadwalA->id]))
            ->assertStatus(404);
    }

    public function test_upcoming_deadlines_returns_nearest_unfinished_activities(): void
    {
        [$account, $user] = $this->createStudent();

        $matkul = MataKuliah::tambahMatkul([
            'user_id' => $user->id,
            'nama_mata_kuliah' => 'Algoritma',
        ]);

        // Past task (should not appear in upcoming deadlines)
        Tugas::tambahTugas([
            'user_id' => $user->id,
            'id_matkul' => $matkul->id_mata_kuliah,
            'nama_tugas' => 'Tugas Lampau',
            'jenis_tugas' => 'Tugas',
            'deadline' => now()->subDays(2),
            'status' => Tugas::STATUS_BELUM,
        ]);

        // Completed upcoming task (should not appear in upcoming deadlines)
        Tugas::tambahTugas([
            'user_id' => $user->id,
            'id_matkul' => $matkul->id_mata_kuliah,
            'nama_tugas' => 'Tugas Sudah Selesai',
            'jenis_tugas' => 'Tugas',
            'deadline' => now()->addDay(),
            'status' => Tugas::STATUS_SELESAI,
        ]);

        // Nearest upcoming task (+3 days) vs nearer study schedule (+1 day)
        Tugas::tambahTugas([
            'user_id' => $user->id,
            'id_matkul' => $matkul->id_mata_kuliah,
            'nama_tugas' => 'UTS Algoritma',
            'jenis_tugas' => 'UTS',
            'deadline' => now()->addDays(3)->setTime(9, 0),
            'status' => Tugas::STATUS_BELUM,
        ]);

        JadwalBelajar::tambahJadwal([
            'user_id' => $user->id,
            'id_matakuliah' => $matkul->id_mata_kuliah,
            'materi' => 'Review Sorting',
            'tanggal_belajar' => now()->addDay()->toDateString(),
            'durasi_belajar' => 60,
            'status' => JadwalBelajar::STATUS_BELUM,
        ]);

        $deadlines = Schedule::tampilkanDeadline($user);

        $this->assertCount(2, $deadlines);
        $this->assertSame('Review Sorting', $deadlines[0]['title']);
        $this->assertSame('UTS Algoritma', $deadlines[1]['title']);

        // Verify via endpoint
        $this->actingAs($account)
            ->getJson(route('user.schedule.index'))
            ->assertStatus(200)
            ->assertJsonCount(2, 'deadlines')
            ->assertJsonPath('deadlines.0.title', 'Review Sorting')
            ->assertJsonPath('deadlines.1.title', 'UTS Algoritma');
    }
}
