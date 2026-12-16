<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\JadwalBelajar;
use App\Models\MataKuliah;
use App\Models\Tugas;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the student dashboard with real academic summary data.
     */
    public function index(Request $request): View
    {
        $account = $request->user();
        $student = $account->resolveUserProfile();

        $totalTugas = Tugas::query()
            ->where('user_id', $student->id)
            ->count();

        $selesaiCount = Tugas::query()
            ->where('user_id', $student->id)
            ->where('status', Tugas::STATUS_SELESAI)
            ->count();

        $prosesCount = Tugas::query()
            ->where('user_id', $student->id)
            ->where('status', Tugas::STATUS_PROSES)
            ->count();

        $terlambatCount = Tugas::query()
            ->where('user_id', $student->id)
            ->where('status', '!=', Tugas::STATUS_SELESAI)
            ->where(function ($query) {
                $query->where('status', Tugas::STATUS_TERLAMBAT)
                    ->orWhere('deadline', '<', now());
            })
            ->count();

        $mendesakCount = Tugas::query()
            ->where('user_id', $student->id)
            ->where('status', Tugas::STATUS_MENDESAK)
            ->where('deadline', '>=', now())
            ->count();

        $perluPerhatianCount = $terlambatCount + $mendesakCount;

        $deadlineTerdekat = Tugas::query()
            ->with('mataKuliah')
            ->where('user_id', $student->id)
            ->where('status', '!=', Tugas::STATUS_SELESAI)
            ->where('deadline', '>=', today())
            ->orderBy('deadline')
            ->limit(3)
            ->get();

        $jadwalHariIni = JadwalBelajar::query()
            ->with('mataKuliah')
            ->where('user_id', $student->id)
            ->whereDate('tanggal_belajar', today())
            ->orderBy('status')
            ->orderBy('id')
            ->get();

        $mataKuliahs = MataKuliah::query()
            ->where('user_id', $student->id)
            ->withCount(['tugas', 'jadwalBelajar'])
            ->orderBy('nama_mata_kuliah')
            ->get();

        return view('dashboard.pages.user.index', [
            'account' => $account,
            'student' => $student,
            'totalTugas' => $totalTugas,
            'selesaiCount' => $selesaiCount,
            'prosesCount' => $prosesCount,
            'terlambatCount' => $terlambatCount,
            'mendesakCount' => $mendesakCount,
            'perluPerhatianCount' => $perluPerhatianCount,
            'deadlineTerdekat' => $deadlineTerdekat,
            'jadwalHariIni' => $jadwalHariIni,
            'mataKuliahs' => $mataKuliahs,
        ]);
    }
}
