<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\LeaveCategory;
use App\Models\LeaveRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class LeaveRequestController extends Controller
{
    public function index(Request $request): View
    {
        return view('dosen.leaves.index', [
            'leaveRequests' => $request->user()->leaveRequests()->with('category')->latest()->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('dosen.leaves.create', [
            'categories' => LeaveCategory::where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        $attachmentPath = $request->file('attachment')?->store('lampiran_izin', 'public');
        if ($request->hasFile('attachment') && ! is_string($attachmentPath)) {
            throw new \RuntimeException('Lampiran gagal disimpan.');
        }
        $activities = $data['replacement_activities'];
        unset($data['replacement_activities'], $data['attachment']);

        DB::transaction(function () use ($request, $data, $activities, $attachmentPath): void {
            $leaveRequest = $request->user()->leaveRequests()->create([
                ...$data,
                'attachment_path' => $attachmentPath,
                'status' => 'menunggu_kaprodi',
            ]);

            $leaveRequest->replacementActivities()->createMany($activities);
        });

        return redirect()->route('dosen.leaves.index')->with('success', 'Pengajuan izin berhasil dikirim ke Kaprodi.');
    }

    public function edit(Request $request, LeaveRequest $leave): View
    {
        $this->ensureOwnerCanEdit($request, $leave);

        return view('dosen.leaves.edit', [
            'leave' => $leave->load('replacementActivities'),
            'categories' => LeaveCategory::where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, LeaveRequest $leave): RedirectResponse
    {
        $this->ensureOwnerCanEdit($request, $leave);
        $data = $this->validatedData($request);
        $oldPath = $leave->attachment_path;
        $newPath = $request->file('attachment')?->store('lampiran_izin', 'public');
        if ($request->hasFile('attachment') && ! is_string($newPath)) {
            throw new \RuntimeException('Lampiran gagal disimpan.');
        }
        $activities = $data['replacement_activities'];
        unset($data['replacement_activities'], $data['attachment']);

        DB::transaction(function () use ($leave, $data, $activities, $newPath): void {
            $leave->update([
                ...$data,
                'attachment_path' => $newPath ?? $leave->attachment_path,
            ]);
            $leave->replacementActivities()->delete();
            $leave->replacementActivities()->createMany($activities);
        });

        if ($newPath && $oldPath) {
            Storage::disk('public')->delete($oldPath);
        }

        return redirect()->route('dosen.leaves.index')->with('success', 'Pengajuan izin berhasil diperbarui.');
    }

    public function destroy(Request $request, LeaveRequest $leave): RedirectResponse
    {
        $this->ensureOwnerCanEdit($request, $leave);
        $path = $leave->attachment_path;
        $leave->delete();

        if ($path) {
            Storage::disk('public')->delete($path);
        }

        return back()->with('success', 'Pengajuan izin berhasil dihapus.');
    }

    private function validatedData(Request $request): array
    {
        $data = $request->validate([
            'leave_category_id' => ['required', Rule::exists('leave_categories', 'id')->where('is_active', true)],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'reason' => ['required', 'string', 'max:5000'],
            'attachment' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'replacement_activities' => ['nullable', 'array', 'max:10'],
            'replacement_activities.*.course_name' => ['required', 'string', 'max:255'],
            'replacement_activities.*.activity_date' => ['required', 'date'],
            'replacement_activities.*.start_time' => ['required', 'date_format:H:i'],
            'replacement_activities.*.end_time' => ['required', 'date_format:H:i', 'after:replacement_activities.*.start_time'],
            'replacement_activities.*.location' => ['nullable', 'string', 'max:255'],
            'replacement_activities.*.notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $category = LeaveCategory::findOrFail($data['leave_category_id']);
        $existingLeave = $request->route('leave');
        if ($category->requires_attachment && ! $request->hasFile('attachment') && ! $existingLeave?->attachment_path) {
            throw ValidationException::withMessages([
                'attachment' => 'Lampiran wajib untuk kategori izin ini.',
            ]);
        }

        $data['replacement_activities'] ??= [];

        return $data;
    }

    private function ensureOwnerCanEdit(Request $request, LeaveRequest $leave): void
    {
        abort_unless($leave->user_id === $request->user()->id, 404);
        abort_unless($leave->status === 'menunggu_kaprodi', 403, 'Pengajuan yang sudah ditinjau tidak dapat diubah.');
    }
}
