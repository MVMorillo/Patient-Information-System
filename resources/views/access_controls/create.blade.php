@extends('layouts.app')

@section('content')
<div class="container">
    <h3>{{ isset($accessControl) ? 'Edit' : 'Add' }} Access Control</h3>

    <form method="POST" action="{{ isset($accessControl) ? route('access_controls.update', $accessControl->access_control_id) : route('access_controls.store') }}">
        @csrf
        @if(isset($accessControl))
            @method('PUT')
        @endif

        <!-- Staff -->
        <div class="mb-3">
            <label class="form-label">Staff</label>
            <select name="staff_id" id="staffSelect" class="form-control" required>
                <option value="">-- Select Staff --</option>
                @foreach($staffs as $staff)
                    <option value="{{ $staff->staff_id }}" data-role="{{ $staff->role }}"
                        {{ isset($accessControl) && $accessControl->staff_id == $staff->staff_id ? 'selected' : '' }}>
                        {{ $staff->name }} ({{ $staff->role }})
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Role -->
        <div class="mb-3">
            <label class="form-label">Role</label>
            <select name="role" id="roleSelect" class="form-control" required>
                @foreach($rolePermissions as $role => $perms)
                    <option value="{{ $role }}" {{ isset($accessControl) && $accessControl->role == $role ? 'selected' : '' }}>
                        {{ $role }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Permissions -->
        <div class="mb-3">
            <label class="form-label">Permissions</label>
            <div id="permissionsContainer"></div>
        </div>

        <button type="submit" class="btn btn-primary">{{ isset($accessControl) ? 'Update' : 'Save' }}</button>
        <a href="{{ route('access_controls.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>

<script>
    const rolePermissions = @json($rolePermissions);
    const selectedPermissions = @json($accessControl->permissions ?? []);
    const roleSelect = document.getElementById('roleSelect');
    const permissionsContainer = document.getElementById('permissionsContainer');
    const staffSelect = document.getElementById('staffSelect');

    // Update role when staff is selected
    staffSelect.addEventListener('change', () => {
        const role = staffSelect.selectedOptions[0]?.dataset.role;
        if(role) {
            roleSelect.value = role;
            updatePermissions();
        }
    });

    // Update permissions when role changes
    roleSelect.addEventListener('change', updatePermissions);

    function updatePermissions() {
        const role = roleSelect.value;
        permissionsContainer.innerHTML = '';
        if(!role || !rolePermissions[role]) return;

        rolePermissions[role].forEach(p => {
            const checked = selectedPermissions.includes(p) ? 'checked' : '';
            permissionsContainer.innerHTML += `
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="permissions[]" value="${p}" ${checked}>
                    <label class="form-check-label">${p.replace(/_/g, ' ')}</label>
                </div>
            `;
        });
    }

    // Initialize permissions on page load
    updatePermissions();
</script>
@endsection
