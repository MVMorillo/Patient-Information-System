<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MedicalHistory extends Model
{
    use HasFactory;

    protected $primaryKey = 'medical_history_id';
    protected $fillable = [
        'patient_id',
        'condition',
        'notes',
        'updated_date',
        'updated_by'
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class, 'patient_id');
    }

    public function staff()
    {
        return $this->belongsTo(Staff::class, 'updated_by');
    }
}
