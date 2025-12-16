<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Patient extends Model
{
    use HasFactory;

    protected $primaryKey = 'patient_id';
    protected $guarded = [];
    protected $fillable = [
        'name',
        'date_of_birth',
        'gender',
        'contact_info',
        'address',
        'next_of_kin',
        'patient_status'
    ];
    // app/Models/Patient.php


    // ...

    public function getAgeAttribute()
    {
        return Carbon::parse($this->date_of_birth)->age;
    }


    public function visitRecords()
    {
        return $this->hasMany(VisitRecord::class, 'patient_id');
    }

    public function medicalHistories()
    {
        return $this->hasMany(MedicalHistory::class, 'patient_id');
    }

    public function treatmentPlans()
    {
        return $this->hasMany(TreatmentPlan::class, 'patient_id');
    }
}
