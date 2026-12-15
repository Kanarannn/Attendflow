<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\ProdiEvent;
use App\Models\ReplacementActivity;
use Illuminate\View\View;

class PublicBoardController extends Controller
{
    public function index(): View
    {
        return view('guest.index', [
            'announcements' => Announcement::query()
                ->published()
                ->latest('published_at')
                ->take(4)
                ->get(),
            'replacementActivities' => ReplacementActivity::query()
                ->whereHas('leaveRequest', fn ($query) => $query
                    ->where('status', 'disetujui')
                    ->whereHas('approver', fn ($query) => $query->where('role', 'kaprodi'))
                    ->whereHas('user', fn ($query) => $query->where('is_active', true)))
                ->with('leaveRequest.user')
                ->orderBy('activity_date')
                ->orderBy('start_time')
                ->get(),
            'events' => ProdiEvent::query()
                ->where('status', 'scheduled')
                ->where('ends_at', '>=', now())
                ->orderBy('starts_at')
                ->get(),
        ]);
    }
}
