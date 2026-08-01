<?php

namespace App\Services;

use App\Models\Product;
use App\Models\StockMovement;

class StockService
{
    /**
     * Stock for one product
     */
    public static function stock(Product $product): int
    {
        return StockMovement::where('product_id', $product->id)->sum('in_qty')
             - StockMovement::where('product_id', $product->id)->sum('out_qty');
    }

    /**
     * Total stock
     */
    public static function totalStock(): int
    {
        return StockMovement::sum('in_qty')
             - StockMovement::sum('out_qty');
    }

    /**
     * Low stock products
     */
    public static function lowStock(int $limit = 100)
    {
        return Product::all()->filter(function ($product) use ($limit) {
            return self::stock($product) <= $limit;
        });
    }

    /**
     * Inventory Value
     * (requires selling_price on products)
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
     * Stock health
     */
    public static function stockHealth(): string
    {
        $low = self::lowStock()->count();

        if ($low == 0) {
            return "Excellent";
        }

        if ($low <= 2) {
            return "Good";
        }

        return "Critical";
    }
}
