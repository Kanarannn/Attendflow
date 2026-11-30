<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\ProdiEvent;
use Illuminate\View\View;

class PublicBoardController extends Controller
{
    public function index(): View
    {
        return view('guest.index', [
            'announcements' => Announcement::published()->latest('published_at')->get(),
            'events' => ProdiEvent::query()
                ->where('status', 'scheduled')
                ->where('ends_at', '>=', now())
                ->orderBy('starts_at')
                ->get(),
        ]);
    }
}
