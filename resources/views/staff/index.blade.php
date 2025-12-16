@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h2>Staff</h2>
    <a href="{{ route('staff.create') }}" class="btn btn-success">Add Staff</a>
</div>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Role</th>
            <th>Contact Info</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($staffs as $member)
        <tr>
            <td>{{ $member->staff_id }}</td>
            <td>{{ $member->name }}</td>
            <td>{{ $member->role }}</td>
            <td>{{ $member->contact_info }}</td>
            <td>
                <a href="{{ route('staff.edit', $member->staff_id) }}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ route('staff.destroy', $member->staff_id) }}" method="POST" style="display:inline;">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
