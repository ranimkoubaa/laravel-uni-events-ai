<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Badge;
use App\Models\Certificat;
use App\Models\Event;
use App\Models\Registration;
use App\Models\Salle;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();
        $events = Event::query()->managedBy($user);
        $registrations = Registration::query()->visibleTo($user);

        $stats = [
            'events' => (clone $events)->count(),
            'upcoming_events' => (clone $events)->published()->upcoming()->count(),
            'registrations' => (clone $registrations)->active()->count(),
            'participants' => (int) (clone $registrations)->active()->sum('participants_count'),
            'pending_registrations' => (clone $registrations)->where('status', 'pending')->count(),
            'checked_in' => (clone $registrations)->whereNotNull('checked_in_at')->count(),
            'badges' => Badge::whereHas('registration.event', fn ($query) => $query->managedBy($user))->count(),
            'certificats' => Certificat::whereHas('registration.event', fn ($query) => $query->managedBy($user))->count(),
            'users' => $user->isAdmin() ? User::count() : null,
            'salles' => $user->isAdmin() ? Salle::count() : null,
        ];

        $nextEvents = (clone $events)
            ->with('category')
            ->withCount(['registrations' => fn ($query) => $query->active()])
            ->upcoming()
            ->take(5)
            ->get();

        $latestRegistrations = (clone $registrations)
            ->with(['event', 'ticketType'])
            ->latest()
            ->take(6)
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'nextEvents',
            'latestRegistrations',
        ));
    }
}
