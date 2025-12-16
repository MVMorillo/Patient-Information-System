<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Consultation extends Model
{
    use HasFactory;

    protected $primaryKey = 'consultation_id';
    protected $fillable = [
        'patient_id','staff_id','consultation_date','purpose','patient_status'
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
