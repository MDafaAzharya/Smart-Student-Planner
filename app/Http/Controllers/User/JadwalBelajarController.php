<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\JadwalBelajarRequest;
use App\Models\JadwalBelajar;
use App\Models\MataKuliah;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

class JadwalBelajarController extends Controller
{
    /**
     * Display the authenticated student's study schedules or return Yajra DataTables JSON.
     */
    public function index(Request $request): View|JsonResponse
    {
        $student = $this->resolveStudent($request);

        if ($request->ajax()) {
            $query = JadwalBelajar::query()
                ->with('mataKuliah')
                ->where('user_id', $student->id)
                ->select('jadwal_belajar.*');

            if ($request->filled('matkul')) {
                $query->where('id_matakuliah', (int) $request->input('matkul'));
            }

            if ($request->filled('status')) {
                $statusFilter = (string) $request->input('status');
                if ($statusFilter === JadwalBelajar::STATUS_BELUM || $statusFilter === JadwalBelajar::STATUS_SELESAI) {
                    $query->where('status', $statusFilter);
                } elseif ($statusFilter === 'Terlambat') {
                    $query->where('status', JadwalBelajar::STATUS_BELUM)
                        ->whereDate('tanggal_belajar', '<', today());
                }
            }

            return DataTables::eloquent($query)
                ->setRowClass(function (JadwalBelajar $jadwal): string {
                    return $jadwal->isTerlambat() ? 'ssp-row-urgent' : '';
                })
                ->editColumn('status', function (JadwalBelajar $jadwal): string {
                    $isDone = $jadwal->status === JadwalBelajar::STATUS_SELESAI;
                    $nextStatus = $isDone ? JadwalBelajar::STATUS_BELUM : JadwalBelajar::STATUS_SELESAI;
                    $title = $isDone ? 'Tandai belum selesai' : 'Tandai selesai';
                    $url = e(route('user.jadwal-belajar.status', $jadwal->id));

                    $icon = $isDone
                        ? '<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>'
                        : '';

                    return '<button type="button" class="ssp-check-btn ' . ($isDone ? 'is-checked' : '') . ' btn-toggle-status" '
                        . 'title="' . e($title) . '" '
                        . 'aria-label="' . e($title . ' - ' . $jadwal->materi) . '" '
                        . 'aria-pressed="' . ($isDone ? 'true' : 'false') . '" '
                        . 'data-url="' . $url . '" '
                        . 'data-next-status="' . e($nextStatus) . '">'
                        . $icon
                        . '</button>';
                })
                ->editColumn('materi', function (JadwalBelajar $jadwal): string {
                    $badge = $jadwal->isTerlambat()
                        ? ' <span class="ssp-overdue-pill ms-1">Terlambat</span>'
                        : '';

                    return '<span class="fw-semibold">' . e($jadwal->materi) . '</span>' . $badge;
                })
                ->addColumn('matkul', function (JadwalBelajar $jadwal): string {
                    return '<span class="text-muted">' . e($jadwal->mataKuliah?->nama_mata_kuliah ?? '-') . '</span>';
                })
                ->filterColumn('matkul', function ($query, string $keyword): void {
                    $query->whereHas('mataKuliah', fn ($mq) => $mq->where('nama_mata_kuliah', 'like', "%{$keyword}%"));
                })
                ->editColumn('tanggal_belajar', function (JadwalBelajar $jadwal): string {
                    $dateText = e($jadwal->tanggal_belajar?->translatedFormat('j M Y') ?? '-');
                    $class = $jadwal->isTerlambat() ? 'ssp-urgent-text' : 'text-muted';

                    return '<span class="' . $class . '" style="white-space: nowrap;">' . $dateText . '</span>';
                })
                ->editColumn('durasi_belajar', function (JadwalBelajar $jadwal): string {
                    return '<span class="text-muted" style="white-space: nowrap;">' . (int) $jadwal->durasi_belajar . ' menit</span>';
                })
                ->addColumn('aksi', function (JadwalBelajar $jadwal): string {
                    $materi = e($jadwal->materi);
                    $matkul = e($jadwal->mataKuliah?->nama_mata_kuliah ?? '-');
                    $tanggalFormatted = e($jadwal->tanggal_belajar?->translatedFormat('l, j F Y') ?? '-');
                    $tanggalInput = e($jadwal->tanggal_belajar?->format('Y-m-d') ?? '');
                    $durasi = (int) $jadwal->durasi_belajar;
                    $status = e($jadwal->isTerlambat() ? 'Terlambat (Belum Selesai)' : $jadwal->status);
                    $statusRaw = e($jadwal->status);
                    $editUrl = e(route('user.jadwal-belajar.update', $jadwal->id));
                    $deleteUrl = e(route('user.jadwal-belajar.destroy', $jadwal->id));

                    return '<div class="d-flex align-items-center justify-content-center gap-1">'
                        . '<button type="button" class="ssp-action-btn ssp-action-view btn-lihat-jadwal" '
                        . 'title="Lihat Detail" aria-label="Lihat Detail ' . $materi . '" '
                        . 'data-bs-toggle="modal" data-bs-target="#lihatJadwalModal" '
                        . 'data-materi="' . $materi . '" data-matkul="' . $matkul . '" '
                        . 'data-tanggal="' . $tanggalFormatted . '" data-durasi="' . $durasi . ' menit" '
                        . 'data-status="' . $status . '">'
                        . '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
                        . '<path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/>'
                        . '</svg></button>'
                        . '<button type="button" class="ssp-action-btn ssp-action-edit btn-edit-jadwal" '
                        . 'title="Edit Jadwal Belajar" aria-label="Edit Jadwal ' . $materi . '" '
                        . 'data-bs-toggle="modal" data-bs-target="#editJadwalModal" '
                        . 'data-id="' . $jadwal->id . '" data-url="' . $editUrl . '" '
                        . 'data-matkul-id="' . $jadwal->id_matakuliah . '" data-materi="' . $materi . '" '
                        . 'data-tanggal="' . $tanggalInput . '" data-durasi="' . $durasi . '" '
                        . 'data-status="' . $statusRaw . '">'
                        . '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
                        . '<path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4Z"/>'
                        . '</svg></button>'
                        . '<button type="button" class="ssp-action-btn ssp-action-delete btn-hapus-jadwal" '
                        . 'title="Hapus Jadwal Belajar" aria-label="Hapus Jadwal ' . $materi . '" '
                        . 'data-bs-toggle="modal" data-bs-target="#hapusJadwalModal" '
                        . 'data-materi="' . $materi . '" data-url="' . $deleteUrl . '">'
                        . '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
                        . '<path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/>'
                        . '</svg></button>'
                        . '</div>';
                })
                ->rawColumns(['status', 'materi', 'matkul', 'tanggal_belajar', 'durasi_belajar', 'aksi'])
                ->toJson();
        }

        $mataKuliahs = MataKuliah::query()
            ->where('user_id', $student->id)
            ->orderBy('nama_mata_kuliah')
            ->get();

        return view('dashboard.pages.user.manajemen-jadwal-belajar.index', [
            'mataKuliahs' => $mataKuliahs,
            'statusOptions' => JadwalBelajar::STATUS_OPTIONS,
        ]);
    }

