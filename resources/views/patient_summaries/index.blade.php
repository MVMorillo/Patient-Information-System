@extends('layouts.app')

@section('content')
<h3>Patient Summaries</h3>
<table class="table table-striped">
    <thead>
        <tr>
            <th>Patient ID</th>
            <th>Name</th>
            <th>Age</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($patients as $patient)
        <tr>
            <td>{{ $patient->patient_id }}</td>
            <td>{{ $patient->name}}</td>
            <td>{{ $patient->age}}</td>
            <td>
                <a href="{{ route('patient_summaries.print', $patient->patient_id) }}" class="btn btn-sm btn-primary" target="_blank">
                    <i class="bi bi-printer"></i> Print
                </a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
