<?php

namespace App\Http\Controllers;

use App\Models\Video;
use App\Models\VideoAccessRequest;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class VideoController extends Controller
{
    public function index(Request $request)
    {
        $videos = Video::query();

        if ($request->search) {
            $videos->where('title', 'ILIKE', '%'.$request->search.'%');
        }

        $data['videos'] = $videos->latest()->paginate(20);

        return view('pages.video.index', $data);
    }

    public function show(Video $video)
    {
        $data['video'] = $video;

        $data['latestRequest'] = VideoAccessRequest::where('user_id', auth()->id())
            ->where('video_id', $video->id)
            ->latest('requested_at')
            ->first();

        $data['canWatch'] = $data['latestRequest']?->isActive() ?? false;

        return view('pages.video.show', $data);
    }

    public function requestAccess(Video $video)
    {
        $latest = VideoAccessRequest::where('user_id', auth()->id())
            ->where('video_id', $video->id)
            ->latest('requested_at')
            ->first();

        if ($latest && $latest->status === 'pending') {
            return back()->with('error', 'Permintaan akses sebelumnya masih menunggu persetujuan admin.');
        }

        if ($latest && $latest->isActive()) {
            return back()->with('error', 'Kamu masih memiliki akses aktif untuk video ini.');
        }

        VideoAccessRequest::create([
            'user_id' => auth()->id(),
            'video_id' => $video->id,
            'status' => 'pending',
            'requested_at' => now(),
        ]);

        return back()->with('success', 'Permintaan akses video berhasil dikirim.');
    }

    public function stream(Video $video)
    {
        $activeAccess = VideoAccessRequest::where('user_id', auth()->id())
            ->where('video_id', $video->id)
            ->where('status', 'approved')
            ->where('access_start_at', '<=', now())
            ->where('access_expires_at', '>=', now())
            ->exists();

        if (! $activeAccess) {
            abort(403, 'Akses menonton video tidak tersedia atau sudah berakhir.');
        }

        if (! Storage::disk('local')->exists($video->file_path)) {
            abort(404, 'File video tidak ditemukan.');
        }

        $path = Storage::disk('local')->path($video->file_path);

        return response()->file($path, [
            'Content-Type' => Storage::disk('local')->mimeType($video->file_path) ?? 'video/mp4',
            'Accept-Ranges' => 'bytes',
        ]);
    }
}
