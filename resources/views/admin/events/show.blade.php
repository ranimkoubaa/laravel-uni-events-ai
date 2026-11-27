@extends('layouts.admin')

@section('title', $event->title.' - Administration IIT Events')
@section('page_title', 'Détail de l\'événement')

@section('content')
    <div class="admin-page-head">
        <div>
            <h2>{{ $event->title }}</h2>
            <p>
                {{ $event->date_label }} — {{ $event->location }}
                <span class="admin-badge ms-1" style="background: {{ $event->status_color }};">
                    {{ $event->status_label }}
                </span>
            </p>
        </div>
        <div class="d-flex" style="gap:8px;flex-wrap:wrap;">
            <a href="{{ route('events.show', $event) }}" target="_blank" rel="noopener" class="iit-btn-outline">
                <i class="fa fa-external-link"></i> Page publique
            </a>
            <a href="{{ route('admin.events.edit', $event) }}" class="primary-btn">
                <i class="fa fa-pencil"></i> Modifier
            </a>
            <a href="{{ route('admin.events.index') }}" class="iit-btn-outline">
                <i class="fa fa-arrow-left"></i> Retour
            </a>
        </div>
    </div>

    <div class="admin-stat-grid">
        <div class="admin-stat">
            <div class="admin-stat-icon"><i class="fa fa-users"></i></div>
            <div>
                <strong>{{ $event->registeredPeopleCount() }}</strong>
                <span>Participants</span>
            </div>
        </div>
        <div class="admin-stat">
            <div class="admin-stat-icon" style="background:#1b7f72;"><i class="fa fa-chair"></i></div>
            <div>
                <strong>{{ $event->remainingSeats() }}</strong>
                <span>Places restantes</span>
            </div>
        </div>
        <div class="admin-stat">
            <div class="admin-stat-icon" style="background:#1e4b9a;"><i class="fa fa-ticket"></i></div>
            <div>
                <strong>{{ $event->registrations->count() }}</strong>
                <span>Inscriptions</span>
            </div>
        </div>
        <div class="admin-stat">
            <div class="admin-stat-icon" style="background:#b7791f;"><i class="fa fa-qrcode"></i></div>
            <div>
                <strong>{{ $event->registrations->whereNotNull('checked_in_at')->count() }}</strong>
                <span>Entrées validées</span>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="admin-card">
                <div class="admin-card-title">Présentation</div>

                @if ($event->excerpt)
                    <p style="color:#465a75;">{{ $event->excerpt }}</p>
                @endif

                <div style="color:#233454;line-height:1.8;">
                    {!! nl2br(e($event->description)) !!}
                </div>

                @if ($event->image)
                    <img src="{{ $event->image_url }}" alt="{{ $event->title }}"
                        style="width:100%;max-height:320px;object-fit:cover;border-radius:10px;margin-top:18px;">
                @endif
            </div>

            <div class="admin-card">
                <div class="admin-card-title">
                    <span>Intervenants</span>
                </div>

                @forelse ($event->speakers as $speaker)
                    <div class="d-flex align-items-center" style="gap:12px;padding:10px 0;border-bottom:1px dashed #edf2f9;">
                        <img src="{{ $speaker->photo_url }}" alt="{{ $speaker->name }}" class="avatar" style="width:44px;height:44px;">
                        <div>
                            <strong>{{ $speaker->name }}</strong>
                            <div class="iit-small iit-muted">{{ $speaker->role }}{{ $speaker->organization ? ' — '.$speaker->organization : '' }}</div>
                        </div>
                    </div>
                @empty
                    <p class="iit-muted iit-small mb-0">Aucun intervenant.</p>
                @endforelse
            </div>

            <div class="admin-card">
                <div class="admin-card-title">
                    <span>Inscriptions ({{ $event->registrations->count() }})</span>
                    <a href="{{ route('admin.registrations.index', ['event' => $event->id]) }}" class="iit-link iit-small">Tout voir</a>
                </div>

                @if ($event->registrations->isEmpty())
                    <div class="admin-empty">
                        <i class="fa fa-ticket"></i>
                        Aucune inscription.
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table admin-table">
                            <thead>
                                <tr>
                                    <th>Référence</th>
                                    <th>Participant</th>
                                    <th>Statut</th>
                                    <th>Entrée</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($event->registrations as $registration)
                                    <tr>
                                        <td><strong>{{ $registration->reference }}</strong></td>
                                        <td>
                                            {{ $registration->full_name }}
                                            <div class="iit-small iit-muted">{{ $registration->email }}</div>
                                        </td>
                                        <td>
                                            <span class="admin-badge" style="background: {{ $registration->status_color }};">
                                                {{ $registration->status_label }}
                                            </span>
                                        </td>
                                        <td>
                                            @if ($registration->checked_in_at)
                                                <span class="admin-badge" style="background:#1b7f72;">Validée</span>
                                            @else
                                                <span class="admin-badge" style="background:#adb5bd;">Non</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="admin-actions justify-content-end">
                                                <a href="{{ route('admin.registrations.show', $registration) }}" class="admin-icon-btn" title="Détail">
                                                    <i class="fa fa-eye"></i>
                                                </a>
                                                <a href="{{ route('registrations.badge', $registration) }}" target="_blank" class="admin-icon-btn" title="Badge">
                                                    <i class="fa fa-qrcode"></i>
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

            <div class="admin-card">
                <div class="admin-card-title">
                    <span>Programme ({{ $event->sessions->count() }} sessions)</span>
                </div>

                @forelse ($event->sessions as $session)
                    <div class="d-flex" style="gap:14px;padding:12px 0;border-bottom:1px dashed #edf2f9;">
                        <div class="iit-small" style="min-width:110px;color:var(--iit-primary);font-weight:700;">
                            {{ $session->day_label }}<br>{{ $session->time_label }}
                        </div>
                        <div>
                            <strong>{{ $session->title }}</strong>
                            <div class="iit-small iit-muted">
                                {{ $session->speaker?->name ?? 'Intervenant à confirmer' }}
                                @if ($session->room) — {{ $session->room }} @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="iit-muted iit-small mb-0">Aucune session programmée.</p>
                @endforelse
            </div>
        </div>

        <div class="col-lg-4">
            <div class="admin-card">
                <div class="admin-card-title">Informations</div>

                <div class="admin-detail-label">Catégorie</div>
                <div class="admin-detail-value">{{ $event->category?->name ?? 'Sans catégorie' }}</div>

                <div class="admin-detail-label">Début</div>
                <div class="admin-detail-value">{{ $event->start_date?->locale('fr')->translatedFormat('d F Y à H:i') }}</div>

                <div class="admin-detail-label">Fin</div>
                <div class="admin-detail-value">{{ $event->end_date?->locale('fr')->translatedFormat('d F Y à H:i') ?? '—' }}</div>

                <div class="admin-detail-label">Salle</div>
                <div class="admin-detail-value">
                    {{ $event->salle?->nom ?? '—' }}
                    @if ($event->salle?->batiment)
                        <div class="iit-small iit-muted">{{ $event->salle->batiment }}</div>
                    @endif
                </div>

                <div class="admin-detail-label">Adresse</div>
                <div class="admin-detail-value">
                    {{ $event->location }}<br>
                    <span class="iit-small iit-muted">{{ $event->address }} — {{ $event->city }}</span>
                </div>

                <div class="admin-detail-label">Tarif</div>
                <div class="admin-detail-value">
                    {{ (float) $event->price > 0 ? number_format((float) $event->price, 2, ',', ' ').' DT' : 'Gratuit' }}
                </div>

                <div class="admin-detail-label">Capacité</div>
                <div class="admin-detail-value">{{ $event->capacity }} places</div>

                <div class="admin-detail-label">Organisateur</div>
                <div class="admin-detail-value">
                    {{ $event->organisateur?->nom_complet ?? ($event->organizer ?: '—') }}
                </div>

                <div class="admin-detail-label">Superviseur</div>
                <div class="admin-detail-value">{{ $event->superviseur?->nom_complet ?? '—' }}</div>

                <div class="admin-detail-label">Créé par</div>
                <div class="admin-detail-value">{{ $event->creator?->nom_complet ?? '—' }}</div>
            </div>

            <div class="admin-card">
                <div class="admin-card-title">Actions</div>
                <div class="d-flex flex-column" style="gap:8px;">
                    <a href="{{ route('admin.registrations.index', ['event' => $event->id]) }}" class="iit-btn-outline iit-btn-block">
                        <i class="fa fa-list"></i> Voir les inscriptions
                    </a>
                    <a href="{{ route('admin.badges.scan') }}" class="iit-btn-outline iit-btn-block">
                        <i class="fa fa-qrcode"></i> Scanner les badges
                    </a>
                    <a href="{{ route('admin.events.edit', $event) }}" class="iit-btn-outline iit-btn-block">
                        <i class="fa fa-pencil"></i> Modifier l'événement
                    </a>
                    <form action="{{ route('admin.events.destroy', $event) }}" method="POST"
                        data-confirm="Supprimer définitivement l'événement « {{ $event->title }} » ?">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="iit-btn-outline iit-btn-block" style="color:#b3261e;border-color:#b3261e;">
                            <i class="fa fa-trash"></i> Supprimer
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
