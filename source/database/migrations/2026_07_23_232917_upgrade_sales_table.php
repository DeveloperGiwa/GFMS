<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sales', function (Blueprint $table) {

            $table->foreignId('product_id')
                ->nullable()
                ->constrained()
                ->after('sales_date');

            $table->string('customer_name')
                ->nullable()
                ->after('product_id');

            $table->string('payment_method')
                ->default('Cash')
                ->after('total_amount');

            $table->string('invoice_no')
                ->nullable()
                ->after('payment_method');

            $table->text('notes')
                ->nullable()
                ->after('invoice_no');

        });
    }

    public function down(): void
    {
        Schema::table('sales', function (Blueprint $table) {

            $table->dropConstrainedForeignId('product_id');

            $table->dropColumn([
                'customer_name',
                'payment_method',
                'invoice_no',
                'notes',
            ]);

        });
    }
};
