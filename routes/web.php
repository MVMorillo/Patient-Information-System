<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Route;

use App\Models\Staff;
use App\Models\AccessControl;

use App\Http\Controllers\{
    ConsultationController,
    PatientController,
    MedicalHistoryController,
    VisitRecordController,
    TreatmentPlanController,
    PrescriptionController,
    PatientLogController,
    AcessControlController,
    StaffController,
    PatientSummaryController
};

if (Schema::hasTable('staff') && !session()->has('staff_id')) {

    $staff = Staff::first();

    if ($staff) {
        session([
            'staff_id'   => $staff->staff_id,
            'staff_role' => $staff->role,
            'staff_name' => $staff->name,
        ]);
    } else {
        $staff = Staff::create([
            'name' => 'System Admin',
            'role' => 'System Administrator',
            'contact_info' => 'N/A'
        ]);

        AccessControl::create([
            'staff_id' => $staff->staff_id,
            'role' => 'System Administrator',
            'permissions' => [
                'create_patient','update_patient','view_sensitive_data',
                'update_diagnosis','update_treatment','update_prescription',
                'add_followup','print_summary'
            ]
        ]);

        session([
            'staff_id'   => $staff->staff_id,
            'staff_role' => $staff->role,
            'staff_name' => $staff->name,
        ]);
    }
}

/*
|--------------------------------------------------------------------------
| Routes
|--------------------------------------------------------------------------
*/

Route::get('/', fn () => redirect()->route('dashboard'));

Route::get('/dashboard', fn () => view('dashboard'))->name('dashboard');

Route::resources([
    'patients'          => PatientController::class,
    'medical_histories' => MedicalHistoryController::class,
    'visit_records'     => VisitRecordController::class,
    'treatment_plans'   => TreatmentPlanController::class,
    'prescriptions'     => PrescriptionController::class,
    'patient_logs'      => PatientLogController::class,
    'access_controls'   => AcessControlController::class,
    'consultations'     => ConsultationController::class,
    'staff'             => StaffController::class,
]);

Route::post('/set-role', function (Request $request) {
    $request->validate([
        'role' => 'required|in:Medical Staff,Physician,Administrative Staff,System Administrator'
    ]);

    session([
        'staff_role' => $request->role,
        'staff_id'   => null,
    ]);

    return back();
})->name('set_role');

Route::resource('patient_summaries', PatientSummaryController::class);

// Optional: Add a custom route for printing summaries
Route::get('patient_summaries/print/{patient}', [PatientSummaryController::class, 'print'])
    ->name('patient_summaries.print');
