@extends('layouts.app')

@section('content')
<h2>Add Treatment Plan</h2>
<form action="{{ route('treatment_plans.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label>Patient</label>
        <select name="patient_id" class="form-select" required>
            <option value="">Select Patient</option>
            @foreach($patients as $patient)
                <option value="{{ $patient->patient_id }}">{{ $patient->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label>Staff</label>
        <select name="staff_id" class="form-select" required>
            <option value="">Select Staff</option>
            @foreach($staffs as $staff)
                <option value="{{ $staff->staff_id }}">{{ $staff->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label>Diagnosis</label>
        <input type="text" name="diagnosis" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Notes</label>
        <textarea name="notes" class="form-control"></textarea>
    </div>
    <div class="mb-3">
        <label>Created Date</label>
        <input type="date" name="created_date" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Updated Date</label>
        <input type="date" name="updated_date" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-primary">Save</button>
</form>
@endsection
