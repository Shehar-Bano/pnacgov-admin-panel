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
        Schema::create('application_transfers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('certification_general_id');
            $table->string('from_role')->nullable(); // Previous role
            $table->string('to_role');              // New assigned role
            $table->text('comment')->nullable();

            $table->foreign('certification_general_id')->references('id')->on('certification_generals')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('application_transfers');
    }
};
