<?php

namespace App\Http\Controllers;

use App\Models\Consultation;
use App\Models\Patient;
use App\Models\Staff;
use Illuminate\Http\Request;

class ConsultationController extends Controller
{
    public function index()
    {
        $consultations = Consultation::with('patient','staff')->get();
        return view('consultations.index', compact('consultations'));
    }

    public function create()
    {
        $patients = Patient::all();
        $staffs = Staff::all();
        return view('consultations.create', compact('patients','staffs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'patient_id'=>'required',
            'staff_id'=>'required',
            'consultation_date'=>'required|date',
            'purpose'=>'required',
            'patient_status'=>'required'
        ]);

        Consultation::create($request->all());
        return redirect()->route('consultations.index')->with('success','Consultation added.');
    }

    public function edit(Consultation $consultation)
    {
        $patients = Patient::all();
        $staffs = Staff::all();
        return view('consultations.edit', compact('consultation','patients','staffs'));
    }

    public function update(Request $request, Consultation $consultation)
    {
        $request->validate([
            'patient_id'=>'required',
            'staff_id'=>'required',
            'consultation_date'=>'required|date',
            'purpose'=>'required',
            'patient_status'=>'required'
        ]);

        $consultation->update($request->all());
        return redirect()->route('consultations.index')->with('success','Consultation updated.');
    }

    public function destroy(Consultation $consultation)
    {
        $consultation->delete();
        return redirect()->route('consultations.index')->with('success','Consultation deleted.');
    }
}
