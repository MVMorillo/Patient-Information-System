<?php

namespace App\Http\Controllers;

use App\Models\MedicalHistory;
use App\Models\Patient;
use App\Models\Staff;
use App\Models\Consultation;
use App\Models\PatientLog;
use Illuminate\Http\Request;

class MedicalHistoryController extends Controller
{
    public function index()
    {
        $histories = MedicalHistory::with('patient','staff')->get();
        return view('medical_histories.index', compact('histories'));
    }

    public function create()
    {
        $patients = Patient::all();
        $staffs = Staff::all();
        return view('medical_histories.create', compact('patients','staffs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'patient_id'=>'required',
            'condition'=>'required',
            'updated_date'=>'required|date',
            'updated_by'=>'required'
        ]);

        MedicalHistory::create($request->all());
        return redirect()->route('medical_histories.index')->with('success','Medical history added.');
    }

    public function edit(MedicalHistory $medicalHistory)
    {
        $patients = Patient::all();
        $staffs = Staff::all();
        return view('medical_histories.edit', compact('medicalHistory','patients','staffs'));
    }

    public function update(Request $request, MedicalHistory $medicalHistory)
    {
        $role = session('staff_role');

        if ($role === 'Medical Staff') {
            // check recent consultation
            $recentConsult = Consultation::where('patient_id', $medicalHistory->patient_id)
                                ->where('consultation_date', '>=', now()->subDay())
                                ->exists();
            if (!$recentConsult) {
                abort(403, 'Medical Staff can only update after consultation.');
            }
        } elseif ($role !== 'Physician') {
            abort(403, 'Unauthorized.');
        }

        $medicalHistory->update([
            'condition' => $request->condition,
            'notes' => $request->notes,
            'updated_date' => now(),
            'updated_by' => auth()->id() ?? 0,
        ]);

        // Log update
        PatientLog::create([
            'staff_id' => auth()->id() ?? 0,
            'action_type' => 'UPDATE_MEDICAL_HISTORY',
            'log_date' => now(),
            'details' => 'Updated medical history for ' . $medicalHistory->patient->name,
        ]);

        return redirect()->route('medical_histories.index')->with('success', 'Medical history updated.');
    }


    public function destroy(MedicalHistory $medicalHistory)
    {
        $medicalHistory->delete();
        return redirect()->route('medical_histories.index')->with('success','Medical history deleted.');
    }
}
