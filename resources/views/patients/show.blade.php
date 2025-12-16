@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Patient Details</h3>

    <table class="table">
        <tr><th>Name</th><td>{{ $patient->name }}</td></tr>
        <tr><th>Date of Birth</th><td>{{ $patient->date_of_birth }}</td></tr>
        <tr><th>Gender</th><td>{{ $patient->gender }}</td></tr>
        <tr><th>Address</th><td>{{ $patient->address }}</td></tr>
        <tr><th>Contact Info</th><td>{{ $sensitiveDataAllowed ? $patient->contact_info : 'Hidden' }}</td></tr>
        <tr><th>Status</th><td>{{ $patient->patient_status }}</td></tr>
    </table>

    <a href="{{ route('patients.index') }}" class="btn btn-secondary">Back</a>
</div>
@endsection
