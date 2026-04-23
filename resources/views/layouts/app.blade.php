<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Queue Management') - {{ config('app.name') }}</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- DataTables -->
    <link href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css" rel="stylesheet">

    <!-- Select2 -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet">

    <style>
        :root {
            --sidebar-width: 260px;
            --primary: #4361ee;
            --primary-hover: #3a56d4;
            --sidebar-bg: #1e1e2d;
            --sidebar-dark: #1a1a2e;
            --body-bg: #f0f2f5;
        }
        * { font-family: 'Inter', 'Segoe UI', system-ui, -apple-system, sans-serif; }
        body { background: var(--body-bg); margin: 0; }

        /* ── SIDEBAR ── */
        .sidebar {
            width: var(--sidebar-width); height: 100vh;
            background: linear-gradient(180deg, var(--sidebar-bg) 0%, var(--sidebar-dark) 100%);
            position: fixed; left: 0; top: 0; z-index: 1040;
            display: flex; flex-direction: column; transition: transform .3s ease;
        }
        .sidebar-brand {
            padding: 1.15rem 1.5rem; border-bottom: 1px solid rgba(255,255,255,.08); flex-shrink: 0;
        }
        .sidebar-brand h4 {
            color: #fff; margin: 0; font-weight: 700; font-size: 1.15rem;
            display: flex; align-items: center; gap: .5rem;
        }
        .sidebar-brand .brand-icon {
            width: 32px; height: 32px; background: var(--primary); border-radius: 8px;
            display: inline-flex; align-items: center; justify-content: center; font-size: 1rem;
        }
        .sidebar-nav {
            flex: 1; overflow-y: auto; overflow-x: hidden; padding: .5rem 0;
        }
        .sidebar-nav::-webkit-scrollbar { width: 4px; }
        .sidebar-nav::-webkit-scrollbar-track { background: transparent; }
        .sidebar-nav::-webkit-scrollbar-thumb { background: rgba(255,255,255,.15); border-radius: 4px; }
        .nav-section-label {
            color: rgba(255,255,255,.3); font-size: .65rem; text-transform: uppercase;
            letter-spacing: 1.2px; padding: .85rem 1.5rem .4rem; font-weight: 600;
        }
        .sidebar .nav-link {
            color: rgba(255,255,255,.6); padding: .55rem 1.25rem; font-size: .85rem; font-weight: 500;
            display: flex; align-items: center; gap: .75rem; border-radius: 8px; margin: 1px 12px;
            transition: all .15s ease; text-decoration: none;
        }
        .sidebar .nav-link:hover { color: #fff; background: rgba(255,255,255,.08); }
        .sidebar .nav-link.active { color: #fff; background: var(--primary); box-shadow: 0 2px 8px rgba(67,97,238,.35); }
        .sidebar .nav-link i { font-size: 1.1rem; width: 22px; text-align: center; flex-shrink: 0; }
        .sidebar-footer {
            flex-shrink: 0; padding: .75rem 1.25rem; border-top: 1px solid rgba(255,255,255,.08);
        }

        /* ── MAIN ── */
        .main-content { margin-left: var(--sidebar-width); min-height: 100vh; display: flex; flex-direction: column; }
        .top-navbar {
            background: #fff; padding: .65rem 1.5rem; border-bottom: 1px solid #e5e7eb;
            display: flex; align-items: center; justify-content: space-between;
            position: sticky; top: 0; z-index: 1030; box-shadow: 0 1px 2px rgba(0,0,0,.03);
        }
        .top-navbar h5 { font-size: 1.1rem; }
        .content-wrapper { padding: 1.5rem; flex: 1; }

        /* ── COMPONENTS ── */
        .card { border: none; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,.04), 0 1px 2px rgba(0,0,0,.02); background: #fff; }
        .card-header { background: transparent; border-bottom: 1px solid #f0f0f0; font-weight: 600; padding: .85rem 1.25rem; }
        .card-header h6 { margin: 0; font-size: .9rem; }
        .card-footer { background: #fff; border-top: 1px solid #f0f0f0; }
        .stat-card { border: none; border-radius: 12px; transition: transform .2s, box-shadow .2s; }
        .stat-card:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(0,0,0,.08); }
        .stat-card .stat-icon { width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.3rem; }
        .badge { font-weight: 500; font-size: .75rem; }
        .btn { border-radius: 8px; font-weight: 500; font-size: .875rem; }
        .btn-primary { background: var(--primary); border-color: var(--primary); }
        .btn-primary:hover { background: var(--primary-hover); border-color: var(--primary-hover); }
        .btn-sm { font-size: .8rem; }
        .table { margin-bottom: 0; }
        .table th { font-weight: 600; font-size: .75rem; text-transform: uppercase; letter-spacing: .5px; color: #6b7280; border-bottom-width: 1px; }
        .table td { vertical-align: middle; font-size: .875rem; color: #374151; }
        .form-label { font-weight: 500; font-size: .875rem; color: #374151; }
        .form-control, .form-select { font-size: .875rem; border-radius: 8px; border-color: #d1d5db; }
        .form-control:focus, .form-select:focus { box-shadow: 0 0 0 3px rgba(67,97,238,.12); border-color: var(--primary); }
        .empty-state { padding: 3rem 1rem; text-align: center; color: #9ca3af; }
        .empty-state i { font-size: 2.5rem; margin-bottom: .75rem; display: block; }
        .pagination { margin: 0; }
        .page-link { border-radius: 8px !important; margin: 0 2px; border: none; color: #6b7280; font-size: .85rem; }
        .page-item.active .page-link { background: var(--primary); border-color: var(--primary); }
        .main-footer { padding: .75rem 1.5rem; border-top: 1px solid #e5e7eb; background: #fff; }
        .main-footer small { color: #9ca3af; font-size: .8rem; }
        .alert { border-radius: 10px; font-size: .875rem; }
        .dataTables_wrapper .dataTables_paginate .paginate_button { border-radius: 8px !important; }
        .dataTables_wrapper .dt-buttons .btn { font-size: .8rem; border-radius: 6px; }
        .dataTables_wrapper .dataTables_info { font-size: .8rem; color: #6b7280; }
        .dataTables_wrapper .dataTables_length select, .dataTables_wrapper .dataTables_filter input { border-radius: 8px; font-size: .85rem; }

        @media (max-width: 991.98px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.show { transform: translateX(0); }
            .main-content { margin-left: 0; }
            .sidebar-overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,.4); z-index: 1039; }
            .sidebar.show ~ .sidebar-overlay { display: block; }
        }
    </style>
    @stack('styles')
</head>
<body>
    <!-- Sidebar -->
    <nav class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <h4><span class="brand-icon"><i class="bi bi-calendar2-check"></i></span> QueuePro</h4>
        </div>
        <div class="sidebar-nav">
            @if(in_array(auth()->user()->role, ['super_admin', 'admin']))
                <div class="nav-section-label">Main</div>
                <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class="bi bi-speedometer2"></i> Dashboard</a>
                <div class="nav-section-label">Management</div>
                <a href="{{ route('admin.appointments.index') }}" class="nav-link {{ request()->routeIs('admin.appointments.*') ? 'active' : '' }}"><i class="bi bi-calendar-event"></i> Appointments</a>
                <a href="{{ route('admin.queue.index') }}" class="nav-link {{ request()->routeIs('admin.queue.*') ? 'active' : '' }}"><i class="bi bi-people-fill"></i> Queue</a>
                <a href="{{ route('admin.customers.index') }}" class="nav-link {{ request()->routeIs('admin.customers.*') ? 'active' : '' }}"><i class="bi bi-person-lines-fill"></i> Customers</a>
                <div class="nav-section-label">Organization</div>
                <a href="{{ route('admin.branches.index') }}" class="nav-link {{ request()->routeIs('admin.branches.*') ? 'active' : '' }}"><i class="bi bi-building"></i> Branches</a>
                <a href="{{ route('admin.services.index') }}" class="nav-link {{ request()->routeIs('admin.services.*') ? 'active' : '' }}"><i class="bi bi-grid-3x3-gap-fill"></i> Services</a>
                <a href="{{ route('admin.staff.index') }}" class="nav-link {{ request()->routeIs('admin.staff.*') ? 'active' : '' }}"><i class="bi bi-person-badge-fill"></i> Staff</a>
                <div class="nav-section-label">Finance</div>
                <a href="{{ route('admin.payments.index') }}" class="nav-link {{ request()->routeIs('admin.payments.*') ? 'active' : '' }}"><i class="bi bi-credit-card-2-front"></i> Payments</a>
                <a href="{{ route('admin.reports.index') }}" class="nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}"><i class="bi bi-graph-up"></i> Reports</a>
                <div class="nav-section-label">System</div>
                <a href="{{ route('admin.settings.index') }}" class="nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}"><i class="bi bi-gear-fill"></i> Settings</a>
            @elseif(auth()->user()->role === 'staff')
                <div class="nav-section-label">Main</div>
                <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class="bi bi-speedometer2"></i> Dashboard</a>
                <a href="{{ route('admin.appointments.index') }}" class="nav-link {{ request()->routeIs('admin.appointments.*') ? 'active' : '' }}"><i class="bi bi-calendar-event"></i> My Appointments</a>
                <a href="{{ route('admin.queue.index') }}" class="nav-link {{ request()->routeIs('admin.queue.*') ? 'active' : '' }}"><i class="bi bi-people-fill"></i> Queue</a>
            @elseif(auth()->user()->role === 'receptionist')
                <div class="nav-section-label">Main</div>
                <a href="{{ route('admin.queue.index') }}" class="nav-link {{ request()->routeIs('admin.queue.*') ? 'active' : '' }}"><i class="bi bi-people-fill"></i> Queue</a>
                <a href="{{ route('admin.appointments.index') }}" class="nav-link {{ request()->routeIs('admin.appointments.*') ? 'active' : '' }}"><i class="bi bi-calendar-event"></i> Appointments</a>
                <a href="{{ route('admin.customers.index') }}" class="nav-link {{ request()->routeIs('admin.customers.*') ? 'active' : '' }}"><i class="bi bi-person-lines-fill"></i> Customers</a>
                <a href="{{ route('admin.payments.index') }}" class="nav-link {{ request()->routeIs('admin.payments.*') ? 'active' : '' }}"><i class="bi bi-credit-card-2-front"></i> Payments</a>
            @endif
        </div>
        <div class="sidebar-footer">
            <div class="d-flex align-items-center gap-2">
                <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width:34px;height:34px;background:var(--primary);color:#fff;font-size:.75rem;font-weight:700;">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                <div class="flex-grow-1" style="min-width:0;">
                    <div class="text-white small fw-medium text-truncate" style="font-size:.8rem;">{{ auth()->user()->name }}</div>
                    <div style="color:rgba(255,255,255,.35);font-size:.65rem;text-transform:uppercase;letter-spacing:.5px;">{{ str_replace('_', ' ', auth()->user()->role) }}</div>
                </div>
                <form method="POST" action="{{ route('logout') }}" class="flex-shrink-0">@csrf
                    <button type="submit" class="btn btn-link p-0 text-decoration-none" style="color:rgba(255,255,255,.3);" title="Logout"><i class="bi bi-box-arrow-right"></i></button>
                </form>
            </div>
        </div>
    </nav>

    <div class="sidebar-overlay" onclick="document.getElementById('sidebar').classList.remove('show')"></div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="top-navbar">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-link text-dark d-lg-none p-0" onclick="document.getElementById('sidebar').classList.toggle('show')"><i class="bi bi-list fs-4"></i></button>
                <h5 class="mb-0 fw-bold">@yield('page-title', 'Dashboard')</h5>
            </div>
            <div class="d-flex align-items-center gap-3">
                @if(auth()->user()->branch)
                    <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 px-2 py-1"><i class="bi bi-building me-1"></i>{{ auth()->user()->branch->name }}</span>
                @endif
                <div class="dropdown">
                    <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle text-dark" data-bs-toggle="dropdown">
                        <div class="rounded-circle d-flex align-items-center justify-content-center me-2" style="width:34px;height:34px;background:var(--primary);color:#fff;font-size:.8rem;font-weight:600;">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                        <span class="d-none d-md-inline fw-medium" style="font-size:.9rem;">{{ auth()->user()->name }}</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0" style="border-radius:10px;">
                        <li class="px-3 py-2"><div class="fw-medium" style="font-size:.85rem;">{{ auth()->user()->name }}</div><div class="text-muted" style="font-size:.75rem;">{{ ucfirst(str_replace('_', ' ', auth()->user()->role)) }}</div></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><form method="POST" action="{{ route('logout') }}">@csrf<button class="dropdown-item text-danger" style="font-size:.85rem;"><i class="bi bi-box-arrow-right me-2"></i>Logout</button></form></li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="content-wrapper">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert"><i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert"><i class="bi bi-exclamation-circle-fill me-2"></i>{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
            @endif
            @yield('content')
        </div>

        <div class="main-footer text-center"><small>&copy; {{ date('Y') }} QueuePro &middot; Appointment & Queue Management</small></div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap5.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.colVis.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script>
        $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });
        $(document).on('click', '.btn-delete', function(e) {
            e.preventDefault();
            if (!confirm('Are you sure you want to delete this item?')) return;
            $.ajax({ url: $(this).data('url'), type: 'DELETE', success: function() { location.reload(); }, error: function(xhr) { alert('Error: ' + (xhr.responseJSON?.message || 'Failed to delete')); } });
        });
        $('.select2').select2({ theme: 'bootstrap-5' });
    </script>
    @stack('scripts')
</body>
</html>