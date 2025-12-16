@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Staff Login</h3>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-3">
            <label>Select Staff</label>
            <select name="staff_id" class="form-control" required>
                <option value="">-- Select Staff --</option>
                @foreach($staffs as $staff)
                    <option value="{{ $staff->staff_id }}">
                        {{ $staff->name }} ({{ $staff->role }})
                    </option>
                @endforeach
            </select>
        </div>

        <button class="btn btn-primary" type="submit">Login</button>
    </form>
</div>
@endsection
