@extends('layouts.admin')

@section('title', 'Demandes Organisateurs - Administration IIT Events')
@section('page_title', 'Demandes Organisateurs')
@section('page_subtitle', 'Validation des comptes organisateurs')

@section('content')
    @php
        $filters = [
            'pending' => 'En attente',
            'approved' => 'Acceptées',
            'rejected' => 'Refusées',
            'all' => 'Toutes',
        ];
    @endphp

    <div class="admin-page-head">
        <div>
            <h2>Demandes Organisateurs</h2>
            <p>Consultez et traitez les demandes de création de compte organisateur.</p>
        </div>

        <a href="{{ route('admin.dashboard') }}" class="iit-btn-outline">
            <i class="fa fa-arrow-left"></i> Tableau de bord
        </a>
    </div>

    <div class="admin-stat-grid">
        <div class="admin-stat">
            <div class="admin-stat-icon" style="background:#fff7e6;color:#b7791f;"><i class="fa fa-hourglass-half"></i></div>
            <div><strong>{{ $counts['pending'] }}</strong><span>En attente</span></div>
        </div>
        <div class="admin-stat">
            <div class="admin-stat-icon" style="background:#e8f5f2;color:#1b7f72;"><i class="fa fa-check-circle"></i></div>
            <div><strong>{{ $counts['approved'] }}</strong><span>Acceptées</span></div>
        </div>
        <div class="admin-stat">
            <div class="admin-stat-icon" style="background:#fdeeee;color:#b3261e;"><i class="fa fa-times-circle"></i></div>
            <div><strong>{{ $counts['rejected'] }}</strong><span>Refusées</span></div>
        </div>
        <div class="admin-stat">
            <div class="admin-stat-icon"><i class="fa fa-users"></i></div>
            <div><strong>{{ $counts['all'] }}</strong><span>Total</span></div>
        </div>
    </div>

    <div class="admin-card">
        <div class="admin-tabs">
            @foreach ($filters as $value => $label)
                <a href="{{ route('admin.organizer-requests.index', array_filter(['status' => $value, 'q' => request('q')])) }}"
                    class="{{ $status === $value ? 'active' : '' }}">
                    {{ $label }}
                    <span class="admin-nav-count">{{ $counts[$value] }}</span>
                </a>
            @endforeach
        </div>

        <form action="{{ route('admin.organizer-requests.index') }}" method="GET" class="admin-toolbar"
            style="margin-bottom:20px;">
            <input type="hidden" name="status" value="{{ $status }}">

            <div class="form-group">
                <label for="q" class="iit-small">Rechercher</label>
                <input type="text" id="q" name="q" class="form-control" value="{{ request('q') }}"
                    placeholder="Nom, prénom ou e-mail...">
            </div>

            <button type="submit" class="primary-btn"><i class="fa fa-search"></i> Rechercher</button>

            @if (request()->filled('q'))
                <a href="{{ route('admin.organizer-requests.index', ['status' => $status]) }}"
                    class="iit-btn-outline">Réinitialiser</a>
            @endif
        </form>

        @if ($requests->isEmpty())
            <div class="admin-empty">
                <i class="fa fa-user-plus"></i>
                <p>Aucune demande {{ $status === 'all' ? '' : strtolower($filters[$status]) }} pour le moment.</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="table admin-table">
                    <thead>
                        <tr>
                            <th>Demandeur</th>
                            <th>Coordonnées</th>
                            <th>Département / Spécialité</th>
                            <th>Motif de la demande</th>
                            <th>Types d'événements</th>
                            <th>Date</th>
                            <th>Statut</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($requests as $organizerRequest)
                            <tr>
                                <td>
                                    <strong>{{ $organizerRequest->user?->nom_complet ?? 'Utilisateur supprimé' }}</strong>
                                    <div class="iit-small iit-muted">{{ $organizerRequest->user?->email ?? '—' }}</div>
                                </td>
                                <td>
                                    <div class="iit-small">
                                        <i class="fa fa-phone"></i>
                                        {{ $organizerRequest->user?->telephone ?: '—' }}
                                    </div>
                                    @if ($organizerRequest->user?->adresse)
                                        <div class="iit-small iit-muted">{{ $organizerRequest->user->adresse }}</div>
                                    @endif
                                </td>
                                <td>{{ $organizerRequest->department }}</td>
                                <td>
                                    <div class="organizer-request-motivation">{{ $organizerRequest->motivation }}</div>
                                </td>
                                <td>
                                    @forelse ($organizerRequest->event_types_labels as $label)
                                        <span class="admin-chip">{{ $label }}</span>
                                    @empty
                                        <span class="iit-small iit-muted">—</span>
                                    @endforelse
                                </td>
                                <td>
                                    <div>{{ $organizerRequest->created_at?->format('d/m/Y') }}</div>
                                    <div class="iit-small iit-muted">{{ $organizerRequest->created_at?->format('H:i') }}</div>
                                </td>
                                <td>
                                    <span class="admin-badge"
                                        style="background: {{ $organizerRequest->status_color }};">
                                        {{ $organizerRequest->status_label }}
                                    </span>
                                </td>
                                <td>
                                    <div class="admin-actions justify-content-end">
                                        @include('admin.organizer-requests._actions', [
                                            'organizerRequest' => $organizerRequest,
                                        ])
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="iit-pagination">{{ $requests->links() }}</div>
        @endif
    </div>
@endsection
