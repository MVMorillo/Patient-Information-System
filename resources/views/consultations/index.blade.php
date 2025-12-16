@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h2>Consultations</h2>
    <a href="{{ route('consultations.create') }}" class="btn btn-success">Add Consultation</a>
</div>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Patient</th>
            <th>Staff</th>
            <th>Consultation Date</th>
            <th>Purpose</th>
            <th>Patient Status</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($consultations as $consultation)
        <tr>
            <td>{{ $consultation->consultation_id }}</td>
            <td>{{ $consultation->patient->name }}</td>
            <td>{{ $consultation->staff->name }}</td>
            <td>{{ $consultation->consultation_date }}</td>
            <td>{{ $consultation->purpose }}</td>
            <td>{{ $consultation->patient_status }}</td>
            <td>
                <a href="{{ route('consultations.edit', $consultation->consultation_id) }}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ route('consultations.destroy', $consultation->consultation_id) }}" method="POST" style="display:inline;">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
