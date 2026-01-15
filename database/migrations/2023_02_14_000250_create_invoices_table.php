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
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('project_id');
            $table->unsignedBigInteger('currency_id');
            // $table->unsignedBigInteger('conformity_id')->nullable();

            $table->string('code', 45);
            $table->float('amount');
            $table->float('exchange_rate')->nullable();
            $table->date('delivery_date')->nullable();
            $table->date('expiration_date')->nullable();
            $table->float('amount_paid')->nullable();
            $table->float('deduction_amount')->nullable();
            $table->date('retention_amount')->nullable();
            $table->text('status')->nullable();
            $table->text('link')->nullable();

            $table->foreign('project_id')->references('id')->on('projects');
            $table->foreign('currency_id')->references('id')->on('currencies');
            // $table->foreign('conformity_id')->references('id')->on('conformities');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
