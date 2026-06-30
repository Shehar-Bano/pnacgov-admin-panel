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
        Schema::create('assessment_plans', function (Blueprint $table) {
            $table->id();
            $table->string('cab_name')->nullable();
            $table->string('start_date')->nullable();
            $table->string('end_date')->nullable();
            $table->integer('no_of_days')->nullable();
            $table->integer('status')->nullable()->comment('0 for not approved', '1 for approved')->default(0);
            $table->unsignedBigInteger('assessment_type_id');
            $table->unsignedBigInteger('cab_cycle_id');
            $table->unsignedBigInteger('certification_general_id');

            $table->foreign('assessment_type_id')->references('id')->on('assessment_types')->onDelete('cascade');
            $table->foreign('cab_cycle_id')->references('id')->on('cab_cycles')->onDelete('cascade');
            $table->foreign('certification_general_id')->references('id')->on('certification_generals')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assessment_plans');
    }
};
