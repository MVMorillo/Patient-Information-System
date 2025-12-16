@extends('layouts.app')

@section('content')
<div class="container">
    <h3 class="mb-3">Patients</h3>

    {{-- Failsafe: use System Admin if $access is null --}}
    @php
        $effectiveAccess = $access ?? (object)[
            'role' => 'System Administrator',
            'permissions' => ['create_patient','update_patient','view_sensitive_data']
        ];
    @endphp

    {{-- Add Patient Button --}}
    @if($effectiveAccess->role === 'System Administrator' || in_array('create_patient', $effectiveAccess->permissions))
        <a href="{{ route('patients.create') }}" class="btn btn-primary mb-3">Add Patient</a>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Name</th>
                <th>DOB</th>
                <th>Gender</th>
                <th>Address</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($patients as $patient)
                <tr>
                    <td>{{ $patient->name }}</td>
                    <td>{{ $patient->date_of_birth }}</td>
                    <td>{{ $patient->gender }}</td>
                    <td>{{ $patient->address }}</td>
                    <td>{{ ucfirst($patient->patient_status) }}</td>
                    <td>
                        {{-- View --}}
                        <a href="{{ route('patients.show', $patient->patient_id) }}" class="btn btn-info btn-sm">View</a>

                        {{-- Edit --}}
                        @if($effectiveAccess->role === 'System Administrator' || in_array('update_patient', $effectiveAccess->permissions))
                            <a href="{{ route('patients.edit', $patient->patient_id) }}" class="btn btn-warning btn-sm">Edit</a>
                        @endif

                        {{-- Archive / Delete --}}
                        @if($effectiveAccess->role === 'System Administrator' || $effectiveAccess->role === 'Administrative Staff')
                            <form action="{{ route('patients.destroy', $patient->patient_id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm" onclick="return confirm('Archive this patient?')">Archive</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
