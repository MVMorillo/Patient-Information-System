@extends('layouts.app')

@section('content')
<h2>Add Patient Log</h2>
<form action="{{ route('patient_logs.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label>Staff</label>
        <select name="staff_id" class="form-select" required>
            <option value="">Select Staff</option>
            @foreach(\App\Models\Staff::all() as $staff)
                <option value="{{ $staff->staff_id }}">{{ $staff->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Action Type</label>
        <input type="text" name="action_type" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Log Date</label>
        <input type="datetime-local" name="log_date" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Details</label>
        <textarea name="details" class="form-control" rows="4" required></textarea>
    </div>

    <button type="submit" class="btn btn-primary">Save</button>
</form>
@endsection
