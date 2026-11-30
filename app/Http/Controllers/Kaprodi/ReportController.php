<?php

namespace App\Http\Controllers\Kaprodi;

use App\Http\Controllers\Controller;
use App\Models\AttendanceLog;
use App\Models\LeaveRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $month = $request->validate(['month' => ['nullable', 'date_format:Y-m']])['month'] ?? now()->format('Y-m');
        $start = Carbon::createFromFormat('Y-m', $month)->startOfMonth();
        $end = $start->copy()->endOfMonth();

        return view('kaprodi.reports.index', [
            'month' => $month,
            'leaveRequests' => LeaveRequest::with(['user', 'category'])
                ->whereBetween('start_date', [$start->toDateString(), $end->toDateString()])
                ->orderBy('start_date')
                ->get(),
            'attendanceLogs' => AttendanceLog::with('user')
                ->whereBetween('attendance_date', [$start->toDateString(), $end->toDateString()])
                ->orderBy('attendance_date')
                ->get(),
        ]);
    }
}
