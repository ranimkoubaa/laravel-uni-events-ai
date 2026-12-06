<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Badge;
use App\Models\Registration;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BadgeController extends Controller
{
    /**
     * Liste des badges.
     */
    public function index(Request $request): View
    {
        $badges = Badge::with(['registration.event'])
            ->whereHas('registration.event', fn ($query) => $query->managedBy($request->user()))
            ->when($request->filled('q'), function ($query) use ($request) {
                $search = $request->input('q');
                $query->where(fn ($query) => $query
                    ->where('nom', 'like', "%{$search}%")
                    ->orWhere('qr_code', 'like', "%{$search}%"));
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $registrationStats = Registration::query()
            ->visibleTo($request->user())
            ->selectRaw(
                "SUM(CASE WHEN checked_in_at IS NOT NULL THEN 1 ELSE 0 END) as checked_in,
                 SUM(CASE WHEN status = 'confirmed' THEN 1 ELSE 0 END) as confirmed",
            )
            ->first();

        $stats = [
            'total' => Badge::whereHas('registration.event', fn ($query) => $query->managedBy($request->user()))->count(),
            'checked_in' => (int) ($registrationStats->checked_in ?? 0),
            'confirmed' => (int) ($registrationStats->confirmed ?? 0),
        ];

        return view('admin.badges.index', compact('badges', 'stats'));
    }

    /**
     * Crée un badge.
     */
    public function generer(Registration $registration): RedirectResponse
    {
        $this->abortUnlessManaged($registration);

        if ($registration->status !== 'confirmed') {
            return back()->with('error', 'Badge réservé aux inscriptions confirmées.');
        }

        Badge::genererPour($registration);

        return to_route('registrations.badge', $registration)
            ->with('success', 'Badge de '.$registration->full_name.' généré.');
    }

    public function scanForm(): View
    {
        return view('admin.badges.scan');
    }

    /**
     * Contrôle l'entrée.
     */
    public function scan(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:64'],
        ], [], ['code' => 'code QR']);

        $badge = Badge::trouverParCode(trim($data['code']));

        if (! $badge) {
            return back()
                ->withInput()
                ->with('error', 'Code QR inconnu.');
        }

        $registration = $badge->registration;

        if (! $registration->isManagedBy($request->user())) {
            return back()->with('error', 'Badge d\'un autre événement.');
        }

        if ($registration->status === 'cancelled') {
            return back()->with('error', 'Inscription annulée.');
        }

        if ($registration->checked_in_at) {
            return back()->with('success', 'Déjà validé pour '.$registration->full_name.' à '.$registration->checked_in_at->format('H:i').'.');
        }

        $registration->update(['checked_in_at' => now()]);

        return back()->with('success', 'Entrée validée : '.$registration->full_name.' ('.$badge->qr_code.').');
    }

    /**
     * Supprime un badge.
     */
    public function destroy(Badge $badge): RedirectResponse
    {
        $this->abortUnlessManaged($badge->registration);

        $badge->delete();

        return to_route('admin.badges.index')->with('success', 'Badge supprimé.');
    }

    protected function abortUnlessManaged(Registration $registration): void
    {
        abort_unless($registration->isManagedBy(auth()->user()), 403, 'Accès refusé.');
    }
}
