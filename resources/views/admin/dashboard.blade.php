@extends('layouts.admin')

@section('title', 'Tableau de bord - Administration IIT Events')
@section('page_title', 'Tableau de bord')
@section('page_subtitle', 'L\'essentiel en un coup d\'œil')

@section('content')
    @php
        $utilisateur = auth()->user();
        $estAdmin = $utilisateur?->isAdmin() ?? false;
    @endphp

    <div class="admin-page-head">
        <div>
            <h2>Bonjour {{ $utilisateur?->prenom ?: $utilisateur?->name }} 👋</h2>
            <p>L'essentiel de vos événements.</p>
        </div>

        <div class="d-flex">
            <a href="{{ route('admin.events.create') }}" class="primary-btn">
                <i class="fa fa-plus"></i> Nouvel événement
            </a>
            <a href="{{ route('admin.badges.scan') }}" class="iit-btn-outline">
                <i class="fa fa-qrcode"></i> Scanner un badge
            </a>
        </div>
    </div>

    {{-- Statistiques principales --}}
    <div class="admin-stat-grid">
        <div class="admin-stat">
            <div class="admin-stat-icon"><i class="fa fa-calendar"></i></div>
            <div>
                <strong>{{ $stats['events'] }}</strong>
                <span>Événements</span>
            </div>
        </div>

        <div class="admin-stat">
            <div class="admin-stat-icon"><i class="fa fa-ticket"></i></div>
            <div>
                <strong>{{ $stats['registrations'] }}</strong>
                <span>Inscriptions</span>
            </div>
        </div>

        <div class="admin-stat">
            <div class="admin-stat-icon"><i class="fa fa-users"></i></div>
            <div>
                <strong>{{ $stats['participants'] }}</strong>
                <span>Participants</span>
            </div>
        </div>

        @if ($estAdmin)
            <div class="admin-stat">
                <div class="admin-stat-icon"><i class="fa fa-user-circle"></i></div>
                <div>
                    <strong>{{ $stats['users'] }}</strong>
                    <span>Utilisateurs</span>
                </div>
            </div>
        @else
            <div class="admin-stat">
                <div class="admin-stat-icon"><i class="fa fa-qrcode"></i></div>
                <div>
                    <strong>{{ $stats['badges'] }}</strong>
                    <span>Badges créés</span>
                </div>
            </div>
        @endif
    </div>

    @if ($estAdmin)
        <div class="admin-card">
            <div class="admin-card-title">
                <span>Demandes Organisateurs</span>
                <a href="{{ route('admin.organizer-requests.index') }}">
                    Tout afficher <i class="fa fa-arrow-right"></i>
                </a>
            </div>

            <div class="admin-tabs">
                <a href="{{ route('admin.organizer-requests.index', ['status' => 'pending']) }}" class="active">
                    En attente <span class="admin-nav-count">{{ $organizerRequestCounts['pending'] }}</span>
                </a>
                <a href="{{ route('admin.organizer-requests.index', ['status' => 'approved']) }}">
                    Acceptées <span class="admin-nav-count">{{ $organizerRequestCounts['approved'] }}</span>
                </a>
                <a href="{{ route('admin.organizer-requests.index', ['status' => 'rejected']) }}">
                    Refusées <span class="admin-nav-count">{{ $organizerRequestCounts['rejected'] }}</span>
                </a>
            </div>

            @if ($pendingOrganizerRequests->isEmpty())
                <div class="admin-empty">
                    <i class="fa fa-user-check"></i>
                    <p>Aucune demande Organisateur en attente.</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table admin-table">
                        <thead>
                            <tr>
                                <th>Demandeur</th>
                                <th>Coordonnées</th>
                                <th>Département / motif</th>
                                <th>Types d'événements</th>
                                <th>Date</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($pendingOrganizerRequests as $organizerRequest)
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
                                    </td>
                                    <td>
                                        <strong class="iit-small">{{ $organizerRequest->department }}</strong>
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
            @endif
        </div>
    @endif

    <div class="row">
        {{-- Prochains événements --}}
        <div class="col-lg-8">
            <div class="admin-card">
                <div class="admin-card-title">
                    <span>Prochains événements</span>
                    <a href="{{ route('admin.events.index') }}">Tout afficher <i class="fa fa-arrow-right"></i></a>
                </div>

                @if ($nextEvents->isEmpty())
                    <div class="admin-empty">
                        <i class="fa fa-calendar"></i>
                        <p>Aucun événement à venir.</p>
                        <a href="{{ route('admin.events.create') }}" class="primary-btn" style="margin-top:8px;">
                            <i class="fa fa-plus"></i> Créer un événement
                        </a>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table admin-table">
                            <thead>
                                <tr>
                                    <th>Événement</th>
                                    <th>Date</th>
                                    <th>Inscrits</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($nextEvents as $event)
                                    <tr>
                                        <td>
                                            <strong>{{ $event->title }}</strong>
                                            <div class="iit-small iit-muted">{{ $event->location }}</div>
                                        </td>
                                        <td>{{ $event->date_label }}</td>
                                        <td>
                                            {{ $event->registrations_count }} / {{ $event->capacity }}
                                        </td>
                                        <td>
                                            <div class="admin-actions justify-content-end">
                                                <a href="{{ route('admin.events.show', $event) }}" class="admin-icon-btn"
                                                    title="Consulter">
                                                    <i class="fa fa-eye"></i>
                                                </a>
                                                <a href="{{ route('admin.events.edit', $event) }}" class="admin-icon-btn"
                                                    title="Modifier">
                                                    <i class="fa fa-pencil"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            {{-- Dernières inscriptions --}}
            <div class="admin-card">
                <div class="admin-card-title">
                    <span>Dernières inscriptions</span>
                    <a href="{{ route('admin.registrations.index') }}">Tout afficher <i class="fa fa-arrow-right"></i></a>
                </div>

                @if ($latestRegistrations->isEmpty())
                    <div class="admin-empty">
                        <i class="fa fa-ticket"></i>
                        <p>Aucune inscription.</p>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table admin-table">
                            <thead>
                                <tr>
                                    <th>Participant</th>
                                    <th>Événement</th>
                                    <th>Statut</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($latestRegistrations as $registration)
                                    <tr>
                                        <td>
                                            <strong>{{ $registration->full_name }}</strong>
                                            <div class="iit-small iit-muted">{{ $registration->reference }}</div>
                                        </td>
                                        <td>{{ $registration->event?->title ?? '—' }}</td>
                                        <td>
                                            <span class="admin-badge"
                                                style="background: {{ $registration->status_color }};">
                                                {{ $registration->status_label }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="admin-actions justify-content-end">
                                                <a href="{{ route('admin.registrations.show', $registration) }}"
                                                    class="admin-icon-btn" title="Consulter">
                                                    <i class="fa fa-eye"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>

        {{-- Colonne latérale --}}
        <div class="col-lg-4">
            <div class="admin-card">
                <div class="admin-card-title">
                    <span>Activité</span>
                </div>

                <div class="iit-info-list">
                    <ul style="list-style:none;padding:0;margin:0;">
                        <li>
                            <i class="fa fa-hourglass-half"></i>
                            <span>
                                <strong>En attente</strong>
                                {{ $stats['pending_registrations'] }} inscriptions à confirmer
                            </span>
                        </li>
                        <li>
                            <i class="fa fa-check-circle"></i>
                            <span>
                                <strong>Présences</strong>
                                {{ $stats['checked_in'] }} entrées validées
                            </span>
                        </li>
                        <li>
                            <i class="fa fa-qrcode"></i>
                            <span>
                                <strong>Badges</strong>
                                {{ $stats['badges'] }} badges créés
                            </span>
                        </li>
                        <li>
                            <i class="fa fa-certificate"></i>
                            <span>
                                <strong>Certificats</strong>
                                {{ $stats['certificats'] }} certificats délivrés
                            </span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="admin-card">
                <div class="admin-card-title">
                    <span>Accès rapides</span>
                </div>

                <div class="d-grid" style="gap:8px;">
                    <a href="{{ route('admin.registrations.index', ['status' => 'pending']) }}"
                        class="iit-btn-outline" style="justify-content:flex-start;">
                        <i class="fa fa-hourglass-half"></i> Inscriptions en attente
                    </a>
                    <a href="{{ route('admin.certificats.index') }}" class="iit-btn-outline"
                        style="justify-content:flex-start;">
                        <i class="fa fa-certificate"></i> Gérer les certificats
                    </a>

                    @if ($estAdmin)
                        <a href="{{ route('admin.users.index') }}" class="iit-btn-outline"
                            style="justify-content:flex-start;">
                            <i class="fa fa-user-circle"></i> Gérer les utilisateurs
                        </a>
                    @endif
                </div>
            </div>

        </div>
    </div>
@endsection
