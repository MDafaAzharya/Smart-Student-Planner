<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class Schedule
{
    public const JENIS_TUGAS = 'tugas';
    public const JENIS_JADWAL_BELAJAR = 'jadwal_belajar';

    public int $id_matkul;
    public string $jenis_aktivitas;
    public int $id_aktivitas;
    public CarbonInterface $tanggal;

    /**
     * @param  array{id_matkul: int, jenis_aktivitas: string, id_aktivitas: int, tanggal: CarbonInterface}  $attributes
     */
    public function __construct(array $attributes = [])
    {
        $this->id_matkul = (int) ($attributes['id_matkul'] ?? 0);
        $this->jenis_aktivitas = (string) ($attributes['jenis_aktivitas'] ?? self::JENIS_TUGAS);
        $this->id_aktivitas = (int) ($attributes['id_aktivitas'] ?? 0);
        $this->tanggal = $attributes['tanggal'] ?? now();
    }

    /**
     * Retrieve combined calendar activities (tasks + study schedules) within a date range.
     *
     * @return Collection<int, array<string, mixed>>
     */
    public static function tampilkanKalender(
        User $user,
        CarbonInterface $start,
        CarbonInterface $end,
        ?int $matkulId = null,
        ?string $waktuFilter = null,
        ?string $tipeFilter = null
    ): Collection {
        $items = collect();

        if ($tipeFilter !== self::JENIS_JADWAL_BELAJAR) {
            $tugasQuery = Tugas::query()
                ->with('mataKuliah')
                ->where('user_id', $user->id)
                ->whereBetween('deadline', [$start->copy()->startOfDay(), $end->copy()->endOfDay()]);

            if ($matkulId !== null) {
                $tugasQuery->where('id_matkul', $matkulId);
            }

            self::applyWaktuFilterToTugas($tugasQuery, $waktuFilter);

            foreach ($tugasQuery->orderBy('deadline')->get() as $tugas) {
                $items->push(self::formatTugasActivity($tugas));
            }
        }

        if ($tipeFilter !== self::JENIS_TUGAS) {
            $items = $items->merge(
                self::tampilkanJadwalBelajar($user, $start, $end, $matkulId, $waktuFilter)
            );
        }

        return $items
            ->sortBy('sort_timestamp')
            ->values();
    }

    /**
     * Retrieve upcoming nearest deadlines/activities from today for the user.
     *
     * @return Collection<int, array<string, mixed>>
     */
    public static function tampilkanDeadline(
        User $user,
        ?int $matkulId = null,
        ?int $limit = 5,
        ?string $tipeFilter = null
    ): Collection {
        $todayStart = now()->startOfDay();
        $items = collect();

        if ($tipeFilter !== self::JENIS_JADWAL_BELAJAR) {
            $tugasQuery = Tugas::query()
                ->with('mataKuliah')
                ->where('user_id', $user->id)
                ->where('status', '!=', Tugas::STATUS_SELESAI)
                ->where('deadline', '>=', $todayStart)
                ->orderBy('deadline');

            if ($matkulId !== null) {
                $tugasQuery->where('id_matkul', $matkulId);
            }

            foreach ($tugasQuery->get() as $tugas) {
                $items->push(self::formatTugasActivity($tugas));
            }
        }

        if ($tipeFilter !== self::JENIS_TUGAS) {
            $jadwalQuery = JadwalBelajar::query()
                ->with('mataKuliah')
                ->where('user_id', $user->id)
                ->where('status', '!=', JadwalBelajar::STATUS_SELESAI)
                ->whereDate('tanggal_belajar', '>=', $todayStart->toDateString())
                ->orderBy('tanggal_belajar');

            if ($matkulId !== null) {
                $jadwalQuery->where('id_matakuliah', $matkulId);
            }

            foreach ($jadwalQuery->get() as $jadwal) {
                $items->push(self::formatJadwalActivity($jadwal));
            }
        }

        $sorted = $items->sortBy('sort_timestamp')->values();

        return $limit !== null ? $sorted->take($limit)->values() : $sorted;
    }

    /**
     * Retrieve study schedule activities within a date range.
     *
     * @return Collection<int, array<string, mixed>>
     */
    public static function tampilkanJadwalBelajar(
        User $user,
        CarbonInterface $start,
        CarbonInterface $end,
        ?int $matkulId = null,
        ?string $waktuFilter = null
    ): Collection {
        $query = JadwalBelajar::query()
            ->with('mataKuliah')
            ->where('user_id', $user->id)
            ->whereDate('tanggal_belajar', '>=', $start->toDateString())
            ->whereDate('tanggal_belajar', '<=', $end->toDateString())
            ->orderBy('tanggal_belajar');

        if ($matkulId !== null) {
            $query->where('id_matakuliah', $matkulId);
        }

        if ($waktuFilter === 'Mendatang') {
            $query->whereDate('tanggal_belajar', '>=', today());
        } elseif ($waktuFilter === 'Lalu') {
            $query->whereDate('tanggal_belajar', '<', today());
        } elseif ($waktuFilter === 'Terlambat') {
            $query->where('status', JadwalBelajar::STATUS_BELUM)
                ->whereDate('tanggal_belajar', '<', today());
        }

        return $query->get()->map(fn (JadwalBelajar $jadwal) => self::formatJadwalActivity($jadwal));
    }

    /**
     * Retrieve full activity detail for a specific task or study schedule owned by the user.
     *
     * @return array<string, mixed>|null
     */
    public static function lihatDetailAktivitas(User $user, string $jenisAktivitas, int $idAktivitas): ?array
    {
        if ($jenisAktivitas === self::JENIS_TUGAS) {
            $tugas = Tugas::query()
                ->with('mataKuliah')
                ->where('user_id', $user->id)
                ->find($idAktivitas);

            return $tugas ? self::formatTugasActivity($tugas) : null;
        }

        if ($jenisAktivitas === self::JENIS_JADWAL_BELAJAR) {
            $jadwal = JadwalBelajar::query()
                ->with('mataKuliah')
                ->where('user_id', $user->id)
                ->find($idAktivitas);

            return $jadwal ? self::formatJadwalActivity($jadwal) : null;
        }

        return null;
    }

    /**
     * Apply time category filter to a Tugas query.
     */
    private static function applyWaktuFilterToTugas($query, ?string $waktuFilter): void
    {
        $now = now();

        if ($waktuFilter === 'Mendatang') {
            $query->where('deadline', '>=', $now);
        } elseif ($waktuFilter === 'Lalu') {
            $query->where('deadline', '<', $now);
        } elseif ($waktuFilter === 'Terlambat') {
            $query->where(function ($sub) use ($now) {
                $sub->where('status', Tugas::STATUS_TERLAMBAT)
                    ->orWhere(function ($overdue) use ($now) {
                        $overdue->where('deadline', '<', $now)
                            ->where('status', '!=', Tugas::STATUS_SELESAI);
                    });
            });
        }
    }

    /**
     * Normalize a Tugas model into a unified calendar activity array.
     *
     * @return array<string, mixed>
     */
    private static function formatTugasActivity(Tugas $tugas): array
    {
        $isExam = in_array($tugas->jenis_tugas, ['Ujian', 'Kuis', 'UTS', 'UAS'], true);
        $isOverdue = $tugas->status !== Tugas::STATUS_SELESAI
            && $tugas->deadline !== null
            && $tugas->deadline->lt(now());
        $isUrgent = in_array($tugas->status, [Tugas::STATUS_TERLAMBAT, Tugas::STATUS_MENDESAK], true) || $isOverdue;

        $variant = $isUrgent ? 'urgent' : ($isExam ? 'ujian' : 'tugas');
        $deadline = $tugas->deadline ?? now();

        return [
            'uid' => 'tugas-' . $tugas->id,
            'id_aktivitas' => $tugas->id,
            'id_matkul' => $tugas->id_matkul,
            'jenis_aktivitas' => self::JENIS_TUGAS,
            'kategori_label' => $tugas->jenis_tugas,
            'variant' => $variant,
            'title' => $tugas->nama_tugas,
            'matkul' => $tugas->mataKuliah?->nama_mata_kuliah ?? '-',
            'subtitle' => trim(($tugas->mataKuliah?->nama_mata_kuliah ?? '') . ' • ' . $tugas->jenis_tugas, ' •'),
            'date' => $deadline->format('Y-m-d'),
            'month_short' => strtoupper($deadline->translatedFormat('M')),
            'day_num' => $deadline->format('j'),
            'date_label' => $deadline->translatedFormat('l, j F Y H:i'),
            'time_label' => $deadline->format('H:i'),
            'sort_timestamp' => $deadline->timestamp,
            'status' => $tugas->status,
            'is_completed' => $tugas->status === Tugas::STATUS_SELESAI,
            'next_status' => $tugas->status === Tugas::STATUS_SELESAI ? Tugas::STATUS_BELUM : Tugas::STATUS_SELESAI,
            'status_url' => route('user.tugas.status', $tugas->id),
            'manage_url' => route('user.tugas.index'),
            'tempat_pengumpulan' => $tugas->tempat_pengumpulan,
            'durasi_belajar' => null,
            'notes' => $tugas->notes,
        ];
    }

    /**
     * Normalize a JadwalBelajar model into a unified calendar activity array.
     *
     * @return array<string, mixed>
     */
    private static function formatJadwalActivity(JadwalBelajar $jadwal): array
    {
        $isUrgent = $jadwal->isTerlambat();
        $variant = $isUrgent ? 'urgent' : 'belajar';
        $date = $jadwal->tanggal_belajar ? Carbon::parse($jadwal->tanggal_belajar) : now();

        return [
            'uid' => 'jadwal_belajar-' . $jadwal->id,
            'id_aktivitas' => $jadwal->id,
            'id_matkul' => $jadwal->id_matakuliah,
            'jenis_aktivitas' => self::JENIS_JADWAL_BELAJAR,
            'kategori_label' => 'Jadwal Belajar',
            'variant' => $variant,
            'title' => $jadwal->materi,
            'matkul' => $jadwal->mataKuliah?->nama_mata_kuliah ?? '-',
            'subtitle' => trim(($jadwal->mataKuliah?->nama_mata_kuliah ?? '') . ' • ' . $jadwal->durasi_belajar . ' menit', ' •'),
            'date' => $date->format('Y-m-d'),
            'month_short' => strtoupper($date->translatedFormat('M')),
            'day_num' => $date->format('j'),
            'date_label' => $date->translatedFormat('l, j F Y'),
            'time_label' => $jadwal->durasi_belajar . ' menit',
            'sort_timestamp' => $date->startOfDay()->timestamp,
            'status' => $isUrgent ? 'Terlambat' : $jadwal->status,
            'is_completed' => $jadwal->status === JadwalBelajar::STATUS_SELESAI,
            'next_status' => $jadwal->status === JadwalBelajar::STATUS_SELESAI ? JadwalBelajar::STATUS_BELUM : JadwalBelajar::STATUS_SELESAI,
            'status_url' => route('user.jadwal-belajar.status', $jadwal->id),
            'manage_url' => route('user.jadwal-belajar.index'),
            'tempat_pengumpulan' => null,
            'durasi_belajar' => $jadwal->durasi_belajar . ' menit',
            'notes' => null,
        ];
    }
}
