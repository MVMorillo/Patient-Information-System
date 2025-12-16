@extends('layouts.app')

@section('content')
<h2>Add Medical History</h2>
<form action="{{ route('medical_histories.store') }}" method="POST">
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
        <label>Condition</label>
        <input type="text" name="condition" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Notes</label>
        <textarea name="notes" class="form-control"></textarea>
    </div>
    <div class="mb-3">
        <label>Updated By (Staff)</label>
        <select name="updated_by" class="form-select" required>
            <option value="">Select Staff</option>
            @foreach($staffs as $staff)
                <option value="{{ $staff->staff_id }}">{{ $staff->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label>Updated Date</label>
        <input type="date" name="updated_date" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-primary">Save</button>
</form>
@endsection
