<?php

namespace App\Http\Controllers;

use App\Models\AccessControl;
use App\Models\Staff;
use Illuminate\Http\Request;

class AcessControlController extends Controller
{
    public function index()
    {
        $controls = AccessControl::with('staff')->get();
        return view('access_controls.index', compact('controls'));
    }

    public function create()
    {
        $staffs = Staff::all();

        $rolePermissions = $this->rolePermissions();

        return view('access_controls.create', compact('staffs','rolePermissions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'staff_id' => 'required',
            'role' => 'required',
            'permissions' => 'required|array'
        ]);

        AccessControl::create([
            'staff_id' => $request->staff_id,
            'role' => $request->role,
            'permissions' => $request->permissions,
        ]);

        return redirect()->route('access_controls.index')
                         ->with('success','Access control added.');
    }

    public function edit(AccessControl $accessControl)
    {
        $staffs = Staff::all();
        $rolePermissions = $this->rolePermissions();

        return view('access_controls.edit', compact('accessControl','staffs','rolePermissions'));
    }

    public function update(Request $request, AccessControl $accessControl)
    {
        $request->validate([
            'staff_id' => 'required',
            'role' => 'required',
            'permissions' => 'required|array'
        ]);

        $accessControl->update([
            'staff_id' => $request->staff_id,
            'role' => $request->role,
            'permissions' => $request->permissions,
        ]);

        return redirect()->route('access_controls.index')
                         ->with('success','Access control updated.');
    }

    public function destroy(AccessControl $accessControl)
    {
        $accessControl->delete();
        return redirect()->route('access_controls.index')->with('success','Access control deleted.');
    }

    private function rolePermissions()
    {
        return [
            'Medical Staff' => ['create_patient','update_patient','add_visit','print_summary'],
            'Physician' => ['update_diagnosis','update_treatment','update_prescription','add_followup'],
            'Administrative Staff' => ['update_contact','verify_info','print_summary'],
            'System Administrator' => [
                'create_patient','update_patient','add_visit','update_diagnosis',
                'update_treatment','update_prescription','update_contact','verify_info',
                'add_followup','print_summary','view_sensitive_data'
            ],
        ];
    }
}
