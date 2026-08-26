<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('expense_allocations', function (Blueprint $table) {

            $table->id();

            // Existing expense category
            $table->foreignId('expense_category_id')
                ->constrained('expense_categories')
                ->cascadeOnDelete();

            // Product this allocation belongs to
            $table->foreignId('product_id')
                ->constrained('products')
                ->cascadeOnDelete();

            // Total expense to be allocated
            $table->decimal('amount', 15, 2);

            // Period covered by the expense
            $table->date('start_date');
            $table->date('end_date');

            // Optional description
            $table->text('description')->nullable();

            // Allocation status
            $table->string('status')->default('pending');

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('expense_allocations');
    }
};
