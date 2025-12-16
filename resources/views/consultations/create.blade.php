@extends('layouts.app')

@section('content')
<h2>Add Consultation</h2>
<form action="{{ route('consultations.store') }}" method="POST">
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
        <label>Consultation Date</label>
        <input type="date" name="consultation_date" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Purpose</label>
        <input type="text" name="purpose" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Patient Status</label>
        <input type="text" name="patient_status" class="form-control" required>
    </div>

    <button type="submit" class="btn btn-primary">Save</button>
</form>
@endsection
