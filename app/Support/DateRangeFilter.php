<?php

namespace App\Support;

use App\Models\Sale;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DateRangeFilter
{
    /**
     * Resolve date bounds, active range, and year/month selector state from request.
     *
     * @return array{
     *     range: string,
     *     startDate: Carbon,
     *     endDate: Carbon,
     *     selectedYear: int|null,
     *     selectedMonth: int|null,
     *     availableYears: array<int, int>
     * }
     */
    public static function resolve(Request $request, string $defaultRange = 'this_year'): array
    {
        $range = (string) $request->get('range', $defaultRange);
        $selectedYear = $request->filled('year') ? (int) $request->input('year') : null;
        $selectedMonth = $request->filled('month') ? (int) $request->input('month') : null;

        $availableYears = Sale::selectRaw('DISTINCT YEAR(sale_date) as yr')
            ->whereNotNull('sale_date')
            ->pluck('yr')
            ->map(fn ($y) => (int) $y)
            ->push((int) now()->year)
            ->when($selectedYear, fn ($c) => $c->push($selectedYear))
            ->unique()
            ->sortDesc()
            ->values()
            ->all();

        $now = now();

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $startDate = Carbon::parse($request->input('start_date'))->startOfDay();
            $endDate = Carbon::parse($request->input('end_date'))->endOfDay();
            $range = 'custom';
        } elseif ($selectedYear || $selectedMonth) {
            $yr = $selectedYear ?: (int) $now->year;
            $selectedYear = $yr;
            if ($selectedMonth && $selectedMonth >= 1 && $selectedMonth <= 12) {
                $startDate = Carbon::createFromDate($yr, $selectedMonth, 1)->startOfDay();
                $endDate = $startDate->copy()->endOfMonth()->endOfDay();
                $range = 'custom_month';
            } else {
                $selectedMonth = null;
                $startDate = Carbon::createFromDate($yr, 1, 1)->startOfDay();
                $endDate = Carbon::createFromDate($yr, 12, 31)->endOfDay();
                $range = 'custom_year';
            }
        } else {
            switch ($range) {
                case 'today':
                    $startDate = $now->copy()->startOfDay();
                    $endDate = $now->copy()->endOfDay();
                    break;
                case 'yesterday':
                    $startDate = $now->copy()->subDay()->startOfDay();
                    $endDate = $now->copy()->subDay()->endOfDay();
                    break;
                case '7days':
                case 'last_7_days':
                    $startDate = $now->copy()->subDays(6)->startOfDay();
                    $endDate = $now->copy()->endOfDay();
                    break;
                case 'month':
                case 'this_month':
                    $startDate = $now->copy()->startOfMonth();
                    $endDate = $now->copy()->endOfDay();
                    $selectedYear = (int) $now->year;
                    $selectedMonth = (int) $now->month;
                    break;
                case 'year':
                case 'this_year':
                default:
                    $range = $defaultRange;
                    $startDate = $now->copy()->startOfYear();
                    $endDate = $now->copy()->endOfDay();
                    $selectedYear = (int) $now->year;
                    $selectedMonth = null;
                    break;
            }
        }

        return compact('range', 'startDate', 'endDate', 'selectedYear', 'selectedMonth', 'availableYears');
    }
}
