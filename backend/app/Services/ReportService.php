<?php

namespace App\Services;

use App\Models\Expense;
use App\Models\Payment;
use App\Models\RentalRoom;
use App\Models\TenantContract;
use Illuminate\Support\Carbon;

class ReportService
{
    /**
     * Build a financial summary for a date range.
     *
     * @return array{rent_income: float, deposit_income: float, total_income: float, expenses: float, net_profit: float}
     */
    public function financialSummary(Carbon $from, Carbon $to): array
    {
        $rentIncome = (float) Payment::query()
            ->whereBetween('paid_at', [$from->toDateString(), $to->toDateString()])
            ->sum('amount');

        $depositIncome = (float) TenantContract::query()
            ->whereBetween('contract_start', [$from->toDateString(), $to->toDateString()])
            ->sum('deposit_paid');

        $expenses = (float) Expense::query()
            ->whereBetween('spent_at', [$from->toDateString(), $to->toDateString()])
            ->sum('amount');

        $totalIncome = $rentIncome + $depositIncome;

        return [
            'rent_income' => $rentIncome,
            'deposit_income' => $depositIncome,
            'total_income' => $totalIncome,
            'expenses' => $expenses,
            'net_profit' => $totalIncome - $expenses,
        ];
    }

    /**
     * Monthly revenue for the trailing N months.
     *
     * @return array<int, array{label: string, total: float}>
     */
    public function monthlyRevenue(int $months = 12): array
    {
        $start = Carbon::now()->subMonths($months - 1)->startOfMonth();

        $rows = Payment::query()
            ->selectRaw("DATE_FORMAT(paid_at, '%Y-%m') as ym, SUM(amount) as total")
            ->where('paid_at', '>=', $start->toDateString())
            ->groupBy('ym')
            ->pluck('total', 'ym');

        $result = [];
        for ($i = 0; $i < $months; $i++) {
            $month = $start->copy()->addMonths($i);
            $key = $month->format('Y-m');
            $result[] = [
                'label' => $month->translatedFormat('M Y'),
                'total' => (float) ($rows[$key] ?? 0),
            ];
        }

        return $result;
    }

    /**
     * Expense totals grouped by category for a range.
     *
     * @return array<int, array{category: string, total: float}>
     */
    public function expensesByCategory(Carbon $from, Carbon $to): array
    {
        return Expense::query()
            ->getQuery()
            ->selectRaw('category, SUM(amount) as total')
            ->whereBetween('spent_at', [$from->toDateString(), $to->toDateString()])
            ->groupBy('category')
            ->orderByDesc('total')
            ->get()
            ->map(fn ($row) => ['category' => (string) $row->category, 'total' => (float) $row->total])
            ->all();
    }

    public function occupancyRate(): float
    {
        $total = RentalRoom::query()->count();

        if ($total === 0) {
            return 0.0;
        }

        $occupied = RentalRoom::query()
            ->where('status', RentalRoom::STATUS_OCCUPIED)
            ->count();

        return round($occupied / $total * 100, 1);
    }
}
