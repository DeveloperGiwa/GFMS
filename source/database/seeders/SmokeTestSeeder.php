<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\ExpenseCategory;
use App\Models\Production;
use App\Models\Sale;
use App\Models\Expense;

class SmokeTestSeeder extends Seeder
{
    public function run(): void
    {
        /*
        |--------------------------------------------------------------------------
        | PRODUCTS
        |--------------------------------------------------------------------------
        */

        $sachet = Product::create([
            'name' => 'Sachet Water 50cl',
            'unit' => 'Bag',
            'selling_price' => 3500,
            'is_active' => true,
        ]);

        $bottle75 = Product::create([
            'name' => 'Bottle Water 75cl',
            'unit' => 'Carton',
            'selling_price' => 8000,
            'is_active' => true,
        ]);

        $bottle15 = Product::create([
            'name' => 'Bottle Water 1.5L',
            'unit' => 'Carton',
            'selling_price' => 12000,
            'is_active' => true,
        ]);

        /*
        |--------------------------------------------------------------------------
        | EXPENSE CATEGORIES
        |--------------------------------------------------------------------------
        */

        $packaging = ExpenseCategory::create([
            'name' => 'Packaging',
            'type' => 'production',
            'active' => true,
        ]);

        $chemicals = ExpenseCategory::create([
            'name' => 'Chemicals',
            'type' => 'production',
            'active' => true,
        ]);

        $electricity = ExpenseCategory::create([
            'name' => 'Electricity',
            'type' => 'monthly',
            'active' => true,
        ]);

        $salary = ExpenseCategory::create([
            'name' => 'Salary',
            'type' => 'monthly',
            'active' => true,
        ]);

        /*
        |--------------------------------------------------------------------------
        | PRODUCTION
        |--------------------------------------------------------------------------
        */

        Production::create([
            'production_date' => today(),
            'bags_produced' => 1000,
            'product_id' => $sachet->id,
            'quantity' => 1000,
            'notes' => 'Smoke Test Production',
        ]);

        Production::create([
            'production_date' => today(),
            'bags_produced' => 250,
            'product_id' => $bottle75->id,
            'quantity' => 250,
            'notes' => 'Smoke Test Production',
        ]);

        Production::create([
            'production_date' => today(),
            'bags_produced' => 120,
            'product_id' => $bottle15->id,
            'quantity' => 120,
            'notes' => 'Smoke Test Production',
        ]);

        /*
        |--------------------------------------------------------------------------
        | SALES
        |--------------------------------------------------------------------------
        */

        Sale::create([
            'sales_date' => today(),
            'product_id' => $sachet->id,
            'bags_sold' => 200,
            'price_per_bag' => 3500,
            'total_amount' => 700000,
            'customer_name' => 'Walk-in Customer',
            'payment_method' => 'Cash',
            'invoice_no' => 'INV001',
            'notes' => 'Smoke Test',
        ]);

        Sale::create([
            'sales_date' => today(),
            'product_id' => $bottle75->id,
            'bags_sold' => 40,
            'price_per_bag' => 8000,
            'total_amount' => 320000,
            'customer_name' => 'Walk-in Customer',
            'payment_method' => 'Transfer',
            'invoice_no' => 'INV002',
            'notes' => 'Smoke Test',
        ]);

        Sale::create([
            'sales_date' => today(),
            'product_id' => $bottle15->id,
            'bags_sold' => 10,
            'price_per_bag' => 12000,
            'total_amount' => 120000,
            'customer_name' => 'Walk-in Customer',
            'payment_method' => 'POS',
            'invoice_no' => 'INV003',
            'notes' => 'Smoke Test',
        ]);

        /*
        |--------------------------------------------------------------------------
        | EXPENSES
        |--------------------------------------------------------------------------
        */

        Expense::create([
            'expense_date' => today(),
            'expense_category_id' => $packaging->id,
            'product_id' => $sachet->id,
            'description' => 'Packaging Materials',
            'amount' => 150000,
            'production_equivalent' => 1000,
            'payment_method' => 'Cash',
        ]);

        Expense::create([
            'expense_date' => today(),
            'expense_category_id' => $chemicals->id,
            'product_id' => $sachet->id,
            'description' => 'Chemicals',
            'amount' => 50000,
            'production_equivalent' => 1000,
            'payment_method' => 'Cash',
        ]);

        Expense::create([
            'expense_date' => today(),
            'expense_category_id' => $electricity->id,
            'description' => 'Electricity Bill',
            'amount' => 25000,
            'payment_method' => 'Transfer',
        ]);

        Expense::create([
            'expense_date' => today(),
            'expense_category_id' => $salary->id,
            'description' => 'Staff Salary',
            'amount' => 80000,
            'payment_method' => 'Transfer',
        ]);
    }
}
