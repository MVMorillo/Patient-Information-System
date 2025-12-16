@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between mb-3">
    <h2>Treatment Plans</h2>
    <a href="{{ route('treatment_plans.create') }}" class="btn btn-success">Add Plan</a>
</div>

<table class="table table-bordered table-striped">
<thead>
<tr>
    <th>ID</th>
    <th>Patient</th>
    <th>Staff</th>
    <th>Diagnosis</th>
    <th>Notes</th>
    <th>Created</th>
    <th>Updated</th>
    <th>Actions</th>
</tr>
</thead>
<tbody>
@foreach($plans as $plan)
<tr>
    <td>{{ $plan->treatment_plan_id }}</td>
    <td>{{ $plan->patient->name }}</td>
    <td>{{ $plan->staff->name }}</td>
    <td>{{ $plan->diagnosis }}</td>
    <td>{{ $plan->notes }}</td>
    <td>{{ $plan->created_date }}</td>
    <td>{{ $plan->updated_date }}</td>
    <td>
        <a href="{{ route('treatment_plans.edit', $plan->treatment_plan_id) }}" class="btn btn-warning btn-sm">Edit</a>
        <form action="{{ route('treatment_plans.destroy', $plan->treatment_plan_id) }}" method="POST" style="display:inline;">
            @csrf @method('DELETE')
            <button class="btn btn-danger btn-sm">Delete</button>
        </form>
    </td>
</tr>
@endforeach
</tbody>
</table>
@endsection
