<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
    {
        Schema::create('expenses', function (Blueprint $table) {
            $table->id();
            
            $table->unsignedBigInteger('area_id');
            $table->unsignedBigInteger('service_id');
            
            $table->date('date');
            $table->float('amount')->nullable();
            $table->string('name', 255)->nullable();
            $table->text('description')->nullable();
            $table->text('document')->nullable();
            $table->tinyInteger('status');
            
            $table->foreign('area_id')->references('id')->on('areas');
            $table->foreign('service_id')->references('id')->on('services');
            
            $table->timestamps();
        });
    }
    
    public function down(): void
    {
        Schema::dropIfExists('expenses');
    }
};
