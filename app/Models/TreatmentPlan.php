<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TreatmentPlan extends Model
{
    use HasFactory;

    protected $primaryKey = 'treatment_plan_id';
    protected $fillable = [
        'patient_id', 'staff_id', 'diagnosis', 'notes', 'created_date', 'updated_date'
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class,'patient_id');
    }

    public function staff()
    {
        return $this->belongsTo(Staff::class,'staff_id');
    }
}
