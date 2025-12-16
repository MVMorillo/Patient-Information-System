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
        Schema::create('prescriptions', function (Blueprint $table) {
            $table->id('prescription_id');
            $table->foreignId('treatment_plan_id')->constrained('treatment_plans', 'treatment_plan_id');
            $table->foreignId('staff_id')->constrained('staff', 'staff_id');
            $table->foreignId('patient_id')->constrained('patients', 'patient_id');
            $table->string('medication');
            $table->string('dosage');
            $table->string('duration');
            $table->timestamps();
        }); 

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prescriptions');
    }
};
