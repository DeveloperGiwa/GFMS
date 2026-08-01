<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('stock_movements', function (Blueprint $table) {

            $table->foreignId('production_id')
                ->nullable()
                ->after('reference')
                ->constrained('productions')
                ->nullOnDelete();

            $table->foreignId('sale_id')
                ->nullable()
                ->after('production_id')
                ->constrained('sales')
                ->nullOnDelete();

        });
    }

    public function down(): void
    {
        Schema::table('stock_movements', function (Blueprint $table) {

            $table->dropForeign(['production_id']);
            $table->dropForeign(['sale_id']);

            $table->dropColumn([
                'production_id',
                'sale_id'
            ]);

        });
    }
};
