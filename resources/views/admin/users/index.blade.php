@extends('layouts.admin')

@section('title', 'Utilisateurs - Administration IIT Events')
@section('page_title', 'Utilisateurs')

@section('content')
    <div class="admin-page-head">
        <div>
            <h2>Utilisateurs</h2>
            <p>{{ $users->total() }} comptes enregistrés.</p>
        </div>
        <a href="{{ route('admin.users.create') }}" class="primary-btn">
            <i class="fa fa-user-plus"></i> Nouvel utilisateur
        </a>
    </div>

    <div class="admin-stat-grid">
        <div class="admin-stat">
            <div class="admin-stat-icon"><i class="fa fa-users"></i></div>
            <div><strong>{{ $counts['all'] }}</strong><span>Tous</span></div>
        </div>
        <div class="admin-stat">
            <div class="admin-stat-icon" style="background:#3457a6;"><i class="fa fa-user-shield"></i></div>
            <div><strong>{{ $counts['administrateur'] }}</strong><span>Administrateurs</span></div>
        </div>
        <div class="admin-stat">
            <div class="admin-stat-icon" style="background:#176b7a;"><i class="fa fa-briefcase"></i></div>
            <div><strong>{{ $counts['organisateur'] }}</strong><span>Organisateurs</span></div>
        </div>
        <div class="admin-stat">
            <div class="admin-stat-icon" style="background:#1b7f72;"><i class="fa fa-user-graduate"></i></div>
            <div><strong>{{ $counts['participant'] }}</strong><span>Participants</span></div>
        </div>
    </div>

    <div class="admin-card">
        <form action="{{ route('admin.users.index') }}" method="GET" class="admin-toolbar" style="margin-bottom:20px;">
            <div class="form-group">
                <label for="q" class="iit-small">Rechercher</label>
                <input type="text" id="q" name="q" class="form-control"
                    value="{{ request('q') }}" placeholder="Nom, prénom ou e-mail...">
            </div>

            <div class="form-group">
                <label for="role" class="iit-small">Rôle</label>
                <select name="role" id="role" class="form-control">
                    <option value="">Tous les rôles</option>
                    @foreach (\App\Models\User::ROLES as $value => $label)
                        <option value="{{ $value }}" {{ request('role') === $value ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="primary-btn"><i class="fa fa-search"></i> Filtrer</button>

            @if (request()->filled('q') || request()->filled('role'))
                <a href="{{ route('admin.users.index') }}" class="iit-btn-outline">Réinitialiser</a>
            @endif
        </form>

        @if ($users->isEmpty())
            <div class="admin-empty">
                <i class="fa fa-users"></i>
                <p>Aucun utilisateur trouvé.</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="table admin-table">
                    <thead>
                        <tr>
                            <th>Utilisateur</th>
                            <th>Rôle</th>
                            <th>Compte</th>
                            <th>Inscriptions</th>
                            <th>État</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $user)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center" style="gap:10px;">
                                        <img src="{{ $user->photo_url }}" alt="{{ $user->nom_complet }}" class="avatar">
                                        <div>
                                            <strong>{{ $user->nom_complet }}</strong>
                                            <div class="iit-small iit-muted">{{ $user->email }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="admin-badge" style="background: {{ $user->role === 'administrateur' ? '#3457a6' : ($user->role === 'organisateur' ? '#176b7a' : '#1b7f72') }};">
                                        {{ $user->role_label }}
                                    </span>
                                </td>
                                <td>
                                    @if ($user->compte)
                                        <span class="iit-small">{{ $user->compte->etat_label }}</span>
                                    @else
                                        <span class="iit-small iit-muted">—</span>
                                    @endif
                                </td>
                                <td>{{ $user->inscriptions_count }}</td>
                                <td>
                                    @if ($user->is_active)
                                        <span class="admin-badge" style="background:#1b7f72;">Actif</span>
                                    @else
                                        <span class="admin-badge" style="background:#adb5bd;">Désactivé</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="admin-actions justify-content-end">
                                        <a href="{{ route('admin.users.edit', $user) }}" class="admin-icon-btn" title="Modifier">
                                            <i class="fa fa-pencil"></i>
                                        </a>
                                        @if ($user->id !== auth()->id())
                                            <form action="{{ route('admin.users.toggle', $user) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="admin-icon-btn" title="{{ $user->is_active ? 'Désactiver' : 'Réactiver' }}">
                                                    <i class="fa {{ $user->is_active ? 'fa-toggle-on' : 'fa-toggle-off' }}"></i>
                                                </button>
                                            </form>
                                            <form action="{{ route('admin.users.destroy', $user) }}" method="POST"
                                                data-confirm="Supprimer définitivement le compte de {{ $user->nom_complet }} ?">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="admin-icon-btn danger" title="Supprimer">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="iit-pagination">{{ $users->links() }}</div>
        @endif
    </div>
@endsection
