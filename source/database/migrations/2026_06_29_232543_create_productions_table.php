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
    Schema::create('productions', function (Blueprint $table) {
        $table->id();

        $table->date('production_date');

        // OLD SYSTEM (KEEP for now)
        $table->integer('bags_produced')->default(0);

        // NEW SYSTEM (ADD, but optional for now)
        $table->foreignId('product_id')->nullable()
            ->constrained()
            ->onDelete('cascade');

        $table->integer('quantity')->nullable();

        $table->integer('damaged_bags')->default(0);

        $table->string('machine')->nullable();
        $table->text('notes')->nullable();

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('productions');
    }
};
