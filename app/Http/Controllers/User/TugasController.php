<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\TugasRequest;
use App\Models\MataKuliah;
use App\Models\Tugas;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Yajra\DataTables\Facades\DataTables;

class TugasController extends Controller
{
    /**
     * Display the authenticated student's tasks or return Yajra DataTables JSON.
     */
    public function index(Request $request): View|JsonResponse
    {
        $student = $this->resolveStudent($request);

        if ($request->ajax()) {
            $query = Tugas::query()
                ->with('mataKuliah')
                ->where('user_id', $student->id)
                ->select('tugas.*');

            if ($request->filled('matkul')) {
                $query->where('id_matkul', (int) $request->input('matkul'));
            }

            if ($request->filled('status') && in_array($request->input('status'), Tugas::STATUS_OPTIONS, true)) {
                $query->where('status', (string) $request->input('status'));
            }

            if ($request->filled('waktu') && in_array($request->input('waktu'), ['Mendatang', 'Lalu', 'Terlambat'], true)) {
                $waktu = (string) $request->input('waktu');
                $now = now();

                if ($waktu === 'Mendatang') {
                    $query->where('deadline', '>=', $now);
                } elseif ($waktu === 'Lalu') {
                    $query->where('deadline', '<', $now);
                } elseif ($waktu === 'Terlambat') {
                    $query->where(function ($subQuery) use ($now) {
                        $subQuery->where('status', Tugas::STATUS_TERLAMBAT)
                            ->orWhere(function ($overdue) use ($now) {
                                $overdue->where('deadline', '<', $now)
                                    ->where('status', '!=', Tugas::STATUS_SELESAI);
                            });
                    });
                }
            }

            return DataTables::eloquent($query)
                ->addIndexColumn()
                ->setRowClass(function (Tugas $tugas): string {
                    return $this->isUrgentStatus($tugas->status) ? 'ssp-row-urgent' : '';
                })
                ->editColumn('nama_tugas', function (Tugas $tugas): string {
                    $html = '<div class="fw-semibold">' . e($tugas->nama_tugas) . '</div>';
                    if ($tugas->mataKuliah) {
                        $html .= '<div class="text-muted" style="font-size: 0.72rem;">' . e($tugas->mataKuliah->nama_mata_kuliah) . '</div>';
                    }

                    return $html;
                })
                ->filterColumn('nama_tugas', function ($query, string $keyword): void {
                    $query->where(function ($sub) use ($keyword) {
                        $sub->where('tugas.nama_tugas', 'like', "%{$keyword}%")
                            ->orWhereHas('mataKuliah', fn ($mq) => $mq->where('nama_mata_kuliah', 'like', "%{$keyword}%"));
                    });
                })
                ->editColumn('jenis_tugas', function (Tugas $tugas): string {
                    $jenisClass = match ($tugas->jenis_tugas) {
                        'Ujian', 'UAS' => 'ssp-jenis-ujian',
                        'Kuis', 'UTS' => 'ssp-jenis-kuis',
                        'Praktikum' => 'ssp-jenis-praktikum',
                        default => 'ssp-jenis-tugas',
                    };

                    return '<span class="ssp-badge-pill ' . $jenisClass . '">' . e($tugas->jenis_tugas) . '</span>';
                })
                ->editColumn('tempat_pengumpulan', function (Tugas $tugas): string {
                    $text = e($tugas->tempat_pengumpulan ?? '-');

                    return $this->isUrgentStatus($tugas->status)
                        ? '<span class="ssp-urgent-text">' . $text . '</span>'
                        : $text;
                })
                ->editColumn('deadline', function (Tugas $tugas): string {
                    if (! $tugas->deadline) {
                        return '-';
                    }

                    $dateClass = $this->isUrgentStatus($tugas->status) ? 'ssp-urgent-text' : 'fw-semibold';
                    $dateText = e($tugas->deadline->translatedFormat('j M Y'));
                    $timeText = e($tugas->deadline->format('H:i'));

                    return '<div class="' . $dateClass . '" style="white-space: nowrap;">'
                        . $dateText
                        . '<div class="text-muted fw-normal" style="font-size: 0.71rem;">' . $timeText . '</div>'
                        . '</div>';
                })
                ->editColumn('notes', function (Tugas $tugas): string {
                    $full = e($tugas->notes ?? '');
                    $short = $tugas->notes ? e(Str::limit($tugas->notes, 28)) : '-';
                    $class = $this->isUrgentStatus($tugas->status) ? 'ssp-urgent-text' : 'text-muted';

                    return '<span class="' . $class . '" title="' . $full . '">' . $short . '</span>';
                })
                ->editColumn('file_tugas', function (Tugas $tugas): string {
                    return $this->renderFileBadge(
                        $tugas->file_tugas,
                        $tugas->file_tugas_name,
                        route('user.tugas.download', [$tugas->id, 'tugas']),
                        $this->isUrgentStatus($tugas->status)
                    );
                })
                ->editColumn('file_jawaban_tugas', function (Tugas $tugas): string {
                    return $this->renderFileBadge(
                        $tugas->file_jawaban_tugas,
                        $tugas->file_jawaban_name,
                        route('user.tugas.download', [$tugas->id, 'jawaban']),
                        $this->isUrgentStatus($tugas->status)
                    );
                })
                ->editColumn('status', function (Tugas $tugas): string {
                    $statusClass = match ($tugas->status) {
                        'Selesai' => 'ssp-status-selesai',
                        'Proses' => 'ssp-status-proses',
                        'Terlambat' => 'ssp-status-terlambat',
                        'Mendesak' => 'ssp-status-mendesak',
                        default => 'ssp-status-belum',
                    };
                    $statusUrl = e(route('user.tugas.status', $tugas->id));

                    $items = '';
                    foreach (Tugas::STATUS_OPTIONS as $opt) {
                        $active = $tugas->status === $opt ? 'active fw-semibold' : '';
                        $items .= '<li><button type="button" class="dropdown-item small btn-ubah-status ' . $active . '" '
                            . 'data-url="' . $statusUrl . '" data-status="' . e($opt) . '">'
                            . e($opt) . '</button></li>';
                    }

                    return '<div class="dropdown">'
                        . '<button type="button" class="ssp-status-btn ' . $statusClass . ' dropdown-toggle" '
                        . 'data-bs-toggle="dropdown" aria-expanded="false" title="Ubah status tugas">'
                        . '<span>' . e($tugas->status) . '</span>'
                        . '</button>'
                        . '<ul class="dropdown-menu shadow-sm border-0">' . $items . '</ul>'
                        . '</div>';
                })
                ->addColumn('aksi', function (Tugas $tugas): string {
                    $nama = e($tugas->nama_tugas);
                    $matkul = e($tugas->mataKuliah?->nama_mata_kuliah ?? '-');
                    $jenis = e($tugas->jenis_tugas);
                    $tempat = e($tugas->tempat_pengumpulan ?? '-');
                    $tempatRaw = e($tugas->tempat_pengumpulan ?? '');
                    $deadlineFormatted = e($tugas->deadline?->translatedFormat('l, j F Y H:i') ?? '-');
                    $deadlineInput = e($tugas->deadline?->format('Y-m-d\TH:i') ?? '');
                    $notesDisplay = e($tugas->notes ?? '-');
                    $notesRaw = e($tugas->notes ?? '');
                    $status = e($tugas->status);
                    $fileTugasName = e($tugas->file_tugas_name ?? '');
                    $fileTugasUrl = $tugas->file_tugas ? e(route('user.tugas.download', [$tugas->id, 'tugas'])) : '';
                    $fileJawabanName = e($tugas->file_jawaban_name ?? '');
                    $fileJawabanUrl = $tugas->file_jawaban_tugas ? e(route('user.tugas.download', [$tugas->id, 'jawaban'])) : '';
                    $editUrl = e(route('user.tugas.update', $tugas->id));
                    $deleteUrl = e(route('user.tugas.destroy', $tugas->id));

                    return '<div class="d-flex align-items-center justify-content-center gap-1">'
                        . '<button type="button" class="ssp-action-btn ssp-action-view btn-lihat-tugas" '
                        . 'title="Lihat Detail" aria-label="Lihat Detail ' . $nama . '" '
                        . 'data-bs-toggle="modal" data-bs-target="#lihatTugasModal" '
                        . 'data-nama="' . $nama . '" data-matkul="' . $matkul . '" data-jenis="' . $jenis . '" '
                        . 'data-tempat="' . $tempat . '" data-deadline="' . $deadlineFormatted . '" '
                        . 'data-notes="' . $notesDisplay . '" data-status="' . $status . '" '
                        . 'data-file-tugas-name="' . $fileTugasName . '" data-file-tugas-url="' . $fileTugasUrl . '" '
                        . 'data-file-jawaban-name="' . $fileJawabanName . '" data-file-jawaban-url="' . $fileJawabanUrl . '">'
                        . '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
                        . '<path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/>'
                        . '</svg></button>'
                        . '<button type="button" class="ssp-action-btn ssp-action-edit btn-edit-tugas" '
                        . 'title="Edit Tugas" aria-label="Edit Tugas ' . $nama . '" '
                        . 'data-bs-toggle="modal" data-bs-target="#editTugasModal" '
                        . 'data-id="' . $tugas->id . '" data-url="' . $editUrl . '" '
                        . 'data-matkul-id="' . $tugas->id_matkul . '" data-nama="' . $nama . '" '
                        . 'data-jenis="' . $jenis . '" data-tempat="' . $tempatRaw . '" '
                        . 'data-deadline="' . $deadlineInput . '" data-notes="' . $notesRaw . '" '
                        . 'data-status="' . $status . '" data-file-tugas-name="' . $fileTugasName . '" '
                        . 'data-file-jawaban-name="' . $fileJawabanName . '">'
                        . '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
                        . '<path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4Z"/>'
                        . '</svg></button>'
                        . '<button type="button" class="ssp-action-btn ssp-action-delete btn-hapus-tugas" '
                        . 'title="Hapus Tugas" aria-label="Hapus Tugas ' . $nama . '" '
                        . 'data-bs-toggle="modal" data-bs-target="#hapusTugasModal" '
                        . 'data-nama="' . $nama . '" data-url="' . $deleteUrl . '">'
                        . '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
                        . '<path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/>'
                        . '</svg></button>'
                        . '</div>';
                })
                ->rawColumns([
                    'nama_tugas',
                    'jenis_tugas',
                    'tempat_pengumpulan',
                    'deadline',
                    'notes',
                    'file_tugas',
                    'file_jawaban_tugas',
                    'status',
                    'aksi',
                ])
                ->toJson();
        }

        $mataKuliahs = MataKuliah::query()
            ->where('user_id', $student->id)
            ->orderBy('nama_mata_kuliah')
            ->get();

        return view('dashboard.pages.user.manajemen-tugas.index', [
            'mataKuliahs' => $mataKuliahs,
            'jenisOptions' => Tugas::JENIS_OPTIONS,
            'statusOptions' => Tugas::STATUS_OPTIONS,
        ]);
    }

