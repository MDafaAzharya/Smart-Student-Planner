<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Account;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the admin dashboard with account counts and daily user registration trend.
     */
    public function index(Request $request): View
    {
        $totalAkun = Account::query()->count();
        $totalAdmin = Account::query()->where('role', Account::ROLE_ADMIN)->count();
        $totalUser = Account::query()->where('role', Account::ROLE_USER)->count();

        $allowedDays = [7, 14, 30];
        $days = (int) $request->integer('days', 14);
        if (! in_array($days, $allowedDays, true)) {
            $days = 14;
        }

        $startDate = today()->subDays($days - 1)->startOfDay();
        $endDate = today()->endOfDay();

        $groupedRegistrations = Account::query()
            ->where('role', Account::ROLE_USER)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->get(['created_at'])
            ->groupBy(fn (Account $account) => $account->created_at
                ->timezone(config('app.timezone'))
                ->toDateString());

        $chartLabels = [];
        $chartValues = [];
        $chartDates = [];

        $cursor = $startDate->copy();
        while ($cursor->lte($endDate)) {
            $dateKey = $cursor->toDateString();
            $chartLabels[] = $cursor->translatedFormat('j M');
            $chartDates[] = $cursor->translatedFormat('l, j F Y');
            $chartValues[] = isset($groupedRegistrations[$dateKey])
                ? $groupedRegistrations[$dateKey]->count()
                : 0;
            $cursor->addDay();
        }

        return view('dashboard.pages.admin.index', [
            'totalAkun' => $totalAkun,
            'totalAdmin' => $totalAdmin,
            'totalUser' => $totalUser,
            'days' => $days,
            'allowedDays' => $allowedDays,
            'chartLabels' => $chartLabels,
            'chartValues' => $chartValues,
            'chartDates' => $chartDates,
            'periodTotalRegistrations' => array_sum($chartValues),
        ]);
    }
}
