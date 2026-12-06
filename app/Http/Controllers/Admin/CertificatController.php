<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Certificat;
use App\Models\Registration;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CertificatController extends Controller
{
    /**
     * Liste des certificats.
     */
    public function index(Request $request): View
    {
        $certificats = Certificat::with(['registration.event'])
            ->whereHas('registration.event', fn ($query) => $query->managedBy($request->user()))
            ->when($request->filled('q'), function ($query) use ($request) {
                $search = $request->input('q');
                $query->where(fn ($query) => $query
                    ->where('titre', 'like', "%{$search}%")
                    ->orWhereHas('registration', fn ($query) => $query
                        ->where('first_name', 'like', "%{$search}%")
                        ->orWhere('last_name', 'like', "%{$search}%")));
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $stats = [
            'total' => Certificat::whereHas('registration.event', fn ($query) => $query->managedBy($request->user()))->count(),
            'eligible' => Registration::query()
                ->visibleTo($request->user())
                ->where('status', 'confirmed')
                ->whereNotNull('checked_in_at')
                ->count(),
        ];

        return view('admin.certificats.index', compact('certificats', 'stats'));
    }

    /**
     * Crée un certificat.
     */
    public function generer(Registration $registration): RedirectResponse
    {
        $this->abortUnlessManaged($registration);

        if (! $registration->canGetCertificate()) {
            return back()->with('error', 'Certificat disponible uniquement après confirmation de la présence.');
        }

        Certificat::genererPour($registration);

        return to_route('registrations.certificat', $registration)
            ->with('success', 'Certificat de '.$registration->full_name.' généré.');
    }

    /**
     * Supprime un certificat.
     */
    public function destroy(Certificat $certificat): RedirectResponse
    {
        $this->abortUnlessManaged($certificat->registration);

        $certificat->delete();

        return to_route('admin.certificats.index')->with('success', 'Certificat supprimé.');
    }

    protected function abortUnlessManaged(Registration $registration): void
    {
        abort_unless($registration->isManagedBy(auth()->user()), 403, 'Accès refusé.');
    }
}
