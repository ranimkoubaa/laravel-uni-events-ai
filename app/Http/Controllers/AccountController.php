<?php

namespace App\Http\Controllers;

use App\Models\Compte;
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
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'prenom' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'telephone' => ['required', 'string', 'max:30'],
            'date_naissance' => ['nullable', 'date', 'before:today'],
            'adresse' => ['nullable', 'string', 'max:255'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [], [
            'name' => 'nom',
            'prenom' => 'prénom',
            'email' => 'adresse e-mail',
            'telephone' => 'téléphone',
            'date_naissance' => 'date de naissance',
            'adresse' => 'adresse',
            'password' => 'mot de passe',
        ]);

        $user = DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['name'],
                'prenom' => $data['prenom'],
                'email' => strtolower($data['email']),
                'password' => $data['password'],
                'telephone' => $data['telephone'],
                'date_naissance' => $data['date_naissance'] ?? null,
                'adresse' => $data['adresse'] ?? null,
                'role' => 'participant',
                'is_admin' => false,
                'is_active' => true,
            ]);

            Compte::create([
                'user_id' => $user->id,
                'profil' => 'Participant',
                'date_creation' => now(),
                'etat' => 'actif',
            ]);

            return $user;
        });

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

        return view('account.dashboard', compact('user', 'registrations'));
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
