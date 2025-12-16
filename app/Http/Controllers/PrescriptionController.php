<?php

namespace App\Http\Controllers;

use App\Models\Prescription;
use App\Models\Patient;
use App\Models\Staff;
use App\Models\TreatmentPlan;
use Illuminate\Http\Request;

class PrescriptionController extends Controller
{
    public function index()
    {
        $prescriptions = Prescription::with('patient','staff','treatmentPlan')->get();
        return view('prescriptions.index', compact('prescriptions'));
    }

    public function create()
    {
        $patients = Patient::all();
        $staffs = Staff::all();
        $plans = TreatmentPlan::all();
        return view('prescriptions.create', compact('patients','staffs','plans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'patient_id'=>'required|exists:patients,patient_id',
            'treatment_plan_id'=>'required|exists:treatment_plans,treatment_plan_id',
            'staff_id'=>'required|exists:staff,staff_id',
            'medication'=>'required|string|max:255',
            'dosage'=>'required|string|max:255',
            'duration'=>'required|string|max:255'
        ]);

        Prescription::create($request->only([
            'patient_id','treatment_plan_id','staff_id','medication','dosage','duration'
        ]));

        return redirect()->route('prescriptions.index')->with('success','Prescription added.');
    }


    public function edit(Prescription $prescription)
    {
        $patients = Patient::all();
        $staffs = Staff::all();
        $plans = TreatmentPlan::all();
        return view('prescriptions.edit', compact('prescription','patients','staffs','plans'));
    }

    public function update(Request $request, Prescription $prescription)
    {
        $request->validate([
            'treatment_plan_id'=>'required',
            'staff_id'=>'required',
            'patient_id'=>'required',
            'medication'=>'required',
            'dosage'=>'required',
            'duration'=>'required'
        ]);

        $prescription->update($request->all());
        return redirect()->route('prescriptions.index')->with('success','Prescription updated.');
    }

    public function destroy(Prescription $prescription)
    {
        $prescription->delete();
        return redirect()->route('prescriptions.index')->with('success','Prescription deleted.');
    }
}
