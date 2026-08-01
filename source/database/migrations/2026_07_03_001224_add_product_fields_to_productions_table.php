<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('productions', function (Blueprint $table) {

            $table->foreignId('product_id')
                ->nullable()
                ->after('production_date')
                ->constrained()
                ->nullOnDelete();

            $table->integer('quantity')
                ->nullable()
                ->after('product_id');

        });
    }

    public function down(): void
    {
        Schema::table('productions', function (Blueprint $table) {

            $table->dropConstrainedForeignId('product_id');
            $table->dropColumn('quantity');

        });
    }
};
