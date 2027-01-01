<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Video;
use App\Models\VideoAccessRequest;

class DashboardController extends Controller
{
    public function index()
    {
        $data['totalCustomers'] = User::whereHas('role', function ($q) {
            $q->where('name', 'customer');
        })->count();

        $data['totalVideos'] = Video::count();

        $data['pendingRequests'] = VideoAccessRequest::where('status', 'pending')->count();

        $data['activeAccesses'] = VideoAccessRequest::where('status', 'approved')
            ->where('access_start_at', '<=', now())
            ->where('access_expires_at', '>=', now())
            ->count();

        return view('pages.dashboard.index', $data);
    }
}
