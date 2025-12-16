@extends('layouts.app')

@section('content')
<h2>Edit Medical History</h2>
<form action="{{ route('treatment_plans.update', $treatmentPlan->treatment_plan_id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label>Patient</label>
        <select name="patient_id" class="form-select" required>
            @foreach($patients as $patient)
                <option value="{{ $patient->patient_id }}" {{ $treatmentPlan->patient_id == $patient->patient_id ? 'selected' : '' }}>{{ $patient->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label>Staff</label>
        <select name="staff_id" class="form-select" required>
            @foreach($staffs as $staff)
                <option value="{{ $staff->staff_id }}" {{ $treatmentPlan->staff_id == $staff->staff_id ? 'selected' : '' }}>{{ $staff->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label>Diagnosis</label>
        <input type="text" name="diagnosis" class="form-control" value="{{ $treatmentPlan->diagnosis }}" required>
    </div>
    <div class="mb-3">
        <label>Notes</label>
        <textarea name="notes" class="form-control">{{ $treatmentPlan->notes }}</textarea>
    </div>
    <div class="mb-3">
        <label>Created Date</label>
        <input type="date" name="created_date" class="form-control" value="{{ $treatmentPlan->created_date }}" required>
    </div>
     <div class="mb-3">
        <label>Updated Date</label>
        <input type="date" name="updated_date" class="form-control" value="{{ $treatmentPlan->updated_date }}" required>
    </div>
    <button type="submit" class="btn btn-primary">Update</button>
</form>
@endsection
