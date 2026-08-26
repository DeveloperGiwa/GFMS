<?php

namespace App\Services;

use App\Models\Expense;
use App\Models\ExpenseAllocation;
use App\Models\Production;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class ExpenseAllocationService
{
    /**
     * Allocate a period expense across production days.
     *
     * Production records are first grouped by date.
     * The allocation is then distributed according to
     * each day's share of total production.
     */
    public function allocate(ExpenseAllocation $allocation): void
    {
        DB::transaction(function () use ($allocation) {

            /*
            |--------------------------------------------------------------------------
            | Prevent duplicate allocation
            |--------------------------------------------------------------------------
            */

            if ($allocation->status === 'allocated') {

                throw new RuntimeException(
                    'This expense allocation has already been allocated.'
                );

            }

            /*
            |--------------------------------------------------------------------------
            | Get production records
            |--------------------------------------------------------------------------
            */

            $productions = Production::where(
                    'product_id',
                    $allocation->product_id
                )
                ->whereDate(
                    'production_date',
                    '>=',
                    $allocation->start_date
                )
                ->whereDate(
                    'production_date',
                    '<=',
                    $allocation->end_date
                )
                ->get();

            /*
            |--------------------------------------------------------------------------
            | Make sure production exists
            |--------------------------------------------------------------------------
            */

            if ($productions->isEmpty()) {

                throw new RuntimeException(
                    'No production records were found for this product during the selected period.'
                );

            }

            /*
            |--------------------------------------------------------------------------
            | Group production by DATE
            |--------------------------------------------------------------------------
            */

            $dailyProduction = $productions
                ->groupBy(function ($production) {

                    return $production->production_date;

                })
                ->map(function ($records) {

                    return $records->sum('quantity');

                })
                ->sortKeys();

            /*
            |--------------------------------------------------------------------------
            | Total production
            |--------------------------------------------------------------------------
            */

            $totalProduction = $dailyProduction->sum();

            if ($totalProduction <= 0) {

                throw new RuntimeException(
                    'Total production for the selected period must be greater than zero.'
                );

            }

            /*
            |--------------------------------------------------------------------------
            | Remove previous generated expenses
            |--------------------------------------------------------------------------
            |
            | This is useful if we later support re-allocation.
            |
            */

            Expense::where(
                'allocation_id',
                $allocation->id
            )->delete();

            /*
            |--------------------------------------------------------------------------
            | Allocate expense
            |--------------------------------------------------------------------------
            */

            $totalAmount = (float) $allocation->amount;

            $allocatedSoFar = 0;

            $days = $dailyProduction->count();

            $currentDay = 0;

            foreach ($dailyProduction as $date => $productionQuantity) {

                $currentDay++;

                /*
                |--------------------------------------------------------------------------
                | Calculate daily amount
                |--------------------------------------------------------------------------
                */

                if ($currentDay === $days) {

                    /*
                    |--------------------------------------------------------------------------
                    | Give the final day the remainder.
                    |
                    | This guarantees that the sum of all daily
                    | expenses is exactly the original amount.
                    |--------------------------------------------------------------------------
                    */

                    $dailyAmount = round(
                        $totalAmount - $allocatedSoFar,
                        2
                    );

                } else {

                    $dailyAmount = round(
                        $totalAmount *
                        ($productionQuantity / $totalProduction),
                        2
                    );

                }

                $allocatedSoFar += $dailyAmount;

                /*
                |--------------------------------------------------------------------------
                | Create ONE expense for this production day
                |--------------------------------------------------------------------------
                */

                Expense::create([

                    'expense_date' =>
                        $date,

                    'expense_category_id' =>
                        $allocation->expense_category_id,

                    'allocation_id' =>
                        $allocation->id,

                    'product_id' =>
                        $allocation->product_id,

                    'description' =>
                        $allocation->description,

                    'amount' =>
                        $dailyAmount,

                    'payment_method' =>
                        'Allocated',

                    'production_equivalent' =>
                        $productionQuantity,

                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | Mark allocation as completed
            |--------------------------------------------------------------------------
            */

            $allocation->update([

                'status' => 'allocated',

            ]);
        });
    }
}
