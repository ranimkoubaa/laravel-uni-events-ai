@extends('layouts.admin')

@section('title', 'Inscription '.$registration->reference.' - Administration IIT Events')
@section('page_title', 'Détail de l\'inscription')

@section('content')
    <div class="admin-page-head">
        <div>
            <h2>{{ $registration->reference }}</h2>
            <p>
                {{ $registration->full_name }} — {{ $registration->event?->title }}
                <span class="admin-badge ms-1" style="background: {{ $registration->status_color }};">
                    {{ $registration->status_label }}
                </span>
            </p>
        </div>
        <div class="d-flex" style="gap:8px;flex-wrap:wrap;">
            <a href="{{ route('registrations.show', $registration) }}" target="_blank" rel="noopener" class="iit-btn-outline">
                <i class="fa fa-external-link"></i> Page participant
            </a>
            <a href="{{ route('admin.registrations.index') }}" class="iit-btn-outline">
                <i class="fa fa-arrow-left"></i> Retour
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="admin-card">
                <div class="admin-card-title">Participant</div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="admin-detail-label">Nom complet</div>
                        <div class="admin-detail-value">{{ $registration->full_name }}</div>

                        <div class="admin-detail-label">E-mail</div>
                        <div class="admin-detail-value">{{ $registration->email }}</div>

                        <div class="admin-detail-label">Téléphone</div>
                        <div class="admin-detail-value">{{ $registration->phone ?: '—' }}</div>

                        <div class="admin-detail-label">Compte lié</div>
                        <div class="admin-detail-value">{{ $registration->participant?->nom_complet ?? 'Aucun compte lié' }}</div>
                    </div>

                    <div class="col-md-6">
                        <div class="admin-detail-label">Établissement</div>
                        <div class="admin-detail-value">{{ $registration->institution ?: '—' }}</div>

                        <div class="admin-detail-label">Niveau d'études</div>
                        <div class="admin-detail-value">{{ $registration->study_level ?: '—' }}</div>

                        <div class="admin-detail-label">Participants</div>
                        <div class="admin-detail-value">{{ $registration->participants_count }}</div>

                        <div class="admin-detail-label">Inscrit le</div>
                        <div class="admin-detail-value">{{ $registration->created_at?->format('d/m/Y à H:i') }}</div>
                    </div>
                </div>

                @if ($registration->message)
                    <div class="admin-detail-label">Message du participant</div>
                    <p style="color:#465a75;">{{ $registration->message }}</p>
                @endif
            </div>

            <div class="admin-card">
                <div class="admin-card-title">Inscription</div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="admin-detail-label">Événement</div>
                        <div class="admin-detail-value">
                            @if ($registration->event)
                                <a href="{{ route('admin.events.show', $registration->event) }}" class="iit-link">
                                    {{ $registration->event->title }}
                                </a>
                            @else
                                —
                            @endif
                        </div>

                        <div class="admin-detail-label">Formule</div>
                        <div class="admin-detail-value">{{ $registration->ticketType?->name ?? '—' }}</div>

                        <div class="admin-detail-label">Montant</div>
                        <div class="admin-detail-value">
                            {{ number_format((float) $registration->amount, 2, ',', ' ') }} DT
                            <span class="iit-small iit-muted">({{ $registration->payment_label }})</span>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="admin-detail-label">Salle</div>
                        <div class="admin-detail-value">{{ $registration->event?->salle?->nom ?? $registration->event?->location ?? '—' }}</div>

                        <div class="admin-detail-label">Date de l'événement</div>
                        <div class="admin-detail-value">{{ $registration->event?->date_label ?? '—' }}</div>

                        <div class="admin-detail-label">Contrôle d'accès</div>
                        <div class="admin-detail-value">
                            @if ($registration->checked_in_at)
                                <span class="admin-badge" style="background:#1b7f72;">
                                    Entrée validée à {{ $registration->checked_in_at->format('H:i') }}
                                </span>
                            @else
                                <span class="admin-badge" style="background:#adb5bd;">Non validée</span>
                            @endif
                        </div>
                    </div>
                </div>

                <hr>

                <form action="{{ route('admin.registrations.update', $registration) }}" method="POST" class="admin-toolbar">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label for="status" class="iit-small">Statut</label>
                        <select id="status" name="status" class="form-control">
                            @foreach (\App\Models\Registration::STATUSES as $value => $label)
                                <option value="{{ $value }}" {{ $registration->status === $value ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="payment_status" class="iit-small">Statut du paiement</label>
                        <select id="payment_status" name="payment_status" class="form-control">
                            @foreach (\App\Models\Registration::PAYMENT_STATUSES as $value => $label)
                                <option value="{{ $value }}" {{ $registration->payment_status === $value ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit" class="primary-btn"><i class="fa fa-save"></i> Mettre à jour</button>
                </form>

                <form action="{{ route('admin.registrations.check-in', $registration) }}" method="POST" style="margin-top:12px;">
                    @csrf
                    <button type="submit" class="iit-btn-outline">
                        <i class="fa fa-sign-in"></i>
                        {{ $registration->checked_in_at ? 'Annuler le contrôle d\'entrée' : 'Valider l\'entrée' }}
                    </button>
                </form>
            </div>

            <div class="admin-card">
                <div class="admin-card-title">Badge et certificat</div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="admin-detail-label">Badge</div>
                        <div class="admin-detail-value">
                            @if ($registration->badge)
                                <code>{{ $registration->badge->qr_code }}</code>
                                <div class="iit-small iit-muted">
                                    Créé le {{ $registration->badge->date_generation?->format('d/m/Y H:i') }}
                                </div>
                            @else
                                <span class="iit-muted">Aucun badge.</span>
                            @endif
                        </div>

                        <div class="d-flex" style="gap:8px;flex-wrap:wrap;margin-top:12px;">
                            @if ($registration->status === 'confirmed')
                                <form action="{{ route('admin.badges.generer', $registration) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="iit-btn-outline">
                                        <i class="fa fa-qrcode"></i>
                                        {{ $registration->badge ? 'Régénérer le badge' : 'Générer le badge' }}
                                    </button>
                                </form>

                                <a href="{{ route('registrations.badge', $registration) }}" target="_blank" rel="noopener" class="iit-btn-outline">
                                    <i class="fa fa-print"></i> Aperçu
                                </a>
                                <a href="{{ route('registrations.badge.pdf', $registration) }}" class="iit-btn-outline">
                                    <i class="fa fa-file-pdf-o"></i> PDF
                                </a>
                            @else
                                <span class="iit-small iit-muted">Inscription confirmée requise.</span>
                            @endif
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="admin-detail-label">Certificat</div>
                        <div class="admin-detail-value">
                            @if ($registration->certificat)
                                {{ $registration->certificat->numero }}
                                <div class="iit-small iit-muted">
                                    Créé le {{ $registration->certificat->date_generation?->format('d/m/Y H:i') }}
                                </div>
                            @else
                                <span class="iit-muted">Aucun certificat.</span>
                            @endif
                        </div>

                        <div class="d-flex" style="gap:8px;flex-wrap:wrap;margin-top:12px;">
                            @if ($registration->status === 'confirmed')
                                <form action="{{ route('admin.certificats.generer', $registration) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="iit-btn-outline">
                                        <i class="fa fa-certificate"></i>
                                        {{ $registration->certificat ? 'Régénérer' : 'Générer le certificat' }}
                                    </button>
                                </form>

                                <a href="{{ route('registrations.certificat', $registration) }}" target="_blank" rel="noopener" class="iit-btn-outline">
                                    <i class="fa fa-print"></i> Aperçu
                                </a>
                                <a href="{{ route('registrations.certificat.pdf', $registration) }}" class="iit-btn-outline">
                                    <i class="fa fa-file-pdf-o"></i> PDF
                                </a>
                            @else
                                <span class="iit-small iit-muted">Inscription confirmée requise.</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="admin-card">
                <div class="admin-card-title">Actions</div>
                <div class="d-flex flex-column" style="gap:8px;">
                    <form action="{{ route('admin.registrations.check-in', $registration) }}" method="POST">
                        @csrf
                        <button type="submit" class="iit-btn-outline iit-btn-block">
                            <i class="fa fa-sign-in"></i>
                            {{ $registration->checked_in_at ? 'Annuler le contrôle d\'entrée' : 'Valider l\'entrée' }}
                        </button>
                    </form>

                    <form action="{{ route('admin.registrations.destroy', $registration) }}" method="POST"
                        data-confirm="Supprimer définitivement l'inscription {{ $registration->reference }} ?">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="iit-btn-outline iit-btn-block" style="color:#b3261e;border-color:#b3261e;">
                            <i class="fa fa-trash"></i> Supprimer l'inscription
                        </button>
                    </form>
                </div>
            </div>

            <div class="admin-card">
                <div class="admin-card-title">Résumé</div>
                <ul class="iit-info-list">
                    <li>
                        <i class="fa fa-ticket"></i>
                        <div><strong>Référence</strong>{{ $registration->reference }}</div>
                    </li>
                    <li>
                        <i class="fa fa-credit-card"></i>
                        <div><strong>Paiement</strong>{{ $registration->payment_label }}</div>
                    </li>
                    <li>
                        <i class="fa fa-calendar"></i>
                        <div><strong>Événement</strong>{{ $registration->event?->date_label ?? '—' }}</div>
                    </li>
                    <li>
                        <i class="fa fa-map-marker"></i>
                        <div><strong>Lieu</strong>{{ $registration->event?->salle?->nom ?? $registration->event?->location ?? '—' }}</div>
                    </li>
                </ul>
            </div>
        </div>
    </div>
@endsection
