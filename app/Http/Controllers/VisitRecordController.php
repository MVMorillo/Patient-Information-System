<?php

namespace App\Http\Controllers;

use App\Models\VisitRecord;
use App\Models\Patient;
use App\Models\Staff;
use App\Models\PatientLog;
use Illuminate\Http\Request;

class VisitRecordController extends Controller
{
    public function index()
    {
        $visits = VisitRecord::with('patient', 'staff')->get();
        return view('visit_records.index', compact('visits'));
    }

    public function create()
    {
        $patients = Patient::all();
        $staffs = Staff::all();
        return view('visit_records.create', compact('patients', 'staffs'));
    }

    public function store(Request $request)
    {

        $request->validate([
            'patient_id' => 'required|exists:patients,patient_id',
            'staff_id' => 'required|exists:staff,staff_id',
            'visit_date' => 'required|date',
            'attending_physician' => 'required|string|max:255',
            'reason_for_visit' => 'required|string',
        ]);

        $visit = VisitRecord::create([
            'patient_id' => $request->patient_id,
            'staff_id' => session('staff_id') ?? $request->staff_id,
            'visit_date' => $request->visit_date,
            'attending_physician' => $request->attending_physician,
            'reason_for_visit' => $request->reason_for_visit,
        ]);

        PatientLog::create([
            'staff_id' => auth()->id() ?? 1,
            'action_type' => 'ADD_VISIT',
            'log_date' => now(),
            'details' => 'Added visit for patient: ' . $visit->patient->name,
        ]);

        return redirect()->route('visit_records.index')->with('success', 'Visit record added.');
    }


    public function edit(VisitRecord $visitRecord)
    {
        $patients = Patient::all();
        $staffs = Staff::all();
        return view('visit_records.edit', compact('visitRecord', 'patients', 'staffs'));
    }

    public function update(Request $request, VisitRecord $visitRecord)
    {
        $request->validate([
            'patient_id' => 'required',
            'staff_id' => 'required',
            'visit_date' => 'required|date',
            'attending_physician' => 'required',
            'reason_for_visit' => 'required'
        ]);

        $visitRecord->update($request->all());
        return redirect()->route('visit_records.index')->with('success', 'Visit record updated.');
    }

    public function destroy(VisitRecord $visitRecord)
    {
        $visitRecord->delete();
        return redirect()->route('visit_records.index')->with('success', 'Visit record deleted.');
    }
}
