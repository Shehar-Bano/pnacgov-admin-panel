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
        Schema::create('assesssor_users', function (Blueprint $table) {
            $table->id();
            $table->string('assessor_name')->nullable();
            $table->string('date_from')->nullable();
            $table->string('date_to')->nullable();
            $table->string('no_of_days')->nullable();
            $table->string('status')->nullable()->comment('TL', 'TA', 'TE');
            $table->unsignedBigInteger('assessment_plan_id');
            $table->foreign('assessment_plan_id')->references('id')->on('assessment_plans')->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assesssor_users');
    }
};
