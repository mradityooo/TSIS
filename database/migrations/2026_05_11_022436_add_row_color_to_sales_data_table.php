<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sales_data', function (Blueprint $table) {

            $table->string('row_color')->nullable();

        });
    }

    public function down(): void
    {
        Schema::table('sales_data', function (Blueprint $table) {

            $table->dropColumn('row_color');

        });
    }
};