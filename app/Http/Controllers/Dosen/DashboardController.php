<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        return view('dosen.dashboard', [
            'pendingCount' => $user->leaveRequests()->where('status', 'menunggu_kaprodi')->count(),
            'approvedCount' => $user->leaveRequests()->where('status', 'disetujui')->count(),
            'recentRequests' => $user->leaveRequests()->with('category')->latest()->take(5)->get(),
        ]);
    }
}
