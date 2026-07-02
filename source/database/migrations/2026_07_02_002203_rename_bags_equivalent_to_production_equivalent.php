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
    Schema::table('expenses', function (Blueprint $table) {
        $table->renameColumn('bags_equivalent', 'production_equivalent');
    });
}

public function down(): void
{
    Schema::table('expenses', function (Blueprint $table) {
        $table->renameColumn('production_equivalent', 'bags_equivalent');
    });
}
};
