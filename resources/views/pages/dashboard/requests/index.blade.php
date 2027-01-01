<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Request Akses Video - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand fw-semibold" href="{{ route('dashboard.index') }}">Admin Panel</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('dashboard.index') }}">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('dashboard.customer') }}">Customer</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('dashboard.video') }}">Video</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="{{ route('dashboard.requests') }}">Request Akses</a>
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
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="fw-bold mb-0">Daftar Request Akses Video</h4>
        </div>

        @if (session('success'))
            <div class="alert alert-success py-2 small">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger py-2 small">{{ session('error') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger py-2 small">
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card border-0 shadow-sm mb-3">
            <div class="card-body py-2">
                <form action="{{ route('dashboard.requests') }}" method="GET" class="row g-2 align-items-center">
                    <div class="col-md-3">
                        <select name="status" class="form-select form-select-sm">
                            <option value="">Semua Status</option>
                            <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Approved</option>
                            <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Rejected</option>
                        </select>
                    </div>
                    <div class="col-auto">
                        <button type="submit" class="btn btn-secondary btn-sm">Filter</button>
                        @if (request('status'))
                            <a href="{{ route('dashboard.requests') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
                        @endif
                    </div>
                </form>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">#</th>
                            <th>Customer</th>
                            <th>Video</th>
                            <th>Tgl Request</th>
                            <th>Status</th>
                            <th>Masa Akses</th>
                            <th class="text-end pe-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($requests as $index => $req)
                            <tr>
                                <td class="ps-3">{{ $requests->firstItem() + $index }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $req->user?->name ?? '-' }}</div>
                                    <div class="small text-muted">{{ $req->user?->email ?? '' }}</div>
                                </td>
                                <td class="fw-semibold">{{ $req->video?->title ?? '-' }}</td>
                                <td class="small text-muted">{{ $req->requested_at?->format('d M Y H:i') }}</td>
                                <td>
                                    @if ($req->status === 'pending')
                                        <span class="badge bg-warning text-dark">Pending</span>
                                    @elseif ($req->status === 'approved')
                                        <span class="badge bg-success">Approved</span>
                                    @else
                                        <span class="badge bg-danger">Rejected</span>
                                    @endif
                                </td>
                                <td class="small">
                                    @if ($req->status === 'approved')
                                        <div>Mulai: {{ $req->access_start_at?->format('d M Y H:i') }}</div>
                                        <div>Berakhir: {{ $req->access_expires_at?->format('d M Y H:i') }}</div>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="text-end pe-3">
                                    @if ($req->status === 'pending')
                                        <button
                                            type="button"
                                            class="btn btn-success btn-sm"
                                            data-bs-toggle="modal"
                                            data-bs-target="#approveModal{{ $req->id }}"
                                        >
                                            Approve
                                        </button>

                                        <form action="{{ route('requests.reject', $req->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Tolak permintaan akses ini?')">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" class="btn btn-danger btn-sm">Reject</button>
                                        </form>

                                        <!-- Modal Approve -->
                                        <div class="modal fade text-start" id="approveModal{{ $req->id }}" tabindex="-1" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <form action="{{ route('requests.approve', $req->id) }}" method="POST">
                                                        @csrf
                                                        @method('PUT')
                                                        <div class="modal-header">
                                                            <h6 class="modal-title fw-bold">Setujui Akses Video</h6>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <div class="mb-3 small">
                                                                <div><strong>Customer:</strong> {{ $req->user?->name }}</div>
                                                                <div><strong>Video:</strong> {{ $req->video?->title }}</div>
                                                            </div>

                                                            <div class="mb-3">
                                                                <label class="form-label small fw-semibold">Waktu Mulai Akses</label>
                                                                <input
                                                                    type="datetime-local"
                                                                    name="access_start_at"
                                                                    class="form-control form-control-sm"
                                                                    value="{{ now()->format('Y-m-d\TH:i') }}"
                                                                    required
                                                                >
                                                            </div>

                                                            <div class="mb-2">
                                                                <label class="form-label small fw-semibold">Waktu Berakhir Akses</label>
                                                                <input
                                                                    type="datetime-local"
                                                                    name="access_expires_at"
                                                                    class="form-control form-control-sm"
                                                                    value="{{ now()->addDay()->format('Y-m-d\TH:i') }}"
                                                                    required
                                                                >
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                                                            <button type="submit" class="btn btn-success btn-sm">Simpan & Setujui</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    @else
                                        <span class="small text-muted">Oleh: {{ $req->approver?->name ?? '-' }}</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">Belum ada permintaan akses video.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-3">
            {{ $requests->withQueryString()->links() }}
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>