    /**
     * Store a newly created study schedule for the authenticated student.
     */
    public function store(JadwalBelajarRequest $request): RedirectResponse
    {
        $student = $this->resolveStudent($request);
        $validated = $request->validated();

        JadwalBelajar::tambahJadwal([
            'user_id' => $student->id,
            'id_matakuliah' => $validated['id_matakuliah'],
            'materi' => trim($validated['materi']),
            'tanggal_belajar' => $validated['tanggal_belajar'],
            'durasi_belajar' => (int) $validated['durasi_belajar'],
            'status' => $validated['status'],
        ]);

        return redirect()
            ->route('user.jadwal-belajar.index')
            ->with('status', 'Jadwal belajar berhasil ditambahkan.');
    }

    /**
     * Update the specified study schedule owned by the authenticated student.
     */
    public function update(JadwalBelajarRequest $request, JadwalBelajar $jadwal_belajar): RedirectResponse
    {
        $this->ensureOwner($request, $jadwal_belajar);
        $validated = $request->validated();

        $jadwal_belajar->editJadwal([
            'id_matakuliah' => $validated['id_matakuliah'],
            'materi' => trim($validated['materi']),
            'tanggal_belajar' => $validated['tanggal_belajar'],
            'durasi_belajar' => (int) $validated['durasi_belajar'],
            'status' => $validated['status'],
        ]);

        return redirect()
            ->route('user.jadwal-belajar.index')
            ->with('status', 'Jadwal belajar berhasil diperbarui.');
    }

    /**
     * Update only the completion status of the specified study schedule.
     */
    public function updateStatus(Request $request, JadwalBelajar $jadwal_belajar): RedirectResponse|JsonResponse
    {
        $this->ensureOwner($request, $jadwal_belajar);

        $validated = $request->validate([
            'status' => ['required', 'string', Rule::in(JadwalBelajar::STATUS_OPTIONS)],
        ]);

        $jadwal_belajar->ubahStatus($validated['status']);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Status jadwal belajar berhasil diperbarui.',
                'status' => $jadwal_belajar->status,
            ]);
        }

        return back()->with('status', 'Status jadwal belajar berhasil diperbarui.');
    }

    /**
     * Remove the specified study schedule owned by the authenticated student.
     */
    public function destroy(Request $request, JadwalBelajar $jadwal_belajar): RedirectResponse
    {
        $this->ensureOwner($request, $jadwal_belajar);

        $jadwal_belajar->hapusJadwal();

        return redirect()
            ->route('user.jadwal-belajar.index')
            ->with('status', 'Jadwal belajar berhasil dihapus.');
    }

    /**
     * Resolve the current student profile from the authenticated account.
     */
    private function resolveStudent(Request $request): User
    {
        return $request->user()->resolveUserProfile();
    }

    /**
     * Abort if the study schedule does not belong to the authenticated student.
     */
    private function ensureOwner(Request $request, JadwalBelajar $jadwalBelajar): User
    {
        $student = $this->resolveStudent($request);

        if ((int) $jadwalBelajar->user_id !== (int) $student->id) {
            abort(403, 'Anda tidak memiliki izin untuk mengakses jadwal belajar ini.');
        }

        return $student;
    }
}