    /**
     * Store a newly created task for the authenticated student.
     */
    public function store(TugasRequest $request): RedirectResponse
    {
        $student = $this->resolveStudent($request);
        $validated = $request->validated();

        $fileTugasPath = $request->hasFile('file_tugas')
            ? $this->storeAttachment($request->file('file_tugas'), $student->id)
            : null;

        $fileJawabanPath = $request->hasFile('file_jawaban_tugas')
            ? $this->storeAttachment($request->file('file_jawaban_tugas'), $student->id)
            : null;

        Tugas::tambahTugas([
            'user_id' => $student->id,
            'id_matkul' => $validated['id_matkul'],
            'nama_tugas' => trim($validated['nama_tugas']),
            'jenis_tugas' => $validated['jenis_tugas'],
            'tempat_pengumpulan' => isset($validated['tempat_pengumpulan']) ? trim((string) $validated['tempat_pengumpulan']) ?: null : null,
            'deadline' => $validated['deadline'],
            'notes' => isset($validated['notes']) ? trim((string) $validated['notes']) ?: null : null,
            'file_tugas' => $fileTugasPath,
            'file_jawaban_tugas' => $fileJawabanPath,
            'status' => $validated['status'],
        ]);

        return redirect()
            ->route('user.tugas.index')
            ->with('status', 'Tugas berhasil ditambahkan.');
    }

