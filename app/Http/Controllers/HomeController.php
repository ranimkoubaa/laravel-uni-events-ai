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
use Illuminate\Support\Facades\Cache;

class HomeController extends Controller
{
    public function index(): View
    {
        $nextEvent = Event::published()
            ->upcoming()
            ->first();

        $stats = $this->publicStats();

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
        $stats = $this->publicStats();
        $stats['years'] = max(1, (int) now()->year - 2015);
        unset($stats['subscribers']);

        $featuredEvents = Event::published()
            ->upcoming()
            ->with('category')
            ->limit(4)
            ->get();

        return view('pages.about', compact('stats', 'featuredEvents'));
    }

    /**
     * Compteurs publics mis en cache pour éviter des requêtes à chaque visite.
     *
     * @return array{events: int, speakers: int, participants: int, subscribers: int}
     */
    protected function publicStats(): array
    {
        return Cache::remember('home.public_stats', now()->addMinutes(5), fn (): array => [
            'events' => Event::published()->count(),
            'speakers' => Speaker::count(),
            'participants' => (int) Registration::where('status', '!=', 'cancelled')
                ->sum('participants_count'),
            'subscribers' => Subscriber::active()->count(),
        ]);
    }
}
