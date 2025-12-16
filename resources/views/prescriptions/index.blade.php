@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between mb-3">
    <h2>Prescriptions</h2>
    <a href="{{ route('prescriptions.create') }}" class="btn btn-success">Add Prescription</a>
</div>

<table class="table table-bordered table-striped">
<thead>
<tr>
    <th>ID</th>
    <th>Patient</th>
    <th>Staff</th>
    <th>Treatment Plan</th>
    <th>Medication</th>
    <th>Dosage</th>
    <th>Duration</th>
    <th>Actions</th>
</tr>
</thead>
<tbody>
@foreach($prescriptions as $prescription)
<tr>
    <td>{{ $prescription->prescription_id }}</td>
    <td>{{ $prescription->patient->name }}</td>
    <td>{{ $prescription->staff->name }}</td>
    <td>{{ $prescription->treatmentPlan->diagnosis }}</td>
    <td>{{ $prescription->medication }}</td>
    <td>{{ $prescription->dosage }}</td>
    <td>{{ $prescription->duration }}</td>
    <td>
        <a href="{{ route('prescriptions.edit', $prescription->prescription_id) }}" class="btn btn-warning btn-sm">Edit</a>
        <form action="{{ route('prescriptions.destroy', $prescription->prescription_id) }}" method="POST" style="display:inline;">
            @csrf @method('DELETE')
            <button class="btn btn-danger btn-sm">Delete</button>
        </form>
    </td>
</tr>
@endforeach
</tbody>
</table>
@endsection
