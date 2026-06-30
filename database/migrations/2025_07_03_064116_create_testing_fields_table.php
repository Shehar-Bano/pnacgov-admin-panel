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
        Schema::create('testing_fields', function (Blueprint $table) {
            $table->id();
            $table->string('testing_name')->nullable();
            $table->string('sub_field_name')->nullable();
            $table->foreignId('sub_field_id')->constrained('sub_fields')->onDelete('cascade');
            $table->foreignId('scheme_id')->constrained('schemes')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('testing_fields');
    }
};
