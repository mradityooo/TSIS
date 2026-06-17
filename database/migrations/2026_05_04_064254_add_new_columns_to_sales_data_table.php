<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sales_data', function (Blueprint $table) {
            $table->string('week')->nullable();
            $table->string('gp_percent')->nullable();
            $table->bigInteger('gp_value')->nullable();
            $table->string('np_percent')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('sales_data', function (Blueprint $table) {
            $table->dropColumn([
                'week',
                'gp_percent',
                'gp_value',
                'np_percent'
            ]);
        });
    }
};