    /**
     * Update the specified task owned by the authenticated student.
     */
    public function update(TugasRequest $request, Tugas $tugas): RedirectResponse
    {
        $student = $this->ensureOwner($request, $tugas);
        $validated = $request->validated();

        $fileTugasPath = $tugas->file_tugas;
        if ($request->boolean('hapus_file_tugas') && $fileTugasPath) {
            $this->deleteAttachment($fileTugasPath);
            $fileTugasPath = null;
        }
        if ($request->hasFile('file_tugas')) {
            $this->deleteAttachment($fileTugasPath);
            $fileTugasPath = $this->storeAttachment($request->file('file_tugas'), $student->id);
        }

        $fileJawabanPath = $tugas->file_jawaban_tugas;
        if ($request->boolean('hapus_file_jawaban_tugas') && $fileJawabanPath) {
            $this->deleteAttachment($fileJawabanPath);
            $fileJawabanPath = null;
        }
        if ($request->hasFile('file_jawaban_tugas')) {
            $this->deleteAttachment($fileJawabanPath);
            $fileJawabanPath = $this->storeAttachment($request->file('file_jawaban_tugas'), $student->id);
        }

        $tugas->editTugas([
            'id_matkul' => $validated['id_matkul'],
            'nama_tugas' => trim($validated['nama_tugas']),
            'jenis_tugas' => $validated['jenis_tugas'],
            'tempat_pengumpulan' => isset($validated['tempat_pengumpulan']) ? trim((string) $validated['tempat_pengumpulan']) ?: null : null,
            'deadline' => $validated['deadline'],
            'notes' => isset($validated['notes']) ? trim((string) $validated['notes']) ?: null : null,
            'file_tugas' => $fileTugasPath,
            'file_jawaban_tugas' => $fileJawabanPath,
            'status' => $validated['status'],
        ]);

        return redirect()
            ->route('user.tugas.index')
            ->with('status', 'Tugas berhasil diperbarui.');
    }

