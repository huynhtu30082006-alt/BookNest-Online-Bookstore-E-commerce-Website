<?php

namespace App\Services;

use App\Models\Order;
use Carbon\CarbonImmutable;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class RevenueService
{
    /**
     * Shared revenue calculation formula.
     */
    private const REVENUE_FORMULA =
        'GREATEST(0, o.subtotal - o.discount) + o.delivery_fee';

    /**
     * Only completed and paid orders are counted as sales.
     */
    public function eligibleOrders(): Builder
    {
        return DB::table('orders as o')
            ->where('o.status', Order::STATUS_COMPLETED)
            ->where('o.payment_status', Order::PAYMENT_PAID);
    }

    /**
     * Calculate total revenue across all eligible orders.
     */
    public function totalRevenue(): int
    {
        $result = $this->eligibleOrders()
            ->selectRaw(
                'COALESCE(SUM(' . self::REVENUE_FORMULA . '), 0) AS revenue'
            )
            ->first();

        return (int) ($result->revenue ?? 0);
    }

    /**
     * Get daily revenue statistics within a selected date range.
     */
    public function daily(string $startDate, string $endDate): Collection
    {
        $start = CarbonImmutable::parse($startDate)
            ->startOfDay();

        $end = CarbonImmutable::parse($endDate)
            ->addDay()
            ->startOfDay();

        // Calculate the number of books in each order
        $itemTotals = DB::table('order_items')
            ->select('order_id')
            ->selectRaw('SUM(quantity) AS total_books')
            ->groupBy('order_id');

        return $this->eligibleOrders()
            ->leftJoinSub($itemTotals, 'i', function ($join) {
                $join->on('o.id', '=', 'i.order_id');
            })
            ->where('o.created_at', '>=', $start)
            ->where('o.created_at', '<', $end)
            ->selectRaw('DATE(o.created_at) AS report_date')
            ->selectRaw('COUNT(o.id) AS total_orders')
            ->selectRaw('COALESCE(SUM(i.total_books), 0) AS total_books')
            ->selectRaw(
                'COALESCE(SUM(' . self::REVENUE_FORMULA . '), 0) AS revenue'
            )
            ->groupByRaw('DATE(o.created_at)')
            ->orderBy('report_date')
            ->get();
    }

    /**
     * Calculate report summary from daily statistics.
     */
    public function summarize(Collection $reports): array
    {
        return [
            'total_orders' => (int) $reports->sum('total_orders'),
            'total_books' => (int) $reports->sum('total_books'),
            'total_revenue' => (int) $reports->sum('revenue'),
        ];
    }

    /**
     * Get summary statistics for a selected date range.
     */
    public function summaryForPeriod(
        string $startDate,
        string $endDate
    ): array {
        return $this->summarize(
            $this->daily($startDate, $endDate)
        );
    }
}