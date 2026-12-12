<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use Carbon\CarbonImmutable;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Best-selling books, ranked by units sold (SUM of order_items.quantity).
 *
 * Rule (shared by the storefront and the admin report): orders with status
 * "Cancelled" are ignored. Every other order counts.
 */
class BestSellerService
{
   /**
     * Storefront: top N active books over the whole sales history.
     * Only books that have actually been sold are listed; if fewer than N
     * have been sold the list is shorter, and if none have, it is empty
     * (the homepage then hides the section).
     *
     * @return Collection<int, Product>  each Product has a "total_sold" attribute
     */

    public function getBestSellers(int $limit = 6): Collection
    {
        $rows = $this->salesQuery(null, null, true)->limit($limit)->get();

        $products = Product::query()
            ->active()
            ->whereIn('id', $rows->pluck('id'))
            ->get()
            ->keyBy('id');

        $bestSellers = $rows
            ->map(function ($row) use ($products) {
                $product = $products->get($row->id);
                $product?->setAttribute('total_sold', (int) $row->units_sold);

                return $product;
            })
            ->filter()
            ->values();

        return $bestSellers->take($limit)->values();
    }

    /**
     * Admin report: top N books sold inside a date range (both dates inclusive).
     * Books that are now inactive are still listed, because they were really sold.
     *
     * @return Collection<int, object>  rows with id, name, author, units_sold, sales
     */
    public function report(string $startDate, string $endDate, int $limit = 10): Collection
    {
        return $this->salesQuery($startDate, $endDate, false)->limit($limit)->get();
    }

    /** Totals over the rows returned by report(). */
    public function summarize(Collection $rows): array
    {
        return [
            'total_titles' => $rows->count(),
            'total_units'  => (int) $rows->sum('units_sold'),
            'total_sales'  => (int) $rows->sum('sales'),
        ];
    }

    private function salesQuery(?string $startDate, ?string $endDate, bool $onlyActiveProducts): Builder
    {
        $query = DB::table('order_items as i')
            ->join('orders as o', 'o.id', '=', 'i.order_id')
            ->join('products as p', 'p.id', '=', 'i.product_id')
            ->where('o.status', '!=', Order::STATUS_CANCELLED)
            ->select('p.id', 'p.name', 'p.author')
            ->selectRaw('SUM(i.quantity) AS units_sold')
            ->selectRaw('SUM(i.quantity * i.price) AS sales')
            ->groupBy('p.id', 'p.name', 'p.author')
            ->orderByDesc('units_sold')
            ->orderBy('p.name');

        if ($onlyActiveProducts) {
            $query->where('p.status', Product::STATUS_ACTIVE);
        }

        if ($startDate !== null) {
            $query->where('o.created_at', '>=', CarbonImmutable::parse($startDate)->startOfDay());
        }

        if ($endDate !== null) {
            $query->where('o.created_at', '<', CarbonImmutable::parse($endDate)->addDay()->startOfDay());
        }

        return $query;
    }
}
