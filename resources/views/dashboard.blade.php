@extends('layouts.app')

@section('content')

{{-- Welcome + Role (Dashboard only) --}}
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
    <h2 class="mb-2 mb-md-0">Dashboard</h2>

    <div class="d-flex align-items-center">
        <span class="me-2 fw-semibold">
            Welcome, {{ session('staff_role', 'Medical Staff') }}
        </span>

        <form action="{{ route('set_role') }}" method="POST" class="mb-0">
            @csrf
            <select name="role" class="form-select form-select-sm" onchange="this.form.submit()">
                @php
                    $roles = ['Medical Staff', 'Physician', 'Administrative Staff', 'System Administrator'];
                    $currentRole = session('staff_role', 'Medical Staff');
                @endphp

                @foreach($roles as $role)
                    <option value="{{ $role }}" {{ $currentRole === $role ? 'selected' : '' }}>
                        {{ $role }}
                    </option>
                @endforeach
            </select>
        </form>
    </div>

</div>

{{-- Stats --}}
<div class="row g-3">
    <div class="col-md-3">
        <div class="card text-bg-primary">
            <div class="card-body">
                <h5 class="card-title">Total Patients</h5>
                <p class="card-text fs-3">{{ \App\Models\Patient::count() }}</p>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-bg-success">
            <div class="card-body">
                <h5 class="card-title">Total Staff</h5>
                <p class="card-text fs-3">{{ \App\Models\Staff::count() }}</p>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-bg-warning">
            <div class="card-body">
                <h5 class="card-title">Total Consultations</h5>
                <p class="card-text fs-3">{{ \App\Models\Consultation::count() }}</p>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-bg-info">
            <div class="card-body">
                <h5 class="card-title">Total Visits</h5>
                <p class="card-text fs-3">{{ \App\Models\VisitRecord::count() }}</p>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-bg-secondary">
            <div class="card-body">
                <h5 class="card-title">Medical Histories</h5>
                <p class="card-text fs-3">{{ \App\Models\MedicalHistory::count() }}</p>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-bg-dark">
            <div class="card-body">
                <h5 class="card-title">Prescriptions</h5>
                <p class="card-text fs-3">{{ \App\Models\Prescription::count() }}</p>
            </div>
        </div>
    </div>
</div>

@endsection
