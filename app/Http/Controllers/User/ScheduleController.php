<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\MataKuliah;
use App\Models\Schedule;
use App\Models\User;
use Carbon\CarbonInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class ScheduleController extends Controller
{
    /**
     * Display the integrated academic calendar and upcoming deadlines, or return JSON data.
     */
    public function index(Request $request): View|JsonResponse
    {
        $student = $this->resolveStudent($request);

        $viewMode = $request->input('view') === 'week' ? 'week' : 'month';
        try {
            $anchorDate = $request->filled('date')
                ? Carbon::parse((string) $request->input('date'))
                : today();
        } catch (\Throwable) {
            $anchorDate = today();
        }

        $matkulId = $request->filled('matkul') ? (int) $request->input('matkul') : null;
        $waktuFilter = in_array($request->input('waktu'), ['Mendatang', 'Lalu', 'Terlambat'], true)
            ? (string) $request->input('waktu')
            : null;
        $tipeFilter = in_array($request->input('tipe'), [Schedule::JENIS_TUGAS, Schedule::JENIS_JADWAL_BELAJAR], true)
            ? (string) $request->input('tipe')
            : null;
        $showAllDeadlines = $request->boolean('deadline_all');

        [$rangeStart, $rangeEnd, $periodLabel] = $this->resolveCalendarRange($anchorDate, $viewMode);

        $activities = Schedule::tampilkanKalender(
            $student,
            $rangeStart,
            $rangeEnd,
            $matkulId,
            $waktuFilter,
            $tipeFilter
        );

        $deadlines = Schedule::tampilkanDeadline(
            $student,
            $matkulId,
            $showAllDeadlines ? null : 5,
            $tipeFilter
        );

        $payload = [
            'view' => $viewMode,
            'anchor_date' => $anchorDate->toDateString(),
            'today' => today()->toDateString(),
            'period_label' => $periodLabel,
            'range_start' => $rangeStart->toDateString(),
            'range_end' => $rangeEnd->toDateString(),
            'leading_empty' => $viewMode === 'month' ? $rangeStart->dayOfWeek : 0,
            'days_in_range' => $this->buildDayList($rangeStart, $rangeEnd),
            'activities' => $activities->values()->all(),
            'deadlines' => $deadlines->values()->all(),
        ];

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json($payload);
        }

        $mataKuliahs = MataKuliah::query()
            ->where('user_id', $student->id)
            ->orderBy('nama_mata_kuliah')
            ->get();

        return view('dashboard.pages.user.schedule.index', [
            'initialData' => $payload,
            'mataKuliahs' => $mataKuliahs,
        ]);
    }

    /**
     * Return detail of a single task or study schedule activity owned by the student.
     */
    public function show(Request $request, string $jenis, int $id): JsonResponse
    {
        $student = $this->resolveStudent($request);
        $detail = Schedule::lihatDetailAktivitas($student, $jenis, $id);

        if (! $detail) {
            abort(404, 'Aktivitas tidak ditemukan.');
        }

        return response()->json($detail);
    }

    /**
     * Resolve start/end Carbon dates and localized period title for month or week view.
     *
     * @return array{0: Carbon, 1: Carbon, 2: string}
     */
    private function resolveCalendarRange(Carbon $anchorDate, string $viewMode): array
    {
        if ($viewMode === 'week') {
            $start = $anchorDate->copy()->startOfWeek(CarbonInterface::SUNDAY);
            $end = $anchorDate->copy()->endOfWeek(CarbonInterface::SATURDAY);

            $label = $start->month === $end->month
                ? $start->format('j') . ' – ' . $end->translatedFormat('j F Y')
                : $start->translatedFormat('j M') . ' – ' . $end->translatedFormat('j M Y');

            return [$start, $end, $label];
        }

        $start = $anchorDate->copy()->startOfMonth();
        $end = $anchorDate->copy()->endOfMonth();

        return [$start, $end, $anchorDate->translatedFormat('F Y')];
    }

    /**
     * Build ordered day metadata list for rendering calendar cells.
     *
     * @return array<int, array{date: string, day: int, day_name: string}>
     */
    private function buildDayList(Carbon $start, Carbon $end): array
    {
        $days = [];
        $cursor = $start->copy();

        while ($cursor->lte($end)) {
            $days[] = [
                'date' => $cursor->toDateString(),
                'day' => $cursor->day,
                'day_name' => $cursor->translatedFormat('D'),
            ];
            $cursor->addDay();
        }

        return $days;
    }

    /**
     * Resolve the current student profile from the authenticated account.
     */
    private function resolveStudent(Request $request): User
    {
        return $request->user()->resolveUserProfile();
    }
}
