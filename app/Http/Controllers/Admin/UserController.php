<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\HandlesImageUploads;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UserRequest;
use App\Models\Compte;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    use HandlesImageUploads;

    /**
     * Liste des comptes.
     */
    public function index(Request $request): View
    {
        $users = User::with('compte')
            ->withCount('inscriptions')
            ->when($request->filled('q'), function ($query) use ($request) {
                $search = $request->input('q');
                $query->where(fn ($query) => $query
                    ->where('name', 'like', "%{$search}%")
                    ->orWhere('prenom', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%"));
            })
            ->when($request->filled('role'), fn ($query) => $query->where('role', $request->input('role')))
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        $roleCounts = User::query()
            ->selectRaw('role, COUNT(*) as aggregate')
            ->groupBy('role')
            ->pluck('aggregate', 'role');

        $counts = ['all' => (int) $roleCounts->sum()];

        foreach (array_keys(User::ROLES) as $role) {
            $counts[$role] = (int) ($roleCounts[$role] ?? 0);
        }

        return view('admin.users.index', compact('users', 'counts'));
    }

    /**
     * Nouvel utilisateur.
     */
    public function create(): View
    {
        return view('admin.users.create', [
            'user' => new User(['role' => 'participant', 'is_active' => true]),
        ]);
    }

    /**
     * Crée un utilisateur.
     */
    public function store(UserRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['photo'] = $this->saveImage($request->file('photo_file'), 'users');
        // Le mot de passe est chiffré automatiquement.
        $data['is_admin'] = $data['role'] === 'administrateur' || $data['is_admin'];

        $user = User::create($data);

        // Crée le compte associé.
        Compte::create([
            'user_id' => $user->id,
            'profil' => $user->role_label,
            'date_creation' => now()->toDateString(),
            'etat' => $user->is_active ? 'actif' : 'desactive',
        ]);

        return to_route('admin.users.index')
            ->with('success', 'Utilisateur '.$user->nom_complet.' créé.');
    }

    /**
     * Modifie un utilisateur.
     */
    public function edit(User $user): View
    {
        return view('admin.users.edit', compact('user'));
    }

    /**
     * Enregistre l'utilisateur.
     */
    public function update(UserRequest $request, User $user): RedirectResponse
    {
        $data = $request->validated();

        if ($request->boolean('remove_photo')) {
            $this->deleteImage($user->photo);
            $data['photo'] = null;
        } else {
            $data['photo'] = $this->saveImage($request->file('photo_file'), 'users', $user->photo);
        }

        if (empty($data['password'])) {
            unset($data['password']);
        }

        $data['is_admin'] = $data['role'] === 'administrateur' || $data['is_admin'];

        // Un administrateur garde ses droits.
        if ($user->id === $request->user()->id) {
            $data['is_admin'] = true;
            $data['is_active'] = true;
            $data['role'] = 'administrateur';
        }

        $user->update($data);

        $user->compte()->updateOrCreate(
            ['user_id' => $user->id],
            [
                'profil' => $user->role_label,
                'date_creation' => $user->compte?->date_creation ?? now()->toDateString(),
                'etat' => $user->is_active ? 'actif' : 'desactive',
            ],
        );

        return to_route('admin.users.index')
            ->with('success', 'Utilisateur '.$user->nom_complet.' mis à jour.');
    }

    /**
     * Active ou désactive un compte.
     */
    public function toggle(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'Vous ne pouvez pas désactiver votre compte.');
        }

        $user->update(['is_active' => ! $user->is_active]);
        $user->compte()->update(['etat' => $user->is_active ? 'actif' : 'desactive']);

        return back()->with('success', 'Compte de '.$user->nom_complet.' '.($user->is_active ? 'réactivé' : 'désactivé').'.');
    }

    /**
     * Supprime un utilisateur.
     */
    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'Vous ne pouvez pas supprimer votre compte.');
        }

        $this->deleteImage($user->photo);
        $user->delete();

        return to_route('admin.users.index')
            ->with('success', 'Utilisateur supprimé.');
    }
}
