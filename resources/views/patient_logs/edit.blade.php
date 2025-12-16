@extends('layouts.app')

@section('content')
<h2>Edit Patient Log</h2>
<form action="{{ route('patient_logs.update', $log->patient_logs_id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Staff</label>
        <select name="staff_id" class="form-select" required>
            @foreach(\App\Models\Staff::all() as $staff)
                <option value="{{ $staff->staff_id }}" {{ $log->staff_id == $staff->staff_id ? 'selected' : '' }}>
                    {{ $staff->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Action Type</label>
        <input type="text" name="action_type" class="form-control" value="{{ $log->action_type }}" required>
    </div>

    <div class="mb-3">
        <label>Log Date</label>
        <input type="datetime-local" name="log_date" class="form-control" value="{{ date('Y-m-d\TH:i', strtotime($log->log_date)) }}" required>
    </div>

    <div class="mb-3">
        <label>Details</label>
        <textarea name="details" class="form-control" rows="4" required>{{ $log->details }}</textarea>
    </div>

    <button type="submit" class="btn btn-primary">Update</button>
</form>
@endsection
