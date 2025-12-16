@extends('layouts.app')

@section('content')
<h2>Edit Medical History</h2>
<form action="{{ route('visit_records.update', $visitRecord->visit_record_id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label>Patient</label>
        <select name="patient_id" class="form-select" required>
            @foreach($patients as $patient)
                <option value="{{ $patient->patient_id }}" {{ $visitRecord->patient_id == $patient->patient_id ? 'selected' : '' }}>{{ $patient->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label>Staff</label>
        <select name="staff_id" class="form-select" required>
            @foreach($staffs as $staff)
                <option value="{{ $staff->staff_id }}" {{ $visitRecord->updated_by == $staff->staff_id ? 'selected' : '' }}>{{ $staff->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label>Visit Date</label>
        <input type="date" name="visit_date" class="form-control" value="{{ $visitRecord->visit_date }}" required>
    </div>
    <div class="mb-3">
        <label>Attending Physician</label>
        <input type="text" name="attending_physician" class="form-control" value="{{ $visitRecord->attending_physician }}" required>
    </div>
    <div class="mb-3">
        <label>Reason For Visit</label>
        <textarea name="reason_for_visit" class="form-control">{{ $visitRecord->reason_for_visit }}</textarea>
    </div>
    <button type="submit" class="btn btn-primary">Update</button>
</form>
@endsection
