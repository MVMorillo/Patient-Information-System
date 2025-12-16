@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Staff</h2>

    <form action="{{ route('staff.update', $staff->staff_id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Name</label>
            <input 
                type="text" 
                name="name" 
                class="form-control" 
                value="{{ $staff->name }}" 
                required
            >
        </div>

        <div class="mb-3">
            <label class="form-label">Role</label>
            <select name="role" class="form-select" required>
                <option value="">-- Select Role --</option>

                <option value="Medical Staff"
                    {{ $staff->role === 'Medical Staff' ? 'selected' : '' }}>
                    Medical Staff
                </option>

                <option value="Physician"
                    {{ $staff->role === 'Physician' ? 'selected' : '' }}>
                    Physician
                </option>

                <option value="Administrative Staff"
                    {{ $staff->role === 'Administrative Staff' ? 'selected' : '' }}>
                    Administrative Staff
                </option>

                <option value="System Administrator"
                    {{ $staff->role === 'System Administrator' ? 'selected' : '' }}>
                    System Administrator
                </option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Contact Info</label>
            <input 
                type="text" 
                name="contact_info" 
                class="form-control" 
                value="{{ $staff->contact_info }}" 
                required
            >
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('staff.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
