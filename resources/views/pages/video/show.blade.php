<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $video->title }} - Video Streaming</title>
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
        <a href="{{ route('videos.index') }}" class="btn btn-secondary btn-sm mb-3">&larr; Kembali ke Katalog</a>

        @if (session('success'))
            <div class="alert alert-success py-2 small">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger py-2 small">{{ session('error') }}</div>
        @endif

        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <h4 class="fw-bold mb-2">{{ $video->title }}</h4>
                <p class="text-muted mb-4">{{ $video->description ?: 'Tidak ada deskripsi.' }}</p>

                @if ($canWatch)
                    <div class="alert alert-success py-2 small mb-3">
                        Akses aktif sampai <strong>{{ $latestRequest->access_expires_at?->format('d M Y H:i') }}</strong>.
                    </div>

                    <div class="ratio ratio-16x9 bg-dark rounded overflow-hidden">
                        <video controls controlsList="nodownload">
                            <source src="{{ route('videos.stream', $video->id) }}" type="video/mp4">
                            Browser kamu tidak mendukung pemutar video HTML5.
                        </video>
                    </div>
                @elseif ($latestRequest && $latestRequest->status === 'pending')
                    <div class="alert alert-warning py-3 mb-0">
                        Permintaan akses kamu sedang <strong>menunggu persetujuan admin</strong>
                        (diajukan {{ $latestRequest->requested_at?->format('d M Y H:i') }}).
                    </div>
                @else
                    @if ($latestRequest && $latestRequest->status === 'rejected')
                        <div class="alert alert-danger py-2 small mb-3">
                            Permintaan akses sebelumnya ditolak. Kamu bisa mengajukan permintaan ulang.
                        </div>
                    @elseif ($latestRequest && $latestRequest->status === 'approved')
                        <div class="alert alert-secondary py-2 small mb-3">
                            Masa akses video sebelumnya sudah berakhir pada {{ $latestRequest->access_expires_at?->format('d M Y H:i') }}.
                        </div>
                    @endif

                    <form action="{{ route('videos.request', $video->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-primary">Ajukan Request Akses Video</button>
                    </form>
                @endif
            </div>
        </div>
    </div>

</body>
</html>