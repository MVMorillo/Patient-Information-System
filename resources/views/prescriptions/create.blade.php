@extends('layouts.app')

@section('content')
<div class="container">
    <h3 class="mb-4">Add Prescription</h3>

    {{-- Display Validation Errors --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('prescriptions.store') }}" method="POST">
        @csrf

        {{-- Patient --}}
        <div class="mb-3">
            <label for="patient_id" class="form-label">Patient</label>
            <select name="patient_id" id="patient_id" class="form-select" required>
                <option value="">-- Select Patient --</option>
                @foreach($patients as $patient)
                    <option value="{{ $patient->patient_id }}">{{ $patient->name }}</option>
                @endforeach
            </select>
        </div>

        {{-- Treatment Plan --}}
        <div class="mb-3">
            <label for="treatment_plan_id" class="form-label">Treatment Plan</label>
            <select name="treatment_plan_id" id="treatment_plan_id" class="form-select" required>
                <option value="">-- Select Treatment Plan --</option>
                @foreach($plans as $plan)
                    <option value="{{ $plan->treatment_plan_id }}">{{ $plan->diagnosis }}</option>
                @endforeach
            </select>
        </div>

        {{-- Physician / Staff --}}
        <div class="mb-3">
            <label for="staff_id" class="form-label">Physician</label>
            <select name="staff_id" id="staff_id" class="form-select" required>
                <option value="">-- Select Physician --</option>
                @foreach($staffs as $staff)
                    @if($staff->role === 'Physician')
                        <option value="{{ $staff->staff_id }}">{{ $staff->name }}</option>
                    @endif
                @endforeach
            </select>
        </div>

        {{-- Medication --}}
        <div class="mb-3">
            <label for="medication" class="form-label">Medication</label>
            <input type="text" class="form-control" id="medication" name="medication" required>
        </div>

        {{-- Dosage --}}
        <div class="mb-3">
            <label for="dosage" class="form-label">Dosage</label>
            <input type="text" class="form-control" id="dosage" name="dosage" required>
        </div>

        {{-- Duration --}}
        <div class="mb-3">
            <label for="duration" class="form-label">Duration</label>
            <input type="text" class="form-control" id="duration" name="duration" required>
        </div>

        {{-- Buttons --}}
        <button type="submit" class="btn btn-primary">Save Prescription</button>
        <a href="{{ route('prescriptions.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
