<?php

namespace App\Http\Controllers;

use App\Models\Compte;
use App\Models\OrganizerRequest;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AccountController extends Controller
{
    /**
     * Connexion.
     */
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return $this->redirectToSpace(Auth::user());
        }

        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [], [
            'email' => 'adresse e-mail',
            'password' => 'mot de passe',
        ]);

        $credentials['is_active'] = true;

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            throw ValidationException::withMessages([
                'email' => 'Identifiants incorrects.',
            ]);
        }

        $request->session()->regenerate();

        return redirect()
            ->intended($this->redirectToSpace(Auth::user())->getTargetUrl())
            ->with('success', 'Bienvenue '.Auth::user()->nom_complet.'.');
    }

    /**
     * Inscription.
     */
    public function showRegister(): View|RedirectResponse
    {
        if (Auth::check()) {
            return $this->redirectToSpace(Auth::user());
        }

        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        // Le type de compte est un choix d'inscription, jamais un rôle accordé directement.
        $request->merge([
            'account_type' => $request->input('account_type', 'participant'),
        ]);

        $data = $request->validate([
            'account_type' => ['required', Rule::in(['participant', 'organisateur'])],
            'name' => ['required', 'string', 'max:100'],
            'prenom' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'telephone' => ['nullable', 'required_if:account_type,organisateur', 'string', 'max:30'],
            'department' => ['nullable', 'required_if:account_type,organisateur', 'string', 'max:150'],
            'motivation' => ['nullable', 'required_if:account_type,organisateur', 'string', 'min:20', 'max:2000'],
            'event_types' => ['nullable', 'required_if:account_type,organisateur', 'array', 'min:1'],
            'event_types.*' => ['string', Rule::in(array_keys(OrganizerRequest::EVENT_TYPES))],
        ], [], [
            'account_type' => 'type de compte',
            'name' => 'nom',
            'prenom' => 'prénom',
            'email' => 'adresse e-mail',
            'password' => 'mot de passe',
            'telephone' => 'téléphone',
            'department' => 'département / spécialité',
            'motivation' => 'motif de la demande',
            'event_types' => 'types d\'événements',
            'event_types.*' => 'type d\'événement',
        ]);

        $isOrganizerRequest = $data['account_type'] === 'organisateur';

        $user = DB::transaction(function () use ($data, $isOrganizerRequest) {
            $user = User::create([
                'name' => $data['name'],
                'prenom' => $data['prenom'],
                'email' => strtolower($data['email']),
                'password' => $data['password'],
                'telephone' => $isOrganizerRequest ? $data['telephone'] : null,
                // Un demandeur Organisateur reste Participant jusqu'à validation.
                'role' => 'participant',
                'is_admin' => false,
                'is_active' => true,
            ]);

            Compte::create([
                'user_id' => $user->id,
                'profil' => $isOrganizerRequest ? 'Organisateur (en attente)' : 'Participant',
                'date_creation' => now(),
                'etat' => 'actif',
            ]);

            if ($isOrganizerRequest) {
                OrganizerRequest::create([
                    'user_id' => $user->id,
                    'department' => $data['department'],
                    'motivation' => $data['motivation'],
                    'event_types' => array_values($data['event_types']),
                    'status' => OrganizerRequest::STATUS_PENDING,
                ]);
            }

            return $user;
        });

        if ($isOrganizerRequest) {
            // Aucune connexion ni permission Organisateur avant validation par l'administrateur.
            return redirect()
                ->route('login')
                ->with('success', 'Votre demande Organisateur a bien été envoyée. Elle est en attente de validation par l\'administrateur.')
                ->with('organizer_request_submitted', true)
                ->with('organizer_request_email', $user->email);
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()
            ->route('participant.dashboard')
            ->with('success', 'Compte créé.');
    }

    /**
     * Espace participant.
     */
    public function dashboard(): View|RedirectResponse
    {
        $user = Auth::user();

        if ($user->isAdmin() || $user->isOrganizer()) {
            return redirect()->route('admin.dashboard');
        }

        $registrations = Registration::forParticipant($user)
            ->with(['event', 'ticketType', 'badge', 'certificat'])
            ->latest()
            ->get();

        $organizerRequest = $user->organizerRequest;

        return view('account.dashboard', compact('user', 'registrations', 'organizerRequest'));
    }

    public function profile(): View|RedirectResponse
    {
        $user = Auth::user();

        if ($user->isAdmin() || $user->isOrganizer()) {
            return redirect()->route('admin.dashboard');
        }

        return view('account.profile', compact('user'));
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'prenom' => ['nullable', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user->id)],
            'telephone' => ['required', 'string', 'max:30'],
            'date_naissance' => ['nullable', 'date', 'before:today'],
            'adresse' => ['nullable', 'string', 'max:255'],
        ], [], [
            'name' => 'nom',
            'prenom' => 'prénom',
            'email' => 'adresse e-mail',
            'telephone' => 'téléphone',
            'date_naissance' => 'date de naissance',
            'adresse' => 'adresse',
        ]);

        $user->update($data);

        return redirect()
            ->route('participant.profile')
            ->with('success', 'Profil mis à jour.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('home')
            ->with('success', 'Déconnecté.');
    }

    /**
     * Redirection selon le rôle.
     */
    protected function redirectToSpace(User $user): RedirectResponse
    {
        return ($user->isAdmin() || $user->isOrganizer())
            ? redirect()->route('admin.dashboard')
            : redirect()->route('participant.dashboard');
    }
}
