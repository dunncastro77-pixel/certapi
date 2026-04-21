<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use App\Models\Event;
use App\Models\Participant;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $events = Event::query()
            ->withCount(['participants', 'certificates'])
            ->latest('event_date')
            ->paginate(8);

        $stats = [
            'events' => Event::query()->count(),
            'participants' => Participant::query()->count(),
            'certificates' => Certificate::query()->count(),
            'pending_events' => Event::query()
                ->withCount(['participants', 'certificates'])
                ->get()
                ->filter(fn (Event $event) => $event->statusLabel() === 'Pending')
                ->count(),
        ];

        return view('dashboard', compact('events', 'stats'));
    }
}
