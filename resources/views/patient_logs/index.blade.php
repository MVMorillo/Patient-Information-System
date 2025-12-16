@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h2>Patient Logs</h2>
    <a href="{{ route('patient_logs.create') }}" class="btn btn-success">Add Log</a>
</div>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Staff</th>
            <th>Action Type</th>
            <th>Log Date</th>
            <th>Details</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($logs as $log)
        <tr>
            <td>{{ $log->patient_logs_id }}</td>
            <td>{{ $log->staff->name }}</td>
            <td>{{ $log->action_type }}</td>
            <td>{{ $log->log_date }}</td>
            <td>{{ $log->details }}</td>
            <td>
                <a href="{{ route('patient_logs.edit', $log->patient_logs_id) }}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ route('patient_logs.destroy', $log->patient_logs_id) }}" method="POST" style="display:inline;">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
