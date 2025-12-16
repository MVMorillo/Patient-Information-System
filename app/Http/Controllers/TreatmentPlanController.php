<?php

namespace App\Http\Controllers;

use App\Models\TreatmentPlan;
use App\Models\Patient;
use App\Models\Staff;
use Illuminate\Http\Request;

class TreatmentPlanController extends Controller
{
    public function index()
    {
        $plans = TreatmentPlan::with('patient','staff')->get();
        return view('treatment_plans.index', compact('plans'));
    }

    public function create()
    {
        $patients = Patient::all();
        $staffs = Staff::all();
        return view('treatment_plans.create', compact('patients','staffs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'patient_id'=>'required',
            'staff_id'=>'required',
            'diagnosis'=>'required',
            'created_date'=>'required|date'
        ]);

        TreatmentPlan::create($request->all());
        return redirect()->route('treatment_plans.index')->with('success','Treatment plan added.');
    }

    public function edit(TreatmentPlan $treatmentPlan)
    {
        $patients = Patient::all();
        $staffs = Staff::all();
        return view('treatment_plans.edit', compact('treatmentPlan','patients','staffs'));
    }

    public function update(Request $request, TreatmentPlan $treatmentPlan)
    {
        $request->validate([
            'patient_id'=>'required',
            'staff_id'=>'required',
            'diagnosis'=>'required',
            'updated_date'=>'nullable|date'
        ]);

        $treatmentPlan->update($request->all());
        return redirect()->route('treatment_plans.index')->with('success','Treatment plan updated.');
    }

    public function destroy(TreatmentPlan $treatmentPlan)
    {
        $treatmentPlan->delete();
        return redirect()->route('treatment_plans.index')->with('success','Treatment plan deleted.');
    }
}
