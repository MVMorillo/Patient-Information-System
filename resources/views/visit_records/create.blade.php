@extends('layouts.app')

@section('content')
<h2>Add Visit Record</h2>
<form action="{{ route('visit_records.store') }}" method="POST">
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
        <label>Visit Date</label>
        <input type="date" name="visit_date" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Attending Physician</label>
        <select name="attending_physician" class="form-select" required>
            <option value="">-- Select Physician --</option>
            @foreach($staffs as $staff)
            @if($staff->role === 'Physician')
            <option value="{{ $staff->name }}">{{ $staff->name }}</option>
            @endif
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Reason For Visit</label>
        <textarea name="reason_for_visit" class="form-control"></textarea>
    </div>
    <button type="submit" class="btn btn-primary">Save</button>
</form>
@endsection