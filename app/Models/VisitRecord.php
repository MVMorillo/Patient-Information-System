<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VisitRecord extends Model
{
    use HasFactory;

    protected $primaryKey = 'visit_record_id';
    protected $fillable = [
        'patient_id', 'staff_id', 'visit_date', 'attending_physician', 'reason_for_visit'
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class, 'patient_id');
    }

    public function staff()
    {
        return $this->belongsTo(Staff::class, 'staff_id');
    }
}
