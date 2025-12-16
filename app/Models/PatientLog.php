<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PatientLog extends Model
{
    use HasFactory;

    protected $primaryKey = 'patient_logs_id';
    protected $fillable = ['staff_id','action_type','log_date','details'];

    public function staff()
    {
        return $this->belongsTo(Staff::class,'staff_id');
    }
}
