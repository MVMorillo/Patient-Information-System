@extends('layouts.app')

@section('content')
<div class="container">
    <h3 class="mb-3">Access Controls</h3>

    <a href="{{ route('access_controls.create') }}" class="btn btn-primary mb-3">Add Access Control</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Staff</th>
                <th>Role</th>
                <th>Permissions</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($controls as $control)
            <tr>
                <td>{{ $control->access_control_id }}</td>
                <td>{{ $control->staff->name ?? 'N/A' }}</td>
                <td>{{ $control->role }}</td>
                <td>{{ implode(', ', $control->permissions ?? []) }}</td>
                <td>
                    <a href="{{ route('access_controls.edit', $control->access_control_id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('access_controls.destroy', $control->access_control_id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Delete this?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
