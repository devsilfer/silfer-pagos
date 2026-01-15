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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('service_id');
            $table->unsignedBigInteger('payment_type_id')->nullable();
            $table->unsignedBigInteger('currency_id')->nullable();

            $table->string('code',45)->nullable();
            $table->dateTime('datetime');
            $table->float('amount')->nullable();
            $table->float('exchange_rate')->nullable();
            $table->tinyInteger('status');
            $table->text('voucher')->nullable();
            $table->text('refund')->nullable();
            $table->text('description')->nullable();

            $table->foreign('service_id')->references('id')->on('services');
            $table->foreign('payment_type_id')->references('id')->on('payment_types');
            $table->foreign('currency_id')->references('id')->on('currencies');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
