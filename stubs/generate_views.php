<?php
/**
 * Views Generator for Appointment & Queue Management System
 * Run: php stubs/generate_views.php
 */

$basePath = dirname(__DIR__);

function createFile($path, $content) {
    $dir = dirname($path);
    if (!is_dir($dir)) mkdir($dir, 0755, true);
    file_put_contents($path, $content);
    echo "  Created: " . str_replace(dirname(__DIR__) . '/', '', $path) . "\n";
}

echo "\n=== Generating Views ===\n\n";

// ═══════════════════════════════════════
// LAYOUTS
// ═══════════════════════════════════════

createFile($basePath . '/resources/views/layouts/app.blade.php', <<<'BLADE'
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Queue Management') - {{ config('app.name') }}</title>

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
            --primary-color: #4361ee;
            --secondary-color: #3f37c9;
        }
        body { background: #f4f6fa; font-family: 'Segoe UI', system-ui, -apple-system, sans-serif; }
        .sidebar {
            width: var(--sidebar-width); min-height: 100vh; background: linear-gradient(180deg, #1e1e2d 0%, #1a1a2e 100%);
            position: fixed; left: 0; top: 0; z-index: 1040; transition: transform .3s;
        }
        .sidebar .brand { padding: 1.25rem; border-bottom: 1px solid rgba(255,255,255,.1); }
        .sidebar .brand h4 { color: #fff; margin: 0; font-weight: 700; font-size: 1.1rem; }
        .sidebar .nav-link {
            color: rgba(255,255,255,.65); padding: .65rem 1.25rem; font-size: .875rem;
            display: flex; align-items: center; gap: .65rem; border-radius: 8px; margin: 2px 10px;
            transition: all .2s;
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            color: #fff; background: rgba(255,255,255,.1);
        }
        .sidebar .nav-link.active { background: var(--primary-color); }
        .sidebar .nav-link i { font-size: 1.1rem; width: 24px; text-align: center; }
        .sidebar .nav-section { color: rgba(255,255,255,.35); font-size: .7rem; text-transform: uppercase;
            letter-spacing: 1px; padding: .75rem 1.25rem .35rem; font-weight: 600; }
        .main-content { margin-left: var(--sidebar-width); min-height: 100vh; }
        .top-navbar {
            background: #fff; padding: .75rem 1.5rem; border-bottom: 1px solid #e9ecef;
            display: flex; align-items: center; justify-content: space-between;
            position: sticky; top: 0; z-index: 1030;
        }
        .content-wrapper { padding: 1.5rem; }
        .stat-card { border: none; border-radius: 12px; transition: transform .2s; }
        .stat-card:hover { transform: translateY(-2px); }
        .stat-card .stat-icon { width: 48px; height: 48px; border-radius: 12px; display: flex;
            align-items: center; justify-content: center; font-size: 1.4rem; }
        .card { border: none; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,.04); }
        .card-header { background: transparent; border-bottom: 1px solid #f0f0f0; font-weight: 600; }
        .badge { font-weight: 500; }
        .btn { border-radius: 8px; }
        .table th { font-weight: 600; font-size: .8rem; text-transform: uppercase; letter-spacing: .5px; color: #6c757d; }
        @media (max-width: 991.98px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.show { transform: translateX(0); }
            .main-content { margin-left: 0; }
        }
    </style>
    @stack('styles')
</head>
<body>
    <!-- Sidebar -->
    <nav class="sidebar" id="sidebar">
        <div class="brand">
            <h4><i class="bi bi-calendar2-check me-2"></i>QueuePro</h4>
        </div>
        <div class="py-2">
            @if(in_array(auth()->user()->role, ['super_admin', 'admin']))
                <div class="nav-section">Main</div>
                <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>

                <div class="nav-section">Management</div>
                <a href="{{ route('admin.appointments.index') }}" class="nav-link {{ request()->routeIs('admin.appointments.*') ? 'active' : '' }}">
                    <i class="bi bi-calendar-event"></i> Appointments
                </a>
                <a href="{{ route('admin.queue.index') }}" class="nav-link {{ request()->routeIs('admin.queue.*') ? 'active' : '' }}">
                    <i class="bi bi-people"></i> Queue
                </a>
                <a href="{{ route('admin.customers.index') }}" class="nav-link {{ request()->routeIs('admin.customers.*') ? 'active' : '' }}">
                    <i class="bi bi-person-lines-fill"></i> Customers
                </a>

                <div class="nav-section">Organization</div>
                <a href="{{ route('admin.branches.index') }}" class="nav-link {{ request()->routeIs('admin.branches.*') ? 'active' : '' }}">
                    <i class="bi bi-building"></i> Branches
                </a>
                <a href="{{ route('admin.services.index') }}" class="nav-link {{ request()->routeIs('admin.services.*') ? 'active' : '' }}">
                    <i class="bi bi-grid"></i> Services
                </a>
                <a href="{{ route('admin.staff.index') }}" class="nav-link {{ request()->routeIs('admin.staff.*') ? 'active' : '' }}">
                    <i class="bi bi-person-badge"></i> Staff
                </a>

                <div class="nav-section">Finance</div>
                <a href="{{ route('admin.payments.index') }}" class="nav-link {{ request()->routeIs('admin.payments.*') ? 'active' : '' }}">
                    <i class="bi bi-credit-card"></i> Payments
                </a>
                <a href="{{ route('admin.reports.index') }}" class="nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                    <i class="bi bi-bar-chart"></i> Reports
                </a>

                <div class="nav-section">System</div>
                <a href="{{ route('admin.settings.index') }}" class="nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                    <i class="bi bi-gear"></i> Settings
                </a>
            @elseif(auth()->user()->role === 'staff')
                <div class="nav-section">Main</div>
                <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
                <a href="{{ route('admin.appointments.index') }}" class="nav-link {{ request()->routeIs('admin.appointments.*') ? 'active' : '' }}">
                    <i class="bi bi-calendar-event"></i> My Appointments
                </a>
                <a href="{{ route('admin.queue.index') }}" class="nav-link {{ request()->routeIs('admin.queue.*') ? 'active' : '' }}">
                    <i class="bi bi-people"></i> Queue
                </a>
            @elseif(auth()->user()->role === 'receptionist')
                <div class="nav-section">Main</div>
                <a href="{{ route('admin.queue.index') }}" class="nav-link {{ request()->routeIs('admin.queue.*') ? 'active' : '' }}">
                    <i class="bi bi-people"></i> Queue
                </a>
                <a href="{{ route('admin.appointments.index') }}" class="nav-link {{ request()->routeIs('admin.appointments.*') ? 'active' : '' }}">
                    <i class="bi bi-calendar-event"></i> Appointments
                </a>
                <a href="{{ route('admin.customers.index') }}" class="nav-link {{ request()->routeIs('admin.customers.*') ? 'active' : '' }}">
                    <i class="bi bi-person-lines-fill"></i> Customers
                </a>
                <a href="{{ route('admin.payments.index') }}" class="nav-link {{ request()->routeIs('admin.payments.*') ? 'active' : '' }}">
                    <i class="bi bi-credit-card"></i> Payments
                </a>
            @endif
        </div>
    </nav>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Navbar -->
        <div class="top-navbar">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-link text-dark d-lg-none p-0" onclick="document.getElementById('sidebar').classList.toggle('show')">
                    <i class="bi bi-list fs-4"></i>
                </button>
                <h5 class="mb-0">@yield('page-title', 'Dashboard')</h5>
            </div>
            <div class="d-flex align-items-center gap-3">
                @if(auth()->user()->branch)
                    <span class="badge bg-info"><i class="bi bi-building me-1"></i>{{ auth()->user()->branch->name }}</span>
                @endif
                <div class="dropdown">
                    <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle text-dark" data-bs-toggle="dropdown">
                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width:35px;height:35px;">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                        <span class="d-none d-md-inline">{{ auth()->user()->name }}</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><span class="dropdown-item-text text-muted small">{{ ucfirst(str_replace('_', ' ', auth()->user()->role)) }}</span></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Logout</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Content -->
        <div class="content-wrapper">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- DataTables JS -->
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

    <!-- Select2 -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

    <script>
        $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });
        $(document).on('click', '.btn-delete', function(e) {
            e.preventDefault();
            if (!confirm('Are you sure you want to delete this item?')) return;
            $.ajax({
                url: $(this).data('url'), type: 'DELETE',
                success: function() { location.reload(); },
                error: function(xhr) { alert('Error: ' + (xhr.responseJSON?.message || 'Failed to delete')); }
            });
        });
        $('.select2').select2({ theme: 'bootstrap-5' });
    </script>
    @stack('scripts')
</body>
</html>
BLADE);

// ─── Auth Layout ───
createFile($basePath . '/resources/views/layouts/auth.blade.php', <<<'BLADE'
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Login') - {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #4361ee 0%, #3a0ca3 100%); min-height: 100vh; display: flex; align-items: center; }
        .auth-card { border: none; border-radius: 16px; box-shadow: 0 20px 60px rgba(0,0,0,.15); }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="text-center mb-4">
                    <h2 class="text-white fw-bold"><i class="bi bi-calendar2-check me-2"></i>QueuePro</h2>
                    <p class="text-white-50">Appointment & Queue Management</p>
                </div>
                <div class="card auth-card">
                    <div class="card-body p-4">
                        @yield('content')
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
BLADE);

// ─── Customer Layout ───
createFile($basePath . '/resources/views/layouts/customer.blade.php', <<<'BLADE'
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'My Account') - {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet">
    <style>
        body { background: #f4f6fa; }
        .navbar-brand { font-weight: 700; }
        .card { border: none; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,.04); }
    </style>
    @stack('styles')
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="{{ route('customer.dashboard') }}">
                <i class="bi bi-calendar2-check me-2"></i>QueuePro
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('customer.dashboard') ? 'active' : '' }}" href="{{ route('customer.dashboard') }}">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('customer.appointments.*') ? 'active' : '' }}" href="{{ route('customer.appointments.index') }}">Appointments</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('customer.appointments.create') }}">
                            <i class="bi bi-plus-circle me-1"></i>Book Now
                        </a>
                    </li>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle me-1"></i>{{ auth()->user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ route('customer.profile.edit') }}"><i class="bi bi-person me-2"></i>Profile</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">@csrf
                                    <button class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Logout</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container py-4">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show"><i class="bi bi-check-circle me-2"></i>{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show"><i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        @endif
        @yield('content')
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>$.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });</script>
    @stack('scripts')
