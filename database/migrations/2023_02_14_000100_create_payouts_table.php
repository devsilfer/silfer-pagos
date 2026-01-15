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
        Schema::create('payouts', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('contact_id');
            $table->unsignedBigInteger('service_id');
            $table->unsignedBigInteger('currency_id');

            $table->date('date');
            $table->float('amount')->nullable();
            $table->float('exchange_rate')->nullable();
            $table->text('voucher')->nullable();
            $table->tinyInteger('status');
            $table->text('description')->nullable();

            $table->foreign('contact_id')->references('id')->on('contacts');
            $table->foreign('service_id')->references('id')->on('services');
            $table->foreign('currency_id')->references('id')->on('currencies');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payouts');
    }
};
