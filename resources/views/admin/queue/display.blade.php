<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="refresh" content="15">
    <title>Queue Display - {{ $branch->name }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #1a1a2e; color: #fff; min-height: 100vh; }
        .queue-card { background: rgba(255,255,255,.05); border-radius: 16px; padding: 1.5rem; margin-bottom: 1rem; }
        .now-serving { background: linear-gradient(135deg, #4361ee, #3a0ca3); animation: pulse 2s infinite; }
        @keyframes pulse { 0%, 100% { box-shadow: 0 0 0 0 rgba(67,97,238,.4); } 50% { box-shadow: 0 0 0 15px rgba(67,97,238,0); } }
        .queue-number { font-size: 3rem; font-weight: 900; }
        .waiting-number { font-size: 2rem; font-weight: 700; }
    </style>
</head>
<body>
    <div class="container-fluid py-4">
        <div class="text-center mb-4">
            <h2 class="fw-bold">{{ $branch->name }}</h2>
            <p class="text-muted">{{ now()->format('l, M d, Y h:i A') }}</p>
        </div>

        <div class="row g-3 mb-4 text-center">
            <div class="col-md-3"><div class="queue-card"><div class="fs-1 fw-bold text-warning">{{ $stats['waiting'] }}</div><div>Waiting</div></div></div>
            <div class="col-md-3"><div class="queue-card"><div class="fs-1 fw-bold text-primary">{{ $stats['serving'] }}</div><div>Serving</div></div></div>
            <div class="col-md-3"><div class="queue-card"><div class="fs-1 fw-bold text-success">{{ $stats['completed'] }}</div><div>Completed</div></div></div>
            <div class="col-md-3"><div class="queue-card"><div class="fs-1 fw-bold">{{ $stats['total'] }}</div><div>Total</div></div></div>
        </div>

        <div class="row g-4">
            <div class="col-lg-6">
                <h4 class="mb-3"><i class="bi bi-play-circle me-2"></i>Now Serving</h4>
                @forelse($queues->where('status', 'serving') as $q)
                    <div class="queue-card now-serving d-flex align-items-center justify-content-between">
                        <div>
                            <div class="queue-number">#{{ $q->queue_number }}</div>
                            <div class="fs-5">{{ $q->customer?->name }}</div>
                        </div>
                        <div class="text-end">
                            <div class="opacity-75">Staff</div>
                            <div class="fs-5">{{ $q->staff?->name ?? 'N/A' }}</div>
                        </div>
                    </div>
                @empty
                    <div class="queue-card text-center text-muted"><div class="fs-3">No one being served</div></div>
                @endforelse
            </div>
            <div class="col-lg-6">
                <h4 class="mb-3"><i class="bi bi-hourglass-split me-2"></i>Waiting</h4>
                @forelse($queues->where('status', 'waiting') as $q)
                    <div class="queue-card d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center gap-3">
                            <div class="waiting-number text-warning">#{{ $q->queue_number }}</div>
                            <div>{{ $q->customer?->name }}</div>
                        </div>
                        <div class="text-muted">{{ $q->wait_time }}</div>
                    </div>
                @empty
                    <div class="queue-card text-center text-muted"><div class="fs-5">No one waiting</div></div>
                @endforelse
            </div>
        </div>
    </div>
</body>
</html>