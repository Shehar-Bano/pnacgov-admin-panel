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
        Schema::create('first_iaf_codes', function (Blueprint $table) {
            $table->id();
            $table->enum('code', ['9001', '14001', '45001'])->nullable();
            $table->string('technical_cluster')->nullable();
            $table->string('iaf_code')->nullable();
            $table->text('description')->nullable();
            $table->foreignId('technical_cluster_id')->constrained('technical_clusters')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('first_iaf_codes');
    }
};
