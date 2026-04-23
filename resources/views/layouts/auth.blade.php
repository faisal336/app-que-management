<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Login') - {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #4361ee 0%, #3a0ca3 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
        }
        .auth-card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0,0,0,.15);
            overflow: hidden;
        }
        .form-control { border-radius: 8px; padding: .6rem .75rem; }
        .form-control:focus { box-shadow: 0 0 0 3px rgba(67, 97, 238, .15); border-color: #4361ee; }
        .input-group-text { border-radius: 8px 0 0 8px; background: #f8f9fa; }
        .btn-primary { background: #4361ee; border-color: #4361ee; border-radius: 8px; }
        .btn-primary:hover { background: #3a56d4; border-color: #3a56d4; }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4">
                <div class="text-center mb-4">
                    <h2 class="text-white fw-bold"><i class="bi bi-calendar2-check me-2"></i>QueuePro</h2>
                    <p class="text-white-50">Appointment & Queue Management</p>
                </div>
                <div class="card auth-card">
                    <div class="card-body p-4">
                        @if($errors->any())
                            <div class="alert alert-danger alert-sm py-2 small mb-3">
                                @foreach($errors->all() as $error)
                                    <div>{{ $error }}</div>
                                @endforeach
                            </div>
                        @endif
                        @yield('content')
                    </div>
                </div>
                <p class="text-center text-white-50 small mt-4">&copy; {{ date('Y') }} QueuePro. All rights reserved.</p>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>