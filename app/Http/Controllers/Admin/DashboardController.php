<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Badge;
use App\Models\Certificat;
use App\Models\Event;
use App\Models\OrganizerRequest;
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

        // Agrégats consolidés : une requête par domaine au lieu d'une par compteur.
        $eventStats = (clone $events)->selectRaw(
            'COUNT(*) as total_events,
             SUM(CASE WHEN status = ? AND start_date >= ? THEN 1 ELSE 0 END) as upcoming_events',
            ['published', now()],
        )->first();

        $registrationStats = (clone $registrations)->selectRaw(
            "COUNT(*) as total_registrations,
             SUM(CASE WHEN status <> 'cancelled' THEN 1 ELSE 0 END) as active_registrations,
             SUM(CASE WHEN status <> 'cancelled' THEN participants_count ELSE 0 END) as participants,
             SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending_registrations,
             SUM(CASE WHEN checked_in_at IS NOT NULL THEN 1 ELSE 0 END) as checked_in",
        )->first();

        $stats = [
            'events' => (int) ($eventStats->total_events ?? 0),
            'upcoming_events' => (int) ($eventStats->upcoming_events ?? 0),
            'registrations' => (int) ($registrationStats->active_registrations ?? 0),
            'participants' => (int) ($registrationStats->participants ?? 0),
            'pending_registrations' => (int) ($registrationStats->pending_registrations ?? 0),
            'checked_in' => (int) ($registrationStats->checked_in ?? 0),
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

        $pendingOrganizerRequests = collect();
        $organizerRequestCounts = [
            'pending' => 0,
            'approved' => 0,
            'rejected' => 0,
            'all' => 0,
        ];

        if ($user->isAdmin()) {
            $pendingOrganizerRequests = OrganizerRequest::query()
                ->pending()
                ->with('user')
                ->latest()
                ->take(5)
                ->get();

            $organizerRequestCounts = [
                'pending' => OrganizerRequest::where('status', OrganizerRequest::STATUS_PENDING)->count(),
                'approved' => OrganizerRequest::where('status', OrganizerRequest::STATUS_APPROVED)->count(),
                'rejected' => OrganizerRequest::where('status', OrganizerRequest::STATUS_REJECTED)->count(),
                'all' => OrganizerRequest::count(),
            ];
        }

        return view('admin.dashboard', compact(
            'stats',
            'nextEvents',
            'latestRegistrations',
            'pendingOrganizerRequests',
            'organizerRequestCounts',
        ));
    }
}
