@extends('layouts.app')

@section('content')
<h2>Add Staff</h2>
<form action="{{ route('staff.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label>Name</label>
        <input type="text" name="name" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Role</label>
        <select name="role" class="form-select" required>
            <option value="">-- Select Role --</option>
            <option value="Medical Staff">Medical Staff</option>
            <option value="Physician">Physician</option>
            <option value="Administrative Staff">Administrative Staff</option>
            <option value="System Administrator">System Administrator</option>
        </select>
    </div>
    <div class="mb-3">
        <label>Contact Info</label>
        <input type="text" name="contact_info" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-primary">Save</button>
</form>
@endsection
