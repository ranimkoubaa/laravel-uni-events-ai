<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Registration;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RegistrationController extends Controller
{
    /**
     * Liste des inscriptions.
     */
    public function index(Request $request): View
    {
        $registrations = $this->filteredQuery($request)
            ->with(['event', 'ticketType'])
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $events = Event::managedBy($request->user())->orderByDesc('start_date')->get();

        $scoped = Registration::query()->visibleTo($request->user());

        $counts = [
            'all' => (clone $scoped)->count(),
            'pending' => (clone $scoped)->where('status', 'pending')->count(),
            'confirmed' => (clone $scoped)->where('status', 'confirmed')->count(),
            'cancelled' => (clone $scoped)->where('status', 'cancelled')->count(),
        ];

        return view('admin.registrations.index', compact('registrations', 'events', 'counts'));
    }

    /**
     * Détail d'une inscription.
     */
    public function show(Registration $registration): View
    {
        $this->abortUnlessManaged($registration);

        $registration->load(['event.category', 'event.salle', 'ticketType', 'participant', 'badge', 'certificat']);

        return view('admin.registrations.show', compact('registration'));
    }

    /**
     * Contrôle d'entrée manuel.
     */
    public function checkIn(Registration $registration): RedirectResponse
    {
        $this->abortUnlessManaged($registration);

        if ($registration->status === 'cancelled') {
            return back()->with('error', 'Inscription annulée.');
        }

        $registration->update([
            'checked_in_at' => $registration->checked_in_at ? null : now(),
        ]);

        return back()->with(
            'success',
            $registration->checked_in_at
                ? 'Entrée validée pour '.$registration->full_name.'.'
                : 'Entrée annulée pour '.$registration->full_name.'.'
        );
    }

    /**
     * Modifie une inscription.
     */
    public function update(Request $request, Registration $registration): RedirectResponse
    {
        $this->abortUnlessManaged($registration);

        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(Registration::STATUSES))],
            'payment_status' => ['required', Rule::in(array_keys(Registration::PAYMENT_STATUSES))],
        ], [], [
            'status' => 'statut',
            'payment_status' => 'statut de paiement',
        ]);

        $registration->update($data);

        return back()->with('success', 'Inscription '.$registration->reference.' mise à jour.');
    }

    /**
     * Supprime une inscription.
     */
    public function destroy(Registration $registration): RedirectResponse
    {
        $this->abortUnlessManaged($registration);

        $registration->delete();

        return to_route('admin.registrations.index')
            ->with('success', 'Inscription supprimée.');
    }

    protected function filteredQuery(Request $request)
    {
        return Registration::query()
            ->visibleTo($request->user())
            ->when($request->filled('q'), function ($query) use ($request) {
                $search = $request->input('q');
                $query->where(fn ($query) => $query
                    ->where('reference', 'like', "%{$search}%")
                    ->orWhere('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%"));
            })
            ->when($request->filled('event'), fn ($query) => $query->where('event_id', $request->input('event')))
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->input('status')));
    }

    protected function abortUnlessManaged(Registration $registration): void
    {
        abort_unless($registration->isManagedBy(auth()->user()), 403, 'Accès refusé.');
    }
}
