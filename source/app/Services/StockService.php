<?php

namespace App\Services;

use App\Models\Product;
use App\Models\StockMovement;

class StockService
{
    /**
     * Get current stock for one product.
     *
     * Stock is calculated exclusively from stock movements:
     *
     * Production = IN
     * Sales      = OUT
     */
    public static function stock(Product $product): int
    {
        return (int) (
            StockMovement::where('product_id', $product->id)
                ->sum('in_qty')
            -
            StockMovement::where('product_id', $product->id)
                ->sum('out_qty')
        );
    }

    /**
     * Get total factory stock.
     */
    public static function totalStock(): int
    {
        return (int) (
            StockMovement::sum('in_qty')
            -
            StockMovement::sum('out_qty')
        );
    }

    /**
     * Get all products whose calculated stock
     * is at or below the low-stock limit.
     */
    public static function lowStock(int $limit = 100)
    {
        return Product::all()->filter(function ($product) use ($limit) {
            return self::stock($product) <= $limit;
        });
    }

    /**
     * Calculate inventory value using selling price.
     */
    public static function inventoryValue(): float
    {
        $total = 0;

        foreach (Product::all() as $product) {

            $price = $product->selling_price ?? 0;

            $total += self::stock($product) * $price;
        }

        return $total;
    }

    /**
     * Determine overall stock health.
     */
    public static function stockHealth(): string
    {
        $low = self::lowStock()->count();

        if ($low === 0) {
            return 'Excellent';
        }

        if ($low <= 2) {
            return 'Good';
        }

        return 'Critical';
    }
}
