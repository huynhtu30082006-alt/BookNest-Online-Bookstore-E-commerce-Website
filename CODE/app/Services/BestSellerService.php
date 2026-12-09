<?php

namespace App\Services;

use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Support\Collection;

class BestSellerService
{
    public function getBestSellers(int $limit = 6): Collection
    {
        $soldQuantities = OrderItem::query()
            ->selectRaw('product_id, SUM(quantity) as total_sold')
            ->whereHas('order', function ($query) {
                $query->where(function ($subQuery) {
                    $subQuery->whereNull('status')
                        ->orWhereNotIn('status', ['cancelled', 'canceled', 'failed', 'refunded']);
                });
            })
            ->groupBy('product_id')
            ->orderByDesc('total_sold')
            ->limit($limit)
            ->pluck('total_sold', 'product_id');

        $productIds = $soldQuantities->keys()->all();
        $bestSellers = collect();

        if (!empty($productIds)) {
            $productsById = Product::query()
                ->whereIn('id', $productIds)
                ->get()
                ->keyBy('id');

            foreach ($productIds as $id) {
                if ($productsById->has($id)) {
                    $product = $productsById->get($id);
                    $product->setAttribute('total_sold', (int) $soldQuantities->get($id, 0));
                    $bestSellers->push($product);
                }
            }
        }

        if ($bestSellers->count() < $limit) {
            $needed = $limit - $bestSellers->count();
            $excludeIds = $bestSellers->pluck('id')->all();

            $fallbackProducts = Product::query()
                ->when(!empty($excludeIds), function ($query) use ($excludeIds) {
                    $query->whereNotIn('id', $excludeIds);
                })
                ->latest('id')
                ->limit($needed)
                ->get()
                ->map(function ($product) {
                    $product->setAttribute('total_sold', 0);
                    return $product;
                });

            $bestSellers = $bestSellers->concat($fallbackProducts);
        }

        return $bestSellers->take($limit)->values();
    }
}