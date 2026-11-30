<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProdiEvent;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProdiEventController extends Controller
{
    public function index(): View
    {
        return view('admin.events.index', ['events' => ProdiEvent::withCount('attendances')->latest('starts_at')->paginate(15)]);
    }

    public function create(): View
    {
        return view('admin.events.create');
    }

    public function store(Request $request): RedirectResponse
    {
        ProdiEvent::create([...$this->validated($request), 'created_by' => $request->user()->id]);

        return redirect()->route('admin.events.index')->with('success', 'Kegiatan berhasil ditambahkan.');
    }

    public function edit(ProdiEvent $event): View
    {
        return view('admin.events.edit', ['event' => $event]);
    }

    public function attendance(ProdiEvent $event): View
    {
        return view('admin.events.attendance', [
            'event' => $event->load('attendances.user'),
            'employees' => User::whereIn('role', ['dosen', 'kaprodi'])->orderBy('name')->get(),
        ]);
    }

    public function recordAttendance(Request $request, ProdiEvent $event): RedirectResponse
    {
        $data = $request->validate([
            'user_id' => [
                'required',
                Rule::exists('users', 'id')->where(fn ($query) => $query->whereIn('role', ['dosen', 'kaprodi'])->where('is_active', true)),
            ],
            'attendance_status' => ['required', 'in:hadir,izin,sakit,alpa'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);
        $event->attendances()->updateOrCreate(
            ['user_id' => $data['user_id']],
            [
                'attendance_status' => $data['attendance_status'],
                'checked_in_at' => $data['attendance_status'] === 'hadir' ? now() : null,
                'notes' => $data['notes'] ?? null,
            ],
        );

        return back()->with('success', 'Presensi kegiatan berhasil disimpan.');
    }

    public function update(Request $request, ProdiEvent $event): RedirectResponse
    {
        $event->update($this->validated($request));

        return redirect()->route('admin.events.index')->with('success', 'Kegiatan berhasil diperbarui.');
    }

    public function destroy(ProdiEvent $event): RedirectResponse
    {
        $event->delete();

        return back()->with('success', 'Kegiatan berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        $validator = validator($request->all(), [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['required', 'date', 'after:starts_at'],
            'location' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'in:scheduled,completed,cancelled'],
        ]);

        return $validator->validate();
    }
}
