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
        Schema::create('visit_records', function (Blueprint $table) {
            $table->id('visit_record_id');
            $table->foreignId('patient_id')->constrained('patients', 'patient_id');
            $table->foreignId('staff_id')->constrained('staff', 'staff_id');
            $table->date('visit_date');
            $table->string('attending_physician');
            $table->string('reason_for_visit');
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('visit_records');
    }
};
