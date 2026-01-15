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
        Schema::create('contacts', function (Blueprint $table) {

            $table->id();

            $table->string('email',255);
            $table->string('identification_type',45)->nullable();
            $table->string('identification_number',45)->nullable();
            $table->string('firstname',45)->nullable();
            $table->string('lastname',45)->nullable();
            $table->string('phone1',20)->nullable();
            $table->string('genre',45)->nullable();
            $table->date('birthday')->nullable();
            $table->string('address',100)->nullable();
            $table->unsignedBigInteger('contact_mean_id')->nullable();
            $table->tinyInteger('is_company');
            $table->string('vat',20)->nullable();
            $table->string('company_name',100)->nullable();
            $table->string('company_abbreviation',20)->nullable();
            $table->text('description')->nullable();

            $table->string('ubigeo_id',6)->nullable();

            $table->foreign('contact_mean_id')->references('id')->on('contact_means');
            $table->foreign('ubigeo_id')->references('id')->on('ubigeos');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contacts');
    }
};
