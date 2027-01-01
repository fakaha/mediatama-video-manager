<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Video - Video Streaming</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand fw-semibold" href="{{ route('videos.index') }}">Video Streaming</a>
            <div class="d-flex align-items-center gap-3">
                <span class="text-light small">{{ auth()->user()->name }}</span>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="fw-bold mb-0">Katalog Video</h4>
        </div>

        @if (session('success'))
            <div class="alert alert-success py-2 small">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger py-2 small">{{ session('error') }}</div>
        @endif

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body py-2">
                <form action="{{ route('videos.index') }}" method="GET" class="row g-2 align-items-center">
                    <div class="col-md-5">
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
                            <a href="{{ route('videos.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
                        @endif
                    </div>
                </form>
            </div>
        </div>

        <div class="row g-3">
            @forelse ($videos as $video)
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body d-flex flex-column">
                            <h6 class="fw-bold mb-2">{{ $video->title }}</h6>
                            <p class="text-muted small flex-grow-1">
                                {{ \Illuminate\Support\Str::limit($video->description, 100) ?: 'Tidak ada deskripsi.' }}
                            </p>
                            <a href="{{ route('videos.show', $video->id) }}" class="btn btn-primary btn-sm mt-2">
                                Lihat Detail
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-secondary text-center py-4">
                        Belum ada video tersedia.
                    </div>
                </div>
            @endforelse
        </div>

        <div class="mt-4">
            {{ $videos->withQueryString()->links() }}
        </div>
    </div>

</body>
</html>