<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\MataKuliahRequest;
use App\Models\MataKuliah;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

class MataKuliahController extends Controller
{
    /**
     * Display the authenticated student's courses or return Yajra DataTables JSON.
     */
    public function index(Request $request): View|JsonResponse
    {
        $student = $this->resolveStudent($request);

        if ($request->ajax()) {
            $query = MataKuliah::query()
                ->where('user_id', $student->id)
                ->withCount('tugas');

            return DataTables::eloquent($query)
                ->addIndexColumn()
                ->editColumn('nama_mata_kuliah', function (MataKuliah $matkul): string {
                    return '<span class="fw-semibold">' . e($matkul->nama_mata_kuliah) . '</span>';
                })
                ->editColumn('tugas_count', function (MataKuliah $matkul): string {
                    return '<span class="ssp-count-pill">' . (int) $matkul->tugas_count . ' Tugas</span>';
                })
                ->addColumn('aksi', function (MataKuliah $matkul): string {
                    $editUrl = e(route('user.mata-kuliah.update', $matkul->id_mata_kuliah));
                    $deleteUrl = e(route('user.mata-kuliah.destroy', $matkul->id_mata_kuliah));
                    $nama = e($matkul->nama_mata_kuliah);

                    return '<div class="d-flex align-items-center justify-content-center gap-2">'
                        . '<button type="button" class="ssp-action-btn ssp-action-edit btn-edit-matkul" '
                        . 'title="Edit Mata Kuliah" aria-label="Edit Mata Kuliah ' . $nama . '" '
                        . 'data-bs-toggle="modal" data-bs-target="#editMatkulModal" '
                        . 'data-id="' . $matkul->id_mata_kuliah . '" '
                        . 'data-nama="' . $nama . '" '
                        . 'data-url="' . $editUrl . '">'
                        . '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
                        . '<path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4Z"/>'
                        . '</svg></button>'
                        . '<button type="button" class="ssp-action-btn ssp-action-delete btn-hapus-matkul" '
                        . 'title="Hapus Mata Kuliah" aria-label="Hapus Mata Kuliah ' . $nama . '" '
                        . 'data-bs-toggle="modal" data-bs-target="#hapusMatkulModal" '
                        . 'data-nama="' . $nama . '" '
                        . 'data-tugas-count="' . (int) $matkul->tugas_count . '" '
                        . 'data-url="' . $deleteUrl . '">'
                        . '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
                        . '<path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/>'
                        . '</svg></button>'
                        . '</div>';
                })
                ->orderColumn('tugas_count', 'tugas_count $1')
                ->rawColumns(['nama_mata_kuliah', 'tugas_count', 'aksi'])
                ->toJson();
        }

        return view('dashboard.pages.user.master-data.mata-kuliah');
    }

    /**
     * Store a newly created course for the authenticated student.
     */
    public function store(MataKuliahRequest $request): RedirectResponse
    {
        $student = $this->resolveStudent($request);
        $validated = $request->validated();

        MataKuliah::tambahMatkul([
            'user_id' => $student->id,
            'nama_mata_kuliah' => trim($validated['nama_mata_kuliah']),
        ]);

        return redirect()
            ->route('user.mata-kuliah.index')
            ->with('status', 'Mata kuliah berhasil ditambahkan.');
    }

    /**
     * Update the specified course owned by the authenticated student.
     */
    public function update(MataKuliahRequest $request, MataKuliah $mata_kuliah): RedirectResponse
    {
        $this->ensureOwner($request, $mata_kuliah);

        $validated = $request->validated();
        $mata_kuliah->editMatkul([
            'nama_mata_kuliah' => trim($validated['nama_mata_kuliah']),
        ]);

        return redirect()
            ->route('user.mata-kuliah.index')
            ->with('status', 'Mata kuliah berhasil diperbarui.');
    }

    /**
     * Remove the specified course owned by the authenticated student.
     */
    public function destroy(Request $request, MataKuliah $mata_kuliah): RedirectResponse
    {
        $this->ensureOwner($request, $mata_kuliah);

        $mata_kuliah->hapusMatkul();

        return redirect()
            ->route('user.mata-kuliah.index')
            ->with('status', 'Mata kuliah berhasil dihapus.');
    }

    /**
     * Resolve the current student profile from the authenticated account.
     */
    private function resolveStudent(Request $request): User
    {
        return $request->user()->resolveUserProfile();
    }

    /**
     * Abort if the course does not belong to the authenticated student.
     */
    private function ensureOwner(Request $request, MataKuliah $mataKuliah): void
    {
        $student = $this->resolveStudent($request);

        if ((int) $mataKuliah->user_id !== (int) $student->id) {
            abort(403, 'Anda tidak memiliki izin untuk mengakses mata kuliah ini.');
        }
    }
}
