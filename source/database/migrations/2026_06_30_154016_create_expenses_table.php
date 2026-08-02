<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up(): void
{
    Schema::create('expenses', function (Blueprint $table) {
        $table->id();

        $table->date('expense_date');

        $table->string('category');
        // Examples:
        // salary, commission, electricity, fuel, chemicals, packaging

        $table->string('description')->nullable();

        $table->decimal('amount', 12, 2);

        // IMPORTANT: optional link to production batch or bags
        $table->integer('bags_equivalent')->nullable();
        // Example: electricity cost for 1000 bags
        $table->string('payment_method')->default('Cash');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('expenses');
    }
};
