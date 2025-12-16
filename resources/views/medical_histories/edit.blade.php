@extends('layouts.app')

@section('content')
<h2>Edit Medical History</h2>
<form action="{{ route('medical_histories.update', $medicalHistory->medical_history_id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label>Patient</label>
        <select name="patient_id" class="form-select" required>
            @foreach($patients as $patient)
                <option value="{{ $patient->patient_id }}" {{ $medicalHistory->patient_id == $patient->patient_id ? 'selected' : '' }}>{{ $patient->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label>Condition</label>
        <input type="text" name="condition" class="form-control" value="{{ $medicalHistory->condition }}" required>
    </div>
    <div class="mb-3">
        <label>Notes</label>
        <textarea name="notes" class="form-control">{{ $medicalHistory->notes }}</textarea>
    </div>
    <div class="mb-3">
        <label>Updated By (Staff)</label>
        <select name="updated_by" class="form-select" required>
            @foreach($staffs as $staff)
                <option value="{{ $staff->staff_id }}" {{ $medicalHistory->updated_by == $staff->staff_id ? 'selected' : '' }}>{{ $staff->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label>Updated Date</label>
        <input type="date" name="updated_date" class="form-control" value="{{ $medicalHistory->updated_date }}" required>
    </div>
    <button type="submit" class="btn btn-primary">Update</button>
</form>
@endsection
