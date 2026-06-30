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
        Schema::create('certification_iaf_md9s', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('technical_area_id');
            $table->unsignedBigInteger('main_technical13485s_id');
            $table->text('description')->nullable();

            $table->foreign('technical_area_id')->references('id')->on('technical_areas')->onDelete('cascade');
            $table->foreign('main_technical13485s_id')->references('id')->on('main_technical13485s')->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('certification_iaf_md9s');
    }
};
