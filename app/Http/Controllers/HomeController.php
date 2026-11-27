<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventSession;
use App\Models\Post;
use App\Models\Registration;
use App\Models\Speaker;
use App\Models\Subscriber;
use App\Models\TicketType;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;

class HomeController extends Controller
{
    public function index(): View
    {
        $nextEvent = Event::published()
            ->upcoming()
            ->first();

        $stats = [
            'events' => Event::published()->count(),
            'speakers' => Speaker::count(),
            'participants' => (int) Registration::where('status', '!=', 'cancelled')
                ->sum('participants_count'),
            'subscribers' => Subscriber::active()->count(),
        ];

        $speakers = Speaker::withCount('events')
            ->orderBy('sort_order')
            ->limit(4)
            ->get();

        $ticketTypes = TicketType::active()->get();

        $latestPosts = Post::published()->limit(3)->get();

        $programme = ScheduleController::groupByDay(
            EventSession::with(['event.category', 'speaker'])
                ->whereHas('event', function (Builder $query) {
                    $query->published()->upcoming();
                })
                ->orderBy('starts_at')
                ->limit(12)
                ->get()
        );

        return view('home.index', compact(
            'nextEvent',
            'stats',
            'speakers',
            'ticketTypes',
            'latestPosts',
            'programme'
        ));
    }

    public function about(): View
    {
        $stats = [
            'events' => Event::published()->count(),
            'speakers' => Speaker::count(),
            'participants' => (int) Registration::where('status', '!=', 'cancelled')
                ->sum('participants_count'),
            'years' => max(1, (int) now()->year - 2015),
        ];

        $featuredEvents = Event::published()
            ->upcoming()
            ->with('category')
            ->limit(4)
            ->get();

        return view('pages.about', compact('stats', 'featuredEvents'));
    }
}
