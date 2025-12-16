<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Patient Information System</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      margin: 0;
      display: flex;
      min-height: 100vh;
      font-family: Arial, sans-serif;
    }

    /* Sidebar */
    .sidebar {
      width: 220px;
      background-color: #343a40;
      color: #fff;
      position: fixed;
      height: 100vh;
      overflow-y: auto;
      padding: 20px;
      transition: left 0.3s;
    }

    .sidebar a {
      color: #fff;
      text-decoration: none;
      display: block;
      padding: 8px 12px;
      border-radius: 4px;
    }

    .sidebar a.active, .sidebar a:hover {
      background-color: #495057;
    }

    /* Content */
    .content {
      margin-left: 220px;
      flex-grow: 1;
      display: flex;
      flex-direction: column;
      width: calc(100% - 220px);
    }

    /* Topbar */
    .topbar {
      height: 60px;
      background-color: #f8f9fa;
      border-bottom: 1px solid #dee2e6;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0 20px;
      position: sticky;
      top: 0;
      z-index: 100;
    }

    .main-content {
      padding: 20px;
      overflow-y: auto;
      flex-grow: 1;
    }

    select.form-select-sm {
      min-width: 140px;
    }

    /* Responsive for mobile */
    @media (max-width: 992px) {
      .sidebar {
        left: -220px;
        z-index: 200;
      }
      .sidebar.show {
        left: 0;
      }
      .content {
        margin-left: 0;
        width: 100%;
      }
    }
  </style>
</head>
<body>

  <!-- Sidebar -->
  <div class="sidebar">
    <h4 class="text-center mb-4">PIS</h4>

    {{-- Role-based menus --}}
    @php
        $role = session('staff_role', 'Medical Staff');

        $menus = [
            'Medical Staff' => [
                ['route' => 'dashboard', 'icon' => 'bi-speedometer2', 'label' => 'Dashboard'],
                ['route' => 'patients.index', 'icon' => 'bi-people', 'label' => 'Patients'],
                ['route' => 'medical_histories.index', 'icon' => 'bi-file-medical', 'label' => 'Medical Histories'],
                ['route' => 'visit_records.index', 'icon' => 'bi-journal-text', 'label' => 'Visit Records'],
                ['route' => 'patient_summaries.index', 'icon' => 'bi-file-text', 'label' => 'Patient Summaries'],
            ],
            'Physician' => [
                ['route' => 'dashboard', 'icon' => 'bi-speedometer2', 'label' => 'Dashboard'],
                ['route' => 'medical_histories.index', 'icon' => 'bi-file-medical', 'label' => 'Medical Histories'],
                ['route' => 'visit_records.index', 'icon' => 'bi-journal-text', 'label' => 'Visit Records'],
                ['route' => 'treatment_plans.index', 'icon' => 'bi-heart-pulse', 'label' => 'Treatment Plans'],
                ['route' => 'prescriptions.index', 'icon' => 'bi-capsule', 'label' => 'Prescriptions'],
            ],
            'Administrative Staff' => [
                ['route' => 'dashboard', 'icon' => 'bi-speedometer2', 'label' => 'Dashboard'],
                ['route' => 'patients.index', 'icon' => 'bi-people', 'label' => 'Patients'],
                ['route' => 'visit_records.index', 'icon' => 'bi-journal-text', 'label' => 'Visit Records'],
                ['route' => 'patient_summaries.index', 'icon' => 'bi-file-text', 'label' => 'Patient Summaries'],
            ],
            'System Administrator' => [
                ['route' => 'dashboard', 'icon' => 'bi-speedometer2', 'label' => 'Dashboard'],
                ['route' => 'patients.index', 'icon' => 'bi-people', 'label' => 'Patients'],
                ['route' => 'staff.index', 'icon' => 'bi-person-badge', 'label' => 'Staff'],
                ['route' => 'medical_histories.index', 'icon' => 'bi-file-medical', 'label' => 'Medical Histories'],
                ['route' => 'visit_records.index', 'icon' => 'bi-journal-text', 'label' => 'Visit Records'],
                ['route' => 'treatment_plans.index', 'icon' => 'bi-heart-pulse', 'label' => 'Treatment Plans'],
                ['route' => 'prescriptions.index', 'icon' => 'bi-capsule', 'label' => 'Prescriptions'],
                ['route' => 'patient_logs.index', 'icon' => 'bi-file-earmark-text', 'label' => 'Patient Logs'],
                ['route' => 'consultations.index', 'icon' => 'bi-person-lines-fill', 'label' => 'Consultations'],
                ['route' => 'access_controls.index', 'icon' => 'bi-shield-lock', 'label' => 'Access Controls'],
                ['route' => 'patient_summaries.index', 'icon' => 'bi-file-text', 'label' => 'Patient Summaries'],
            ],
        ];
    @endphp

    <ul class="nav nav-pills flex-column">
        @foreach($menus[$role] as $menu)
            <li class="nav-item mb-1">
                <a href="{{ route($menu['route']) }}" 
                   class="nav-link {{ request()->routeIs($menu['route'] . '*') ? 'active' : '' }}">
                    <i class="bi {{ $menu['icon'] }}"></i> {{ $menu['label'] }}
                </a>
            </li>
        @endforeach
    </ul>
  </div>

  <!-- Main Content -->
  <div class="content">
    <div class="topbar">
      <div class="d-flex align-items-center">
          <button class="btn btn-outline-secondary me-2 d-lg-none" id="sidebarToggle">
              <i class="bi bi-list"></i>
          </button>
          <h5 class="mb-0">Patient Information System</h5>
      </div>

    </div>

    <div class="main-content">
      @yield('content')
    </div>
  </div>

  <!-- JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    document.addEventListener('DOMContentLoaded', function() {
        const sidebar = document.querySelector('.sidebar');
        const toggleBtn = document.getElementById('sidebarToggle');

        toggleBtn?.addEventListener('click', function() {
            sidebar.classList.toggle('show');
        });
    });
  </script>
</body>
</html>
