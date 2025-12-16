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
        Schema::create('patient_logs', function (Blueprint $table) {
            $table->id('patient_logs_id');
            $table->foreignId('staff_id')->constrained('staff', 'staff_id');
            $table->string('action_type');
            $table->dateTime('log_date');
            $table->text('details');
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('patient_logs');
    }
};
