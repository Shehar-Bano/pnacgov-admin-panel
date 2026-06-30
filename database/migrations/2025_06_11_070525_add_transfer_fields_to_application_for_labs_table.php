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
        Schema::table('application_for_labs', function (Blueprint $table) {
            $table->string('assigned_role')->nullable();
            $table->text('comment')->nullable();
            $table->string('transferred_by')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('application_for_labs', function (Blueprint $table) {
            //
        });
    }
};
