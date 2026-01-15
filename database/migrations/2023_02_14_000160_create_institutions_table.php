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
        Schema::create('institutions', function (Blueprint $table) {
            $table->id();

            $table->string('name',255);
            $table->string('vat',20);
            $table->string('abbreviation',45)->nullable();
            $table->string('department',45)->nullable();
            $table->unsignedBigInteger('institution_type_id');

            $table->foreign('institution_type_id')->references('id')->on('institution_types');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('institutions');
    }
};
