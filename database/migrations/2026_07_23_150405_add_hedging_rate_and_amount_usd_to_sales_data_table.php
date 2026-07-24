<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sales_data', function (Blueprint $table) {

            $table->decimal('hedging_rate', 15, 2)
                  ->nullable()
                  ->after('amount');

            $table->decimal('amount_usd', 18, 2)
                  ->nullable()
                  ->after('hedging_rate');

        });
    }

    public function down(): void
    {
        Schema::table('sales_data', function (Blueprint $table) {

            $table->dropColumn([
                'hedging_rate',
                'amount_usd'
            ]);

        });
    }
};
