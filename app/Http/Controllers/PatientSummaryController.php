<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Patient;
use App\Models\MedicalHistory;
use App\Models\VisitRecord;

class PatientSummaryController extends Controller
{
    public function index()
    {
        $patients = Patient::with(['medicalHistories', 'visitRecords'])->get();
        return view('patient_summaries.index', compact('patients'));
    }

    public function print(Patient $patient)
    {
        $patient->load(['medicalHistories', 'visitRecords']);
        return view('patient_summaries.print', compact('patient'));
    }
}
