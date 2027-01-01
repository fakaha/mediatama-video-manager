<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class VideoController extends Controller
{
    public function index(Request $request)
    {
        $videos = Video::with('uploader');

        if ($request->search) {
            $videos->where('title', 'ILIKE', '%'.$request->search.'%');
        }

        $data['videos'] = $videos->latest()->paginate(20);

        return view('pages.dashboard.video.index', $data);
    }

    public function create()
    {
        return view('pages.dashboard.video.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:150',
            'description' => 'nullable|string',
            'video' => 'required|mimes:mp4,mkv,mov,webm|max:102400',
        ], [
            'title.required' => 'Judul wajib diisi',
            'video.required' => 'File video wajib diupload',
            'video.mimes' => 'Format video harus mp4, mkv, mov, atau webm',
            'video.max' => 'Ukuran video maksimal 100MB',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $data = $validator->validated();
        $data['uploaded_by'] = auth()->id();
        $data['file_path'] = $request->file('video')->store('videos', 'local');

        unset($data['video']);

        $video = Video::create($data);

        if ($video) {
            return back()->with('success', 'Video berhasil diupload');
        }

        return back()->with('error', 'Video gagal diupload')->withInput();
    }

    public function edit(Video $video)
    {
        $data['video'] = $video;
        return view('pages.dashboard.video.edit', $data);
    }

    public function update(Request $request, Video $video)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:150',
            'description' => 'nullable|string',
            'video' => 'nullable|mimes:mp4,mkv,mov,webm|max:102400',
        ], [
            'title.required' => 'Judul wajib diisi',
            'video.mimes' => 'Format video harus mp4, mkv, mov, atau webm',
            'video.max' => 'Ukuran video maksimal 100MB',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $data = $validator->validated();

        if ($request->hasFile('video')) {
            if ($video->file_path && Storage::disk('local')->exists($video->file_path)) {
                Storage::disk('local')->delete($video->file_path);
            }
            $data['file_path'] = $request->file('video')->store('videos', 'local');
        }

        unset($data['video']);

        if ($video->update($data)) {
            return back()->with('success', 'Video berhasil diperbarui');
        }

        return back()->with('error', 'Video gagal diperbarui')->withInput();
    }

    public function destroy(Video $video)
    {
        if ($video->file_path && Storage::disk('local')->exists($video->file_path)) {
            Storage::disk('local')->delete($video->file_path);
        }

        $video->delete();

        return back()->with('success', 'Video berhasil dihapus');
    }
}
