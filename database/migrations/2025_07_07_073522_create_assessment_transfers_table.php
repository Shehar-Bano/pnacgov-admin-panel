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
        Schema::create('assessment_transfers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('certification_general_id');
            $table->unsignedBigInteger('assessment_plan_id')->nullable(); // Optional, if the transfer is related to a specific assessment plan
            $table->string('from_role')->nullable(); // Previous role
            $table->string('to_role');              // New assigned role
            $table->text('comment')->nullable();
            $table->enum('type', ['transfer', 'mark'])->default('transfer');

            $table->foreign('certification_general_id')->references('id')->on('certification_generals')->onDelete('cascade');
            $table->foreign('assessment_plan_id')->references('id')->on('assessment_plans')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assessment_transfers');
    }
};
