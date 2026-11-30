<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\ReplacementActivity;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReplacementActivityController extends Controller
{
    public function index(Request $request): View
    {
        return view('dosen.replacements.index', [
            'activities' => ReplacementActivity::whereHas('leaveRequest', fn ($query) => $query->where('user_id', $request->user()->id))
                ->with('leaveRequest')
                ->orderByDesc('activity_date')
                ->paginate(15),
            'leaveRequests' => $request->user()->leaveRequests()->where('status', 'menunggu_kaprodi')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'leave_request_id' => ['required', 'exists:leave_requests,id'],
            'course_name' => ['required', 'string', 'max:255'],
            'activity_date' => ['required', 'date'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'location' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);
        $leave = $request->user()->leaveRequests()
            ->where('status', 'menunggu_kaprodi')
            ->findOrFail($data['leave_request_id']);
        $leave->replacementActivities()->create($data);

        return back()->with('success', 'Kegiatan pengganti berhasil ditambahkan.');
    }
}
