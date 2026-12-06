<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventSession;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class ScheduleController extends Controller
{
    public function index(Request $request): View
    {
        $events = Event::published()
            ->upcoming()
            ->with('category')
            ->get();

        $selectedEvent = $request->filled('event')
            ? $events->firstWhere('slug', $request->input('event'))
            : null;

        $query = EventSession::with(['event.category', 'speaker'])
            ->orderBy('starts_at');

        if ($selectedEvent) {
            $query->where('event_id', $selectedEvent->id);
        } else {
            $query->whereHas('event', function ($query) {
                $query->published()->upcoming();
            });
        }

        $programme = self::groupByDay($query->get());

        return view('schedule.index', compact('events', 'selectedEvent', 'programme'));
    }

    /**
     * @return Collection<int, array{date: Carbon, sessions: Collection}>
     */
    public static function groupByDay(Collection $sessions): Collection
    {
        return $sessions
            ->groupBy(fn ($session) => $session->starts_at?->toDateString() ?? 'sans-date')
            ->map(fn (Collection $group, string $date) => [
                'date' => $group->first()->starts_at?->copy()->startOfDay(),
                'sessions' => $group->values(),
            ])
            ->filter(fn (array $day) => $day['date'] !== null)
            ->values();
    }
}
