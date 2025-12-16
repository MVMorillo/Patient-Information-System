<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\AccessControl;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    private function getAccess()
    {
        $staffId = session('staff_id');
        if (!$staffId) return null;

        return AccessControl::where('staff_id', $staffId)->first();
    }

    public function index()
    {
        $patients = Patient::all();

        $access = $this->getAccess();
        // Failsafe: assume System Admin if null
        $access = $access ?? (object)[
            'role' => 'System Administrator',
            'permissions' => ['create_patient','update_patient','view_sensitive_data']
        ];

        return view('patients.index', compact('patients', 'access'));
    }

    public function create()
    {
        $access = $this->getAccess();
        $access = $access ?? (object)[
            'role' => 'System Administrator',
            'permissions' => ['create_patient','update_patient','view_sensitive_data']
        ];

        $sensitiveDataAllowed = $access->role === 'System Administrator' || in_array('view_sensitive_data', $access->permissions);

        return view('patients.create', compact('sensitiveDataAllowed', 'access'));
    }

    public function store(Request $request)
    {
        $access = $this->getAccess();
        $access = $access ?? (object)[
            'role' => 'System Administrator',
            'permissions' => ['create_patient','update_patient','view_sensitive_data']
        ];

        if ($access->role !== 'System Administrator' && !in_array('create_patient', $access->permissions)) {
            abort(403, 'No permission to create patient.');
        }

        $validated = $request->validate([
            'name'=>'required','date_of_birth'=>'required|date','gender'=>'required',
            'address'=>'required','patient_status'=>'required',
            'contact_info'=>'nullable','next_of_kin'=>'nullable',
        ]);

        if ($access->role !== 'System Administrator' && !in_array('view_sensitive_data', $access->permissions)) {
            unset($validated['contact_info'], $validated['next_of_kin']);
        }

        Patient::create($validated);

        return redirect()->route('patients.index')->with('success','Patient added.');
    }

    public function edit(Patient $patient)
    {
        $access = $this->getAccess();
        $access = $access ?? (object)[
            'role' => 'System Administrator',
            'permissions' => ['create_patient','update_patient','view_sensitive_data']
        ];

        $sensitiveDataAllowed = $access->role === 'System Administrator' || in_array('view_sensitive_data', $access->permissions);

        return view('patients.edit', compact('patient','sensitiveDataAllowed','access'));
    }

    public function update(Request $request, Patient $patient)
    {
        $access = $this->getAccess();
        $access = $access ?? (object)[
            'role' => 'System Administrator',
            'permissions' => ['create_patient','update_patient','view_sensitive_data']
        ];

        if ($access->role !== 'System Administrator' && !in_array('update_patient', $access->permissions)) {
            abort(403, 'No permission to update patient.');
        }

        $validated = $request->validate([
            'name'=>'required','date_of_birth'=>'required|date','gender'=>'required',
            'address'=>'required','patient_status'=>'required',
            'contact_info'=>'nullable','next_of_kin'=>'nullable',
        ]);

        if ($access->role !== 'System Administrator' && !in_array('view_sensitive_data', $access->permissions)) {
            unset($validated['contact_info'], $validated['next_of_kin']);
        }

        $patient->update($validated);

        return redirect()->route('patients.index')->with('success','Patient updated.');
    }

    public function destroy(Patient $patient)
    {
        $access = $this->getAccess();
        $access = $access ?? (object)[
            'role' => 'System Administrator',
            'permissions' => ['create_patient','update_patient','view_sensitive_data']
        ];

        if (!($access->role === 'System Administrator' || $access->role === 'Administrative Staff')) {
            abort(403,'No permission to archive.');
        }

        $patient->update(['patient_status'=>'archived']);
        return redirect()->route('patients.index')->with('success','Patient archived.');
    }

    public function show(Patient $patient)
    {
        $access = $this->getAccess();
        $access = $access ?? (object)[
            'role' => 'System Administrator',
            'permissions' => ['create_patient','update_patient','view_sensitive_data']
        ];

        $sensitiveDataAllowed = $access->role === 'System Administrator' || in_array('view_sensitive_data', $access->permissions);

        return view('patients.show', compact('patient','sensitiveDataAllowed','access'));
    }
}
