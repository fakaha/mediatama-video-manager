<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Video - Admin Panel</title>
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
                        <a class="nav-link active" href="{{ route('dashboard.video') }}">Video</a>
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
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="fw-bold mb-0">Daftar Video</h4>
            <a href="{{ route('video.create') }}" class="btn btn-primary btn-sm">+ Upload Video</a>
        </div>

        @if (session('success'))
            <div class="alert alert-success py-2 small">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger py-2 small">{{ session('error') }}</div>
        @endif

        <div class="card border-0 shadow-sm mb-3">
            <div class="card-body py-2">
                <form action="{{ route('dashboard.video') }}" method="GET" class="row g-2 align-items-center">
                    <div class="col-md-4">
                        <input
                            type="text"
                            name="search"
                            class="form-control form-control-sm"
                            placeholder="Cari judul video..."
                            value="{{ request('search') }}"
                        >
                    </div>
                    <div class="col-auto">
                        <button type="submit" class="btn btn-secondary btn-sm">Cari</button>
                        @if (request('search'))
                            <a href="{{ route('dashboard.video') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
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
                            <th>Judul</th>
                            <th>Uploader</th>
                            <th>Tanggal Upload</th>
                            <th class="text-end pe-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($videos as $index => $video)
                            <tr>
                                <td class="ps-3">{{ $videos->firstItem() + $index }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $video->title }}</div>
                                    <div class="small text-muted">{{ \Illuminate\Support\Str::limit($video->description, 60) }}</div>
                                </td>
                                <td>{{ $video->uploader?->name ?? '-' }}</td>
                                <td class="small text-muted">{{ $video->created_at?->format('d M Y H:i') }}</td>
                                <td class="text-end pe-3">
                                    <a href="{{ route('video.edit', $video->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                    <form action="{{ route('video.destroy', $video->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus video ini beserta filenya?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">Belum ada video yang diupload.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-3">
            {{ $videos->withQueryString()->links() }}
        </div>
    </div>

</body>
</html>