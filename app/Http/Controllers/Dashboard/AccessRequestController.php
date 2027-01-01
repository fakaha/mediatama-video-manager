<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\VideoAccessRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AccessRequestController extends Controller
{
    public function index(Request $request)
    {
        $requests = VideoAccessRequest::with(['user', 'video', 'approver']);

        if ($request->status) {
            $requests->where('status', $request->status);
        }

        $data['requests'] = $requests->latest('requested_at')->paginate(20);

        return view('pages.dashboard.requests.index', $data);
    }

    public function approve(Request $request, VideoAccessRequest $accessRequest)
    {
        if ($accessRequest->status !== 'pending') {
            return back()->with('error', 'Permintaan ini sudah diproses sebelumnya.');
        }

        $validator = Validator::make($request->all(), [
            'access_start_at' => 'nullable|date',
            'access_expires_at' => 'required|date|after:access_start_at',
        ], [
            'access_expires_at.required' => 'Waktu berakhir akses wajib diisi',
            'access_expires_at.after' => 'Waktu berakhir harus setelah waktu mulai',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $startAt = $request->access_start_at ? $request->access_start_at : now();

        $updated = $accessRequest->update([
            'status' => 'approved',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
            'access_start_at' => $startAt,
            'access_expires_at' => $request->access_expires_at,
        ]);

        if ($updated) {
            return back()->with('success', 'Permintaan akses video disetujui.');
        }

        return back()->with('error', 'Gagal menyetujui permintaan akses.');
    }

    public function reject(VideoAccessRequest $accessRequest)
    {
        if ($accessRequest->status !== 'pending') {
            return back()->with('error', 'Permintaan ini sudah diproses sebelumnya.');
        }

        $updated = $accessRequest->update([
            'status' => 'rejected',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        if ($updated) {
            return back()->with('success', 'Permintaan akses video ditolak.');
        }

        return back()->with('error', 'Gagal menolak permintaan akses.');
    }
}
