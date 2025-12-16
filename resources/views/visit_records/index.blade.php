@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between mb-3">
    <h2>Visit Records</h2>
    <a href="{{ route('visit_records.create') }}" class="btn btn-success">Add Visit</a>
</div>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Patient</th>
            <th>Staff</th>
            <th>Date</th>
            <th>Attending Physician</th>
            <th>Reason</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($visits as $visit)
        <tr>
            <td>{{ $visit->visit_record_id }}</td>
            <td>{{ $visit->patient->name }}</td>
            <td>{{ $visit->staff->name }}</td>
            <td>{{ $visit->visit_date }}</td>
            <td>{{ $visit->attending_physician }}</td>
            <td>{{ $visit->reason_for_visit }}</td>
            <td>
                <a href="{{ route('visit_records.edit', $visit->visit_record_id) }}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ route('visit_records.destroy', $visit->visit_record_id) }}" method="POST" style="display:inline;">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
