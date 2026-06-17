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
    Schema::create('sales_data', function (Blueprint $table) {
    $table->id();
    $table->string('sales_leader')->nullable();
    $table->string('area')->nullable();
    $table->string('ppsr')->nullable();
    $table->string('end_dest')->nullable();
    $table->string('customer')->nullable();
    $table->string('pp_st')->nullable();
    $table->string('model')->nullable();
    $table->string('possible_invoice')->nullable();
    $table->string('top_down')->nullable();
    $table->bigInteger('amount')->nullable();
    $table->string('top')->nullable();
    $table->string('status')->default('pending');
    $table->string('serial_number')->nullable();
    $table->string('update')->nullable();
    $table->string('confidence_level')->nullable();
    $table->string('target_invoice')->nullable();
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales_data');
    }
};