</body>
</html>
BLADE);

// ═══════════════════════════════════════
// AUTH VIEWS
// ═══════════════════════════════════════

createFile($basePath . '/resources/views/auth/login.blade.php', <<<'BLADE'
@extends('layouts.auth')
@section('title', 'Login')
@section('content')
    <h4 class="text-center mb-4">Welcome Back</h4>
    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label">Email</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required autofocus>
            </div>
            @error('email')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="form-label">Password</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
            </div>
        </div>
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div class="form-check">
                <input type="checkbox" name="remember" class="form-check-input" id="remember">
                <label class="form-check-label" for="remember">Remember me</label>
            </div>
        </div>
        <button type="submit" class="btn btn-primary w-100 py-2">
            <i class="bi bi-box-arrow-in-right me-2"></i>Sign In
        </button>
        <p class="text-center mt-3 mb-0">
            Don't have an account? <a href="{{ route('register') }}">Register</a>
        </p>
    </form>
@endsection
BLADE);

createFile($basePath . '/resources/views/auth/register.blade.php', <<<'BLADE'
@extends('layouts.auth')
@section('title', 'Register')
@section('content')
    <h4 class="text-center mb-4">Create Account</h4>
    <form method="POST" action="{{ route('register') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label">Full Name</label>
            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required>
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="form-label">Phone</label>
            <input type="text" name="phone" class="form-control" value="{{ old('phone') }}">
        </div>
        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="form-label">Confirm Password</label>
            <input type="password" name="password_confirmation" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary w-100 py-2">
            <i class="bi bi-person-plus me-2"></i>Register
        </button>
        <p class="text-center mt-3 mb-0">
            Already have an account? <a href="{{ route('login') }}">Login</a>
        </p>
    </form>
@endsection
BLADE);

