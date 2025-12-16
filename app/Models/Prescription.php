<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prescription extends Model
{
    use HasFactory;

    protected $primaryKey = 'prescription_id';
    protected $fillable = [
        'treatment_plan_id','staff_id','patient_id','medication','dosage','duration'
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class,'patient_id');
    }

    public function staff()
    {
        return $this->belongsTo(Staff::class,'staff_id');
    }

    public function treatmentPlan()
    {
        return $this->belongsTo(TreatmentPlan::class,'treatment_plan_id');
    }
}
