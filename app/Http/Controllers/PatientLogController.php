<?php

namespace App\Http\Controllers;

use App\Models\PatientLog;
use App\Models\Staff;
use Illuminate\Http\Request;

class PatientLogController extends Controller
{
    public function index()
    {
        $logs = PatientLog::with('staff')->get();
        return view('patient_logs.index', compact('logs'));
    }

    public function create()
    {
        $staffs = Staff::all();
        return view('patient_logs.create', compact('staffs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'staff_id'=>'required',
            'action_type'=>'required',
            'log_date'=>'required|date',
            'details'=>'required'
        ]);

        PatientLog::create($request->all());
        return redirect()->route('patient_logs.index')->with('success','Log added.');
    }

    public function destroy(PatientLog $patientLog)
    {
        $patientLog->delete();
        return redirect()->route('patient_logs.index')->with('success','Log deleted.');
    }
}
