<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Video Streaming</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand fw-semibold" href="{{ route('dashboard.index') }}">Admin Panel</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="{{ route('dashboard.index') }}">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('dashboard.customer') }}">Customer</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('dashboard.video') }}">Video</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('dashboard.requests') }}">Request Akses</a>
                    </li>
                </ul>
                <form action="{{ route('logout') }}" method="POST" class="d-flex">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container py-4">
        <h4 class="fw-bold mb-4">Ringkasan Dashboard</h4>

        @if (session('success'))
            <div class="alert alert-success py-2 small">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger py-2 small">{{ session('error') }}</div>
        @endif

        <div class="row g-3">
            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="text-muted small">Total Customer</div>
                        <div class="fs-2 fw-bold mt-1">{{ $totalCustomers }}</div>
                        <a href="{{ route('dashboard.customer') }}" class="small text-decoration-none">Kelola customer &rarr;</a>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="text-muted small">Total Video</div>
                        <div class="fs-2 fw-bold mt-1">{{ $totalVideos }}</div>
                        <a href="{{ route('dashboard.video') }}" class="small text-decoration-none">Kelola video &rarr;</a>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="text-muted small">Request Pending</div>
                        <div class="fs-2 fw-bold text-warning mt-1">{{ $pendingRequests }}</div>
                        <a href="{{ route('dashboard.requests') }}" class="small text-decoration-none">Lihat pengajuan &rarr;</a>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="text-muted small">Akses Aktif</div>
                        <div class="fs-2 fw-bold text-success mt-1">{{ $activeAccesses }}</div>
                        <a href="{{ route('dashboard.requests') }}" class="small text-decoration-none">Cek status akses &rarr;</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>