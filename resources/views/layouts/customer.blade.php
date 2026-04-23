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
        :root {
            --qp-primary: #4361ee;
            --qp-primary-dark: #3a56d4;
            --qp-bg: #f7f8fc;
        }
        body { background: var(--qp-bg); font-family: 'Segoe UI', system-ui, -apple-system, sans-serif; }
        .navbar { box-shadow: 0 2px 15px rgba(0,0,0,.08); }
        .navbar-brand { font-weight: 700; letter-spacing: -.5px; }
        .navbar .nav-link { font-weight: 500; font-size: .9rem; padding: .5rem 1rem !important; border-radius: 8px; transition: all .2s; }
        .navbar .nav-link:hover { background: rgba(255,255,255,.15); }
        .navbar .nav-link.active { background: rgba(255,255,255,.2); }
        .card { border: none; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,.06); }
        .card-header { background: transparent; border-bottom: 1px solid #f0f0f0; padding: 1rem 1.25rem; }
        .card-header h5, .card-header h6 { margin: 0; font-weight: 600; }
        .table { margin-bottom: 0; }
        .table th { font-weight: 600; font-size: .8rem; text-transform: uppercase; letter-spacing: .5px; color: #6c757d; border-bottom-width: 1px; }
        .table td { vertical-align: middle; font-size: .9rem; }
        .badge { font-weight: 500; padding: .4em .75em; }
        .btn { border-radius: 8px; font-weight: 500; }
        .btn-primary { background: var(--qp-primary); border-color: var(--qp-primary); }
        .btn-primary:hover { background: var(--qp-primary-dark); border-color: var(--qp-primary-dark); }
        .page-header { margin-bottom: 1.5rem; }
        .page-header h4 { font-weight: 700; font-size: 1.4rem; margin: 0; }
        .stat-card { text-align: center; padding: 1.25rem; }
        .stat-card .stat-value { font-size: 1.75rem; font-weight: 700; line-height: 1.2; }
        .stat-card .stat-label { font-size: .8rem; color: #6c757d; margin-top: .25rem; }
        .empty-state { padding: 3rem 1rem; text-align: center; color: #adb5bd; }
        .empty-state i { font-size: 2.5rem; margin-bottom: .75rem; display: block; }
        footer { border-top: 1px solid #e9ecef; }
        .pagination { margin: 0; }
        .page-link { border-radius: 8px !important; margin: 0 2px; border: none; color: #6c757d; font-size: .875rem; }
        .page-item.active .page-link { background: var(--qp-primary); }
    </style>
    @stack('styles')
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark" style="background: linear-gradient(135deg, #4361ee 0%, #3a0ca3 100%);">
        <div class="container">
            <a class="navbar-brand" href="{{ route('customer.dashboard') }}">
                <i class="bi bi-calendar2-check me-2"></i>QueuePro
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('customer.dashboard') ? 'active' : '' }}" href="{{ route('customer.dashboard') }}">
                            <i class="bi bi-speedometer2 me-1"></i>Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('customer.appointments.index') || request()->routeIs('customer.appointments.show') ? 'active' : '' }}" href="{{ route('customer.appointments.index') }}">
                            <i class="bi bi-calendar-event me-1"></i>Appointments
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('customer.appointments.create') ? 'active' : '' }}" href="{{ route('customer.appointments.create') }}">
                            <i class="bi bi-plus-circle me-1"></i>Book Now
                        </a>
                    </li>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" data-bs-toggle="dropdown">
                            <div class="bg-white bg-opacity-25 rounded-circle d-flex align-items-center justify-content-center me-2" style="width:32px;height:32px;font-size:.8rem;font-weight:700;">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </div>
                            {{ auth()->user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                            <li><a class="dropdown-item" href="{{ route('customer.profile.edit') }}"><i class="bi bi-person me-2"></i>My Profile</a></li>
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
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
                <i class="bi bi-exclamation-circle-fill me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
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

    <footer class="py-3 mt-auto">
        <div class="container text-center">
            <small class="text-muted">&copy; {{ date('Y') }} QueuePro. All rights reserved.</small>
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });
        $('.select2').select2({ theme: 'bootstrap-5' });
    </script>
    @stack('scripts')
</body>
</html>