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
        Schema::create('application_statuses', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('certification_general_id');
            $table->unsignedBigInteger('user_account_id');
            $table->string('status')->default('Pending')->comment('Pending', 'Approved', 'Not Approved');
            $table->string('accreditation_status')->default('Not Accredited')->comment('Accredited', 'Not Accredited');
            $table->text('message')->nullable();
            $table->foreign('certification_general_id')->references('id')->on('certification_generals')->onDelete('cascade');
            $table->foreign('user_account_id')->references('id')->on('user_accounts')->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('application_statuses');
    }
};
