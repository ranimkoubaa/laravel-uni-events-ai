@extends('layouts.admin')

@section('title', 'Badges - Administration IIT Events')
@section('page_title', 'Badges')

@section('content')
    <div class="admin-page-head">
        <div>
            <h2>Badges</h2>
            <p>Un badge par inscription confirmée.</p>
        </div>
        <div class="d-flex" style="gap:8px;flex-wrap:wrap;">
            <a href="{{ route('admin.badges.scan') }}" class="primary-btn">
                <i class="fa fa-qrcode"></i> Scanner un badge
            </a>
            <a href="{{ route('admin.registrations.index', ['status' => 'confirmed']) }}" class="iit-btn-outline">
                <i class="fa fa-ticket"></i> Inscriptions confirmées
            </a>
        </div>
    </div>

    <div class="admin-stat-grid">
        <div class="admin-stat">
            <div class="admin-stat-icon"><i class="fa fa-qrcode"></i></div>
            <div><strong>{{ $stats['total'] }}</strong><span>Badges créés</span></div>
        </div>
        <div class="admin-stat">
            <div class="admin-stat-icon" style="background:#1b7f72;"><i class="fa fa-check"></i></div>
            <div><strong>{{ $stats['confirmed'] }}</strong><span>Inscriptions confirmées</span></div>
        </div>
        <div class="admin-stat">
            <div class="admin-stat-icon" style="background:#1e4b9a;"><i class="fa fa-sign-in"></i></div>
            <div><strong>{{ $stats['checked_in'] }}</strong><span>Entrées validées</span></div>
        </div>
    </div>

    <div class="admin-card">
        <form action="{{ route('admin.badges.index') }}" method="GET" class="admin-toolbar" style="margin-bottom:20px;">
            <div class="form-group">
                <label for="q" class="iit-small">Rechercher</label>
                <input type="text" id="q" name="q" class="form-control"
                    value="{{ request('q') }}" placeholder="Nom ou code du badge...">
            </div>

            <button type="submit" class="primary-btn"><i class="fa fa-search"></i> Filtrer</button>

            @if (request()->filled('q'))
                <a href="{{ route('admin.badges.index') }}" class="iit-btn-outline">Réinitialiser</a>
            @endif
        </form>

        @if ($badges->isEmpty())
            <div class="admin-empty">
                <i class="fa fa-qrcode"></i>
                <p>Aucun badge créé.</p>
                <p class="iit-small iit-muted">
                    Créez le badge depuis l'inscription confirmée.
                </p>
            </div>
        @else
            <div class="table-responsive">
                <table class="table admin-table">
                    <thead>
                        <tr>
                            <th>Participant</th>
                            <th>Code QR</th>
                            <th>Événement</th>
                            <th>Créé le</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($badges as $badge)
                            <tr>
                                <td>
                                    <strong>{{ $badge->nom }}</strong>
                                    <div class="iit-small iit-muted">
                                        {{ $badge->registration?->reference ?? '—' }}
                                    </div>
                                </td>
                                <td><code>{{ $badge->qr_code }}</code></td>
                                <td>{{ $badge->registration?->event?->title ?? '—' }}</td>
                                <td>{{ $badge->date_generation?->format('d/m/Y H:i') ?? '—' }}</td>
                                <td>
                                    <div class="admin-actions justify-content-end">
                                        @if ($badge->registration)
                                            <a href="{{ route('registrations.badge', $badge->registration) }}" target="_blank" rel="noopener"
                                                class="admin-icon-btn" title="Aperçu du badge">
                                                <i class="fa fa-print"></i>
                                            </a>
                                            <a href="{{ route('registrations.badge.pdf', $badge->registration) }}"
                                                class="admin-icon-btn" title="Télécharger le PDF">
                                                <i class="fa fa-file-pdf-o"></i>
                                            </a>
                                            <a href="{{ route('admin.registrations.show', $badge->registration) }}"
                                                class="admin-icon-btn" title="Voir l'inscription">
                                                <i class="fa fa-eye"></i>
                                            </a>
                                        @endif
                                        <form action="{{ route('admin.badges.destroy', $badge) }}" method="POST"
                                            data-confirm="Supprimer le badge de {{ $badge->nom }} ?">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="admin-icon-btn danger" title="Supprimer">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="iit-pagination">{{ $badges->links() }}</div>
        @endif
    </div>
@endsection