    /**
     * Update only the status of the specified task.
     */
    public function updateStatus(Request $request, Tugas $tugas): RedirectResponse|JsonResponse
    {
        $this->ensureOwner($request, $tugas);

        $validated = $request->validate([
            'status' => ['required', 'string', Rule::in(Tugas::STATUS_OPTIONS)],
        ]);

        $tugas->ubahStatus($validated['status']);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Status tugas berhasil diperbarui.',
                'status' => $tugas->status,
            ]);
        }

        return back()->with('status', 'Status tugas berhasil diperbarui.');
    }

    /**
     * Remove the specified task and its stored attachments.
     */
    public function destroy(Request $request, Tugas $tugas): RedirectResponse
    {
        $this->ensureOwner($request, $tugas);

        $this->deleteAttachment($tugas->file_tugas);
        $this->deleteAttachment($tugas->file_jawaban_tugas);

        $tugas->hapusTugas();

        return redirect()
            ->route('user.tugas.index')
            ->with('status', 'Tugas berhasil dihapus.');
    }

    /**
     * Download an attached task or answer file owned by the student.
     */
    public function download(Request $request, Tugas $tugas, string $type): StreamedResponse
    {
        $this->ensureOwner($request, $tugas);

        $path = match ($type) {
            'tugas' => $tugas->file_tugas,
            'jawaban' => $tugas->file_jawaban_tugas,
            default => abort(404),
        };

        if (! $path || ! Storage::disk('local')->exists($path)) {
            abort(404, 'File tidak ditemukan.');
        }

        $displayName = Tugas::extractDisplayFilename($path) ?? basename($path);

        return Storage::disk('local')->download($path, $displayName);
    }

    /**
     * Render a styled file download pill or muted "Belum" badge.
     */
    private function renderFileBadge(?string $path, ?string $displayName, string $url, bool $isUrgent): string
    {
        if (! $path) {
            return '<span class="ssp-badge-pill ssp-file-empty">Belum</span>';
        }

        $urgentClass = $isUrgent ? 'is-urgent' : '';
        $name = e($displayName ?? basename($path));

        return '<a href="' . e($url) . '" class="ssp-badge-pill ssp-file-pill ' . $urgentClass . '" title="Unduh ' . $name . '">'
            . $name
            . '</a>';
    }

    /**
     * Determine whether the task status should highlight the row urgently.
     */
    private function isUrgentStatus(string $status): bool
    {
        return in_array($status, [Tugas::STATUS_TERLAMBAT, Tugas::STATUS_MENDESAK], true);
    }

    /**
     * Store an uploaded file privately per student with a collision-safe prefix.
     */
    private function storeAttachment(UploadedFile $file, int $studentId): string
    {
        $originalBase = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $safeBase = Str::slug($originalBase, '_') ?: 'file';
        $extension = strtolower($file->getClientOriginalExtension());
        $storedName = time() . '_' . Str::lower(Str::random(6)) . '__' . $safeBase . ($extension ? '.' . $extension : '');

        return $file->storeAs("tugas/{$studentId}", $storedName, 'local');
    }

    /**
     * Delete a stored attachment if present.
     */
    private function deleteAttachment(?string $path): void
    {
        if ($path && Storage::disk('local')->exists($path)) {
            Storage::disk('local')->delete($path);
        }
    }

    /**
     * Resolve the current student profile from the authenticated account.
     */
    private function resolveStudent(Request $request): User
    {
        return $request->user()->resolveUserProfile();
    }

    /**
     * Abort if the task does not belong to the authenticated student.
     */
    private function ensureOwner(Request $request, Tugas $tugas): User
    {
        $student = $this->resolveStudent($request);

        if ((int) $tugas->user_id !== (int) $student->id) {
            abort(403, 'Anda tidak memiliki izin untuk mengakses tugas ini.');
        }

        return $student;
    }
}
