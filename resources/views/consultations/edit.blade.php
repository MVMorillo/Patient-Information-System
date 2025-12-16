@extends('layouts.app')

@section('content')
<h2>Edit Consultation</h2>
<form action="{{ route('consultations.update', $consultation->consultation_id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Patient</label>
        <select name="patient_id" class="form-select" required>
            @foreach($patients as $patient)
                <option value="{{ $patient->patient_id }}" {{ $consultation->patient_id == $patient->patient_id ? 'selected' : '' }}>
                    {{ $patient->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Staff</label>
        <select name="staff_id" class="form-select" required>
            @foreach($staffs as $staff)
                <option value="{{ $staff->staff_id }}" {{ $consultation->staff_id == $staff->staff_id ? 'selected' : '' }}>
                    {{ $staff->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Consultation Date</label>
        <input type="date" name="consultation_date" class="form-control" value="{{ $consultation->consultation_date }}" required>
    </div>

    <div class="mb-3">
        <label>Purpose</label>
        <input type="text" name="purpose" class="form-control" value="{{ $consultation->purpose }}" required>
    </div>

    <div class="mb-3">
        <label>Patient Status</label>
        <input type="text" name="patient_status" class="form-control" value="{{ $consultation->patient_status }}" required>
    </div>

    <button type="submit" class="btn btn-primary">Update</button>
</form>
@endsection
