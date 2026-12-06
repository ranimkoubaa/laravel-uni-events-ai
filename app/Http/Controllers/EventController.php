<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EventController extends Controller
{
    public function index(Request $request): View
    {
        $period = $request->input('period', 'upcoming');

        if (! in_array($period, ['upcoming', 'past', 'all'], true)) {
            $period = 'upcoming';
        }

        $query = Event::query();

        if ($period === 'past') {
            // Les événements terminés ont le statut "completed".
            $query->visibleOnFront()->past();
        } elseif ($period === 'all') {
            $query->visibleOnFront()->orderBy('start_date');
        } else {
            $query->published()->upcoming();
        }

        $events = $query->paginate(9)->withQueryString();

        return view('events.index', compact('events', 'period'));
    }

    public function show(Event $event): View
    {
        abort_unless(in_array($event->status, ['published', 'completed'], true), 404);

        $event->load([
            'category',
            'speakers',
            'sessions.speaker',
            'sessions.event',
        ])->loadSum(
            ['registrations as registered_people_count' => fn ($query) => $query->where('status', '!=', 'cancelled')],
            'participants_count',
        );

        $relatedEvents = Event::visibleOnFront()
            ->where('id', '!=', $event->id)
            ->when($event->category_id, function ($query) use ($event) {
                $query->where('category_id', $event->category_id);
            })
            ->orderByDesc('start_date')
            ->limit(3)
            ->get();

        return view('events.show', compact('event', 'relatedEvents'));
    }
}