// ═══════════════════════════════════════
// ADMIN DASHBOARD
// ═══════════════════════════════════════

createFile($basePath . '/resources/views/admin/dashboard.blade.php', <<<'BLADE'
@extends('layouts.app')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<!-- Stats Cards -->
<div class="row g-3 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="card stat-card">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-primary bg-opacity-10 text-primary me-3"><i class="bi bi-calendar-event"></i></div>
                <div>
                    <div class="text-muted small">Today's Appointments</div>
                    <div class="fs-4 fw-bold">{{ $stats['today_appointments'] }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card stat-card">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-warning bg-opacity-10 text-warning me-3"><i class="bi bi-clock"></i></div>
                <div>
                    <div class="text-muted small">Pending</div>
                    <div class="fs-4 fw-bold">{{ $stats['pending_appointments'] }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card stat-card">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-success bg-opacity-10 text-success me-3"><i class="bi bi-currency-dollar"></i></div>
                <div>
                    <div class="text-muted small">Monthly Revenue</div>
                    <div class="fs-4 fw-bold">${{ number_format($stats['monthly_revenue'], 2) }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card stat-card">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-info bg-opacity-10 text-info me-3"><i class="bi bi-people"></i></div>
                <div>
                    <div class="text-muted small">Total Customers</div>
                    <div class="fs-4 fw-bold">{{ $stats['total_customers'] }}</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Queue Stats Row -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-start border-warning border-3">
            <div class="card-body text-center py-3">
                <div class="text-muted small">Queue Waiting</div>
                <div class="fs-3 fw-bold text-warning">{{ $stats['queue_waiting'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-start border-primary border-3">
            <div class="card-body text-center py-3">
                <div class="text-muted small">Now Serving</div>
                <div class="fs-3 fw-bold text-primary">{{ $stats['queue_serving'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-start border-success border-3">
            <div class="card-body text-center py-3">
                <div class="text-muted small">Today's Revenue</div>
                <div class="fs-3 fw-bold text-success">${{ number_format($stats['today_revenue'], 2) }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-start border-info border-3">
            <div class="card-body text-center py-3">
                <div class="text-muted small">New Customers (Month)</div>
                <div class="fs-3 fw-bold text-info">{{ $stats['new_customers_this_month'] }}</div>
            </div>
        </div>
    </div>
</div>

<!-- Charts -->
<div class="row g-3 mb-4">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0">Revenue Overview</h6>
            </div>
            <div class="card-body">
                <canvas id="revenueChart" height="280"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header"><h6 class="mb-0">Appointments by Status</h6></div>
            <div class="card-body">
                <canvas id="statusChart" height="280"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Top Services -->
<div class="row g-3">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header"><h6 class="mb-0">Top Services</h6></div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead><tr><th>Service</th><th class="text-center">Bookings</th><th class="text-end">Revenue</th></tr></thead>
                    <tbody>
                        @foreach($topServices as $service)
                        <tr>
                            <td>{{ $service->name }}</td>
                            <td class="text-center"><span class="badge bg-primary">{{ $service->bookings }}</span></td>
                            <td class="text-end fw-bold">${{ number_format($service->revenue, 2) }}</td>
                        </tr>
                        @endforeach
                        @if(empty($topServices))
                            <tr><td colspan="3" class="text-center text-muted py-3">No data available</td></tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header"><h6 class="mb-0">Branches</h6></div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead><tr><th>Branch</th><th>City</th><th>Status</th></tr></thead>
                    <tbody>
                        @foreach($branches as $branch)
                        <tr>
                            <td>{{ $branch->name }}</td>
                            <td>{{ $branch->city ?? 'N/A' }}</td>
                            <td><span class="badge bg-{{ $branch->is_active ? 'success' : 'danger' }}">{{ $branch->is_active ? 'Active' : 'Inactive' }}</span></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Revenue Chart
    const revenueData = @json($revenueChart);
    new Chart(document.getElementById('revenueChart'), {
        type: 'bar',
        data: {
            labels: revenueData.map(d => d.month),
            datasets: [{
                label: 'Revenue ($)',
                data: revenueData.map(d => d.revenue),
                backgroundColor: 'rgba(67, 97, 238, 0.7)',
                borderColor: '#4361ee',
                borderWidth: 1,
                borderRadius: 6,
            }]
        },
        options: { responsive: true, plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, ticks: { callback: v => '$' + v.toLocaleString() } } } }
    });

    // Status Chart
    const statusData = @json($appointmentsByStatus);
    const statusColors = { pending: '#ffc107', confirmed: '#0dcaf0', in_progress: '#4361ee', completed: '#198754', cancelled: '#dc3545', no_show: '#6c757d' };
    new Chart(document.getElementById('statusChart'), {
        type: 'doughnut',
        data: {
            labels: Object.keys(statusData).map(s => s.charAt(0).toUpperCase() + s.slice(1).replace('_', ' ')),
            datasets: [{
                data: Object.values(statusData),
                backgroundColor: Object.keys(statusData).map(s => statusColors[s] || '#adb5bd'),
            }]
        },
        options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
    });
</script>
@endpush
BLADE);

// ═══════════════════════════════════════
// ADMIN BRANCHES CRUD
// ═══════════════════════════════════════

createFile($basePath . '/resources/views/admin/branches/index.blade.php', <<<'BLADE'
@extends('layouts.app')
@section('title', 'Branches')
@section('page-title', 'Branches')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="mb-0">All Branches</h6>
        <a href="{{ route('admin.branches.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i>Add Branch</a>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead><tr><th>Name</th><th>City</th><th>Phone</th><th>Staff</th><th>Appointments</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
                @foreach($branches as $branch)
                <tr>
                    <td><strong>{{ $branch->name }}</strong></td>
                    <td>{{ $branch->city ?? 'N/A' }}</td>
                    <td>{{ $branch->phone ?? 'N/A' }}</td>
                    <td><span class="badge bg-info">{{ $branch->staff_count }}</span></td>
                    <td>{{ $branch->appointments_count }}</td>
                    <td><span class="badge bg-{{ $branch->is_active ? 'success' : 'danger' }}">{{ $branch->is_active ? 'Active' : 'Inactive' }}</span></td>
                    <td>
                        <div class="btn-group btn-group-sm">
                            <a href="{{ route('admin.branches.show', $branch) }}" class="btn btn-info"><i class="bi bi-eye"></i></a>
                            <a href="{{ route('admin.branches.edit', $branch) }}" class="btn btn-primary"><i class="bi bi-pencil"></i></a>
                            <form method="POST" action="{{ route('admin.branches.destroy', $branch) }}" class="d-inline" onsubmit="return confirm('Delete this branch?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @if($branches->hasPages())
        <div class="card-footer">{{ $branches->links() }}</div>
    @endif
</div>
@endsection
BLADE);

createFile($basePath . '/resources/views/admin/branches/create.blade.php', <<<'BLADE'
@extends('layouts.app')
@section('title', 'Create Branch')
@section('page-title', 'Create Branch')

@section('content')
<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.branches.store') }}">
            @csrf
            @include('admin.branches._form')
            <div class="mt-4">
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Create Branch</button>
                <a href="{{ route('admin.branches.index') }}" class="btn btn-secondary ms-2">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
BLADE);

createFile($basePath . '/resources/views/admin/branches/edit.blade.php', <<<'BLADE'
@extends('layouts.app')
@section('title', 'Edit Branch')
@section('page-title', 'Edit Branch')

@section('content')
<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.branches.update', $branch) }}">
            @csrf @method('PUT')
            @include('admin.branches._form')
            <div class="mt-4">
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Update Branch</button>
                <a href="{{ route('admin.branches.index') }}" class="btn btn-secondary ms-2">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
BLADE);

createFile($basePath . '/resources/views/admin/branches/_form.blade.php', <<<'BLADE'
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Branch Name *</label>
        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $branch->name ?? '') }}" required>
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" value="{{ old('email', $branch->email ?? '') }}">
    </div>
    <div class="col-md-12">
        <label class="form-label">Address</label>
        <textarea name="address" class="form-control" rows="2">{{ old('address', $branch->address ?? '') }}</textarea>
    </div>
    <div class="col-md-4">
        <label class="form-label">City</label>
        <input type="text" name="city" class="form-control" value="{{ old('city', $branch->city ?? '') }}">
    </div>
    <div class="col-md-4">
        <label class="form-label">State</label>
        <input type="text" name="state" class="form-control" value="{{ old('state', $branch->state ?? '') }}">
    </div>
    <div class="col-md-4">
        <label class="form-label">Zip Code</label>
        <input type="text" name="zip_code" class="form-control" value="{{ old('zip_code', $branch->zip_code ?? '') }}">
    </div>
    <div class="col-md-4">
        <label class="form-label">Phone</label>
        <input type="text" name="phone" class="form-control" value="{{ old('phone', $branch->phone ?? '') }}">
    </div>
    <div class="col-md-4">
        <label class="form-label">Opening Time *</label>
        <input type="time" name="opening_time" class="form-control" value="{{ old('opening_time', isset($branch) ? \Carbon\Carbon::parse($branch->opening_time)->format('H:i') : '09:00') }}" required>
    </div>
    <div class="col-md-4">
        <label class="form-label">Closing Time *</label>
        <input type="time" name="closing_time" class="form-control" value="{{ old('closing_time', isset($branch) ? \Carbon\Carbon::parse($branch->closing_time)->format('H:i') : '18:00') }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Timezone *</label>
        <select name="timezone" class="form-select" required>
            @foreach(timezone_identifiers_list() as $tz)
                <option value="{{ $tz }}" {{ old('timezone', $branch->timezone ?? 'UTC') === $tz ? 'selected' : '' }}>{{ $tz }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label">Status</label>
        <div class="form-check form-switch mt-2">
            <input type="hidden" name="is_active" value="0">
            <input type="checkbox" name="is_active" class="form-check-input" value="1" {{ old('is_active', $branch->is_active ?? true) ? 'checked' : '' }}>
            <label class="form-check-label">Active</label>
        </div>
    </div>
</div>
BLADE);

createFile($basePath . '/resources/views/admin/branches/show.blade.php', <<<'BLADE'
@extends('layouts.app')
@section('title', $branch->name)
@section('page-title', $branch->name)

@section('content')
<div class="row g-3">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-body text-center">
                <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width:80px;height:80px;font-size:2rem;">
                    <i class="bi bi-building"></i>
                </div>
                <h5>{{ $branch->name }}</h5>
                <span class="badge bg-{{ $branch->is_active ? 'success' : 'danger' }}">{{ $branch->is_active ? 'Active' : 'Inactive' }}</span>
                <hr>
                <div class="text-start">
                    <p class="mb-1"><i class="bi bi-geo-alt me-2 text-muted"></i>{{ $branch->address ?? 'N/A' }}</p>
                    <p class="mb-1"><i class="bi bi-telephone me-2 text-muted"></i>{{ $branch->phone ?? 'N/A' }}</p>
                    <p class="mb-1"><i class="bi bi-envelope me-2 text-muted"></i>{{ $branch->email ?? 'N/A' }}</p>
                    <p class="mb-1"><i class="bi bi-clock me-2 text-muted"></i>{{ \Carbon\Carbon::parse($branch->opening_time)->format('h:i A') }} - {{ \Carbon\Carbon::parse($branch->closing_time)->format('h:i A') }}</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="row g-3 mb-3">
            <div class="col-md-4"><div class="card"><div class="card-body text-center"><div class="fs-3 fw-bold text-primary">{{ $branch->appointments_count }}</div><div class="text-muted small">Appointments</div></div></div></div>
            <div class="col-md-4"><div class="card"><div class="card-body text-center"><div class="fs-3 fw-bold text-success">{{ $branch->customers_count }}</div><div class="text-muted small">Customers</div></div></div></div>
            <div class="col-md-4"><div class="card"><div class="card-body text-center"><div class="fs-3 fw-bold text-info">{{ $branch->payments_count }}</div><div class="text-muted small">Payments</div></div></div></div>
        </div>
        <div class="card">
            <div class="card-header"><h6 class="mb-0">Staff Members</h6></div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead><tr><th>Name</th><th>Role</th><th>Email</th></tr></thead>
                    <tbody>
                        @forelse($branch->staff as $member)
                        <tr><td>{{ $member->name }}</td><td><span class="badge bg-primary">{{ ucfirst($member->role) }}</span></td><td>{{ $member->email }}</td></tr>
                        @empty
                        <tr><td colspan="3" class="text-center text-muted py-3">No staff assigned</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
BLADE);

// ═══════════════════════════════════════
// ADMIN SERVICES CRUD
// ═══════════════════════════════════════

createFile($basePath . '/resources/views/admin/services/index.blade.php', <<<'BLADE'
@extends('layouts.app')
@section('title', 'Services')
@section('page-title', 'Services')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="mb-0">All Services</h6>
        <a href="{{ route('admin.services.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i>Add Service</a>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead><tr><th>Name</th><th>Category</th><th>Duration</th><th>Price</th><th>Bookings</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
                @foreach($services as $service)
                <tr>
                    <td><strong>{{ $service->name }}</strong></td>
                    <td>{{ $service->category ?? 'N/A' }}</td>
                    <td>{{ $service->formatted_duration }}</td>
                    <td class="fw-bold">{{ $service->formatted_price }}</td>
                    <td>{{ $service->appointments_count }}</td>
                    <td><span class="badge bg-{{ $service->is_active ? 'success' : 'danger' }}">{{ $service->is_active ? 'Active' : 'Inactive' }}</span></td>
                    <td>
                        <div class="btn-group btn-group-sm">
                            <a href="{{ route('admin.services.edit', $service) }}" class="btn btn-primary"><i class="bi bi-pencil"></i></a>
                            <form method="POST" action="{{ route('admin.services.destroy', $service) }}" class="d-inline" onsubmit="return confirm('Delete this service?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @if($services->hasPages())<div class="card-footer">{{ $services->links() }}</div>@endif
</div>
@endsection
BLADE);

createFile($basePath . '/resources/views/admin/services/create.blade.php', <<<'BLADE'
@extends('layouts.app')
@section('title', 'Create Service')
@section('page-title', 'Create Service')

@section('content')
<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.services.store') }}">
            @csrf
            @include('admin.services._form')
            <div class="mt-4">
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Create Service</button>
                <a href="{{ route('admin.services.index') }}" class="btn btn-secondary ms-2">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
BLADE);

createFile($basePath . '/resources/views/admin/services/edit.blade.php', <<<'BLADE'
@extends('layouts.app')
@section('title', 'Edit Service')
@section('page-title', 'Edit Service')

@section('content')
<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.services.update', $service) }}">
            @csrf @method('PUT')
            @include('admin.services._form')
            <div class="mt-4">
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Update Service</button>
                <a href="{{ route('admin.services.index') }}" class="btn btn-secondary ms-2">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
BLADE);

createFile($basePath . '/resources/views/admin/services/_form.blade.php', <<<'BLADE'
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Service Name *</label>
        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $service->name ?? '') }}" required>
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Category</label>
        <input type="text" name="category" class="form-control" value="{{ old('category', $service->category ?? '') }}" placeholder="e.g., Hair, Spa, Dental">
    </div>
    <div class="col-md-12">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control" rows="2">{{ old('description', $service->description ?? '') }}</textarea>
    </div>
    <div class="col-md-4">
        <label class="form-label">Duration (minutes) *</label>
        <input type="number" name="duration" class="form-control @error('duration') is-invalid @enderror" value="{{ old('duration', $service->duration ?? 30) }}" min="5" max="480" required>
        @error('duration')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label">Price ($) *</label>
        <input type="number" name="price" class="form-control @error('price') is-invalid @enderror" value="{{ old('price', $service->price ?? 0) }}" min="0" step="0.01" required>
        @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label">Status</label>
        <div class="form-check form-switch mt-2">
            <input type="hidden" name="is_active" value="0">
            <input type="checkbox" name="is_active" class="form-check-input" value="1" {{ old('is_active', $service->is_active ?? true) ? 'checked' : '' }}>
            <label class="form-check-label">Active</label>
        </div>
    </div>
    <div class="col-md-12">
        <label class="form-label">Available at Branches</label>
        <select name="branches[]" class="form-select select2" multiple>
            @foreach($branches as $branch)
                <option value="{{ $branch->id }}" {{ in_array($branch->id, old('branches', isset($service) ? $service->branches->pluck('id')->toArray() : [])) ? 'selected' : '' }}>{{ $branch->name }}</option>
            @endforeach
        </select>
    </div>
</div>
BLADE);

echo "\n✓ Layout and core admin views generated!\n\n";
