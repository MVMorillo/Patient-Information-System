@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h2>Medical Histories</h2>
    <a href="{{ route('medical_histories.create') }}" class="btn btn-success">Add History</a>
</div>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Patient</th>
            <th>Condition</th>
            <th>Notes</th>
            <th>Updated By</th>
            <th>Date</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($histories as $history)
        <tr>
            <td>{{ $history->medical_history_id }}</td>
            <td>{{ $history->patient->name }}</td>
            <td>{{ $history->condition }}</td>
            <td>{{ $history->notes }}</td>
            <td>{{ $history->staff->name }}</td>
            <td>{{ $history->updated_date }}</td>
            <td>
                <a href="{{ route('medical_histories.edit', $history->medical_history_id) }}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ route('medical_histories.destroy', $history->medical_history_id) }}" method="POST" style="display:inline;">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
