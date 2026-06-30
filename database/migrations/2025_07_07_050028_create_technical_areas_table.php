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
        Schema::create('technical_areas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('main_technical13485_id')->nullable();
            $table->string('technical_area')->nullable();

            $table->foreign('main_technical13485_id')->references('id')->on('main_technical13485s')->onDelete('cascade')->onUpdate('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('technical_areas');
    }
};
