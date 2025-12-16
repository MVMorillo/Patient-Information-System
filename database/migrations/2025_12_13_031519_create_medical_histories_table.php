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
        Schema::create('medical_histories', function (Blueprint $table) {
            $table->id('medical_history_id');
            $table->foreignId('patient_id')->constrained('patients', 'patient_id');
            $table->string('condition');
            $table->text('notes')->nullable();
            $table->date('updated_date');
            $table->foreignId('updated_by')->constrained('staff', 'staff_id');
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('medical_histories');
    }
};
