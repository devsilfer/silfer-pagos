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
        Schema::create('investigations', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('service_id');
            $table->unsignedBigInteger('investigation_type_id');
            $table->unsignedBigInteger('institution_id');
            $table->unsignedBigInteger('current_career_id')->nullable();
            $table->unsignedBigInteger('desired_career_id')->nullable();
            $table->unsignedBigInteger('current_degree_id')->nullable();
            $table->unsignedBigInteger('desired_degree_id')->nullable();

            $table->foreign('service_id')->references('id')->on('services');
            $table->foreign('investigation_type_id')->references('id')->on('investigation_types');
            $table->foreign('institution_id')->references('id')->on('institutions');
            $table->foreign('current_career_id')->references('id')->on('careers');
            $table->foreign('desired_career_id')->references('id')->on('careers');
            $table->foreign('current_degree_id')->references('id')->on('degrees');
            $table->foreign('desired_degree_id')->references('id')->on('degrees');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('investigations');
    }
};
