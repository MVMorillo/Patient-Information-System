<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Staff extends Model
{
    use HasFactory;

    protected $primaryKey = 'staff_id';
    protected $fillable = [
        'name', 'role', 'contact_info'
    ];
    protected $guarded = [];


    public function consultations()
    {
        return $this->hasMany(Consultation::class, 'staff_id');
    }

    public function treatmentPlans()
    {
        return $this->hasMany(TreatmentPlan::class, 'staff_id');
    }

    public function prescriptions()
    {
        return $this->hasMany(Prescription::class, 'staff_id');
    }

    public function medicalHistories()
    {
        return $this->hasMany(MedicalHistory::class, 'updated_by');
    }

    public function accessControls()
    {
        return $this->hasMany(AccessControl::class,'staff_id','staff_id');
    }

    public function patientLogs()
    {
        return $this->hasMany(PatientLog::class, 'staff_id');
    }
}
