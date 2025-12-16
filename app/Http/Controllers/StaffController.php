<?php

namespace App\Http\Controllers;

use App\Models\Staff;
use App\Models\AccessControl;

use Illuminate\Http\Request;

class StaffController extends Controller
{
    public function index()
    {
        if(session('staff_role') !== 'System Administrator'){
            abort(403, 'Unauthorized.');
        }

        $staffs = Staff::all(); // <- fetch all staff
        return view('staff.index', compact('staffs')); 
    }



    public function create()
    {
        return view('staff.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'=>'required|string|max:255',
            'role'=>'required|string|max:100',
            'contact_info'=>'required|string|max:255'
        ]);

        Staff::create($request->all());
        return redirect()->route('staff.index')->with('success','Staff added.');
    }

    public function edit(Staff $staff)
    {
        return view('staff.edit', compact('staff'));
    }

    public function update(Request $request, Staff $staff)
    {
        $request->validate([
            'name'=>'required|string|max:255',
            'role'=>'required|string|max:100',
            'contact_info'=>'required|string|max:255'
        ]);

        $staff->update($request->all());
        return redirect()->route('staff.index')->with('success','Staff updated.');
    }

    public function destroy(Staff $staff)
    {
        $staff->delete();
        return redirect()->route('staff.index')->with('success','Staff deleted.');
    }
}
