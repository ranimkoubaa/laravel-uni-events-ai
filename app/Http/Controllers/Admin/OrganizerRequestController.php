<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OrganizerRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class OrganizerRequestController extends Controller
{
    /**
     * Liste des demandes Organisateur.
     */
    public function index(Request $request): View
    {
        $status = (string) $request->input('status', OrganizerRequest::STATUS_PENDING);

        if (! in_array($status, [...array_keys(OrganizerRequest::STATUSES), 'all'], true)) {
            $status = OrganizerRequest::STATUS_PENDING;
        }

        $requests = OrganizerRequest::query()
            ->with(['user', 'reviewer'])
            ->when($status !== 'all', fn ($query) => $query->where('status', $status))
            ->when($request->filled('q'), function ($query) use ($request) {
                $search = $request->input('q');

                $query->whereHas('user', fn ($query) => $query
                    ->where('name', 'like', "%{$search}%")
                    ->orWhere('prenom', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%"));
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $statusCounts = OrganizerRequest::query()
            ->selectRaw('status, COUNT(*) as aggregate')
            ->groupBy('status')
            ->pluck('aggregate', 'status');

        $counts = ['all' => 0];

        foreach (array_keys(OrganizerRequest::STATUSES) as $status) {
            $counts[$status] = (int) ($statusCounts[$status] ?? 0);
            $counts['all'] += $counts[$status];
        }

        return view('admin.organizer-requests.index', compact('requests', 'counts', 'status'));
    }

    /**
     * Accepte une demande et donne le rôle Organisateur.
     */
    public function approve(Request $request, OrganizerRequest $organizerRequest): RedirectResponse
    {
        if (! $organizerRequest->isPending()) {
            return back()->with('error', 'Cette demande a déjà été traitée.');
        }

        $reviewer = $request->user();

        DB::transaction(function () use ($organizerRequest, $reviewer) {
            $organizerRequest->update([
                'status' => OrganizerRequest::STATUS_APPROVED,
                'reviewed_by' => $reviewer->id,
                'reviewed_at' => now(),
            ]);

            $user = $organizerRequest->user;

            $user->update([
                'role' => 'organisateur',
                'is_active' => true,
            ]);

            $user->compte()->updateOrCreate(
                ['user_id' => $user->id],
                [
                    'profil' => 'Organisateur',
                    'date_creation' => $user->compte?->date_creation ?? now()->toDateString(),
                    'etat' => 'actif',
                ],
            );
        });

        return back()->with(
            'success',
            'Demande de '.$organizerRequest->user->nom_complet.' acceptée. Le compte Organisateur est actif.',
        );
    }

    /**
     * Refuse une demande sans donner le rôle Organisateur.
     */
    public function reject(Request $request, OrganizerRequest $organizerRequest): RedirectResponse
    {
        if (! $organizerRequest->isPending()) {
            return back()->with('error', 'Cette demande a déjà été traitée.');
        }

        $reviewer = $request->user();

        DB::transaction(function () use ($organizerRequest, $reviewer) {
            $organizerRequest->update([
                'status' => OrganizerRequest::STATUS_REJECTED,
                'reviewed_by' => $reviewer->id,
                'reviewed_at' => now(),
            ]);

            $user = $organizerRequest->user;

            // Une demande refusée ne doit jamais ouvrir l'espace Organisateur.
            if (! $user->isAdmin()) {
                if ($user->role === 'organisateur') {
                    $user->update(['role' => 'participant']);
                }

                $user->compte()->updateOrCreate(
                    ['user_id' => $user->id],
                    [
                        'profil' => 'Participant',
                        'date_creation' => $user->compte?->date_creation ?? now()->toDateString(),
                        'etat' => $user->is_active ? 'actif' : 'desactive',
                    ],
                );
            }
        });

        return back()->with(
            'success',
            'Demande de '.$organizerRequest->user->nom_complet.' refusée. Le compte reste Participant.',
        );
    }
}
