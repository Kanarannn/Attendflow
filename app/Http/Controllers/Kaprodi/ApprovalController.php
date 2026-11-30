<?php

namespace App\Http\Controllers\Kaprodi;

use App\Http\Controllers\Controller;
use App\Models\LeaveRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ApprovalController extends Controller
{
    public function index(): View
    {
        return view('kaprodi.approvals.index', [
            'leaveRequests' => LeaveRequest::with(['user', 'category'])
                ->where('status', 'menunggu_kaprodi')
                ->latest()
                ->paginate(15),
        ]);
    }

    public function show(LeaveRequest $leave): View
    {
        return view('kaprodi.approvals.show', [
            'leave' => $leave->load(['user', 'category', 'replacementActivities', 'approver']),
        ]);
    }

    public function update(Request $request, LeaveRequest $leave): RedirectResponse
    {
        abort_unless($leave->status === 'menunggu_kaprodi', 409, 'Pengajuan ini sudah ditinjau.');
        $data = $request->validate([
            'decision' => ['required', 'in:disetujui,ditolak'],
            'approval_note' => ['nullable', 'string', 'max:5000', 'required_if:decision,ditolak'],
        ]);

        $leave->update([
            'status' => $data['decision'],
            'approver_id' => $request->user()->id,
            'approval_note' => $data['approval_note'] ?? null,
            'reviewed_at' => now(),
        ]);

        return redirect()->route('kaprodi.approvals.index')->with('success', 'Keputusan pengajuan berhasil disimpan.');
    }
}
