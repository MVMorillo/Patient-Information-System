@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Edit Patient</h3>

    <form method="POST" action="{{ route('patients.update', $patient->patient_id) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Name</label>
            <input type="text" name="name" class="form-control" value="{{ $patient->name }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Date of Birth</label>
            <input type="date" name="date_of_birth" class="form-control" value="{{ $patient->date_of_birth }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Gender</label>
            <select name="gender" class="form-control" required>
                <option value="Male" {{ $patient->gender === 'Male' ? 'selected' : '' }}>Male</option>
                <option value="Female" {{ $patient->gender === 'Female' ? 'selected' : '' }}>Female</option>
            </select>
        </div>

        @if($sensitiveDataAllowed)
        <div class="mb-3">
            <label class="form-label">Contact Info</label>
            <input type="text" name="contact_info" class="form-control" value="{{ $patient->contact_info }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Next of Kin</label>
            <input type="text" name="next_of_kin" class="form-control" value="{{ $patient->next_of_kin }}">
        </div>
        @endif

        <div class="mb-3">
            <label class="form-label">Address</label>
            <input type="text" name="address" class="form-control" value="{{ $patient->address }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="patient_status" class="form-control" required>
                <option value="active" {{ $patient->patient_status === 'active' ? 'selected' : '' }}>Active</option>
                <option value="archived" {{ $patient->patient_status === 'archived' ? 'selected' : '' }}>Archived</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('patients.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
