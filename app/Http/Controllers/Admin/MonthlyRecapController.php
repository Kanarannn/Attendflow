<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AttendanceLog;
use App\Models\LeaveRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class MonthlyRecapController extends Controller
{
    public function index(Request $request): View
    {
        $month = $request->validate(['month' => ['nullable', 'date_format:Y-m']])['month'] ?? now()->format('Y-m');
        $start = Carbon::createFromFormat('Y-m', $month)->startOfMonth();
        $end = $start->copy()->endOfMonth();

        return view('admin.recap.index', [
            'month' => $month,
            'employees' => User::whereIn('role', ['dosen', 'kaprodi'])
                ->withCount([
                    'attendanceLogs as attendance_count' => fn ($query) => $query->whereBetween('attendance_date', [$start->toDateString(), $end->toDateString()])
                        ->where('status', 'hadir'),
                    'leaveRequests as approved_leave_count' => fn ($query) => $query->where('status', 'disetujui')
                        ->whereBetween('start_date', [$start->toDateString(), $end->toDateString()]),
                ])
                ->orderBy('name')
                ->get(),
            'leaveCount' => LeaveRequest::whereBetween('start_date', [$start->toDateString(), $end->toDateString()])->count(),
            'attendanceCount' => AttendanceLog::whereBetween('attendance_date', [$start->toDateString(), $end->toDateString()])->count(),
        ]);
    }
}
