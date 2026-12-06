@extends('layouts.app')

@section('title', 'Confirmation d\'inscription '.$registration->reference.' - IIT Events')
@section('meta_description', 'Confirmation d\'inscription, badge et certificat de l\'IIT Sfax.')

@section('content')
    @include('layouts.partials.breadcrumb', [
        'title' => 'Confirmation d\'inscription',
        'parentTitle' => 'Événements',
        'parentUrl' => route('events.index'),
        'current' => $registration->reference,
    ])

    <section class="iit-section">
        <div class="container">
            <div class="reg-confirm-hero">
                <div class="reg-confirm-top">
                    <div>
                        <div class="reg-confirm-kicker">IIT Events — Confirmation d'inscription</div>
                        @if ($registration->status === 'cancelled')
                            <h1>Inscription annulée</h1>
                            <p>
                                Cette inscription n'est plus active. Vous pouvez vous réinscrire à l'événement
                                depuis sa page publique.
                            </p>
                        @elseif ($registration->status === 'confirmed')
                            <h1>Votre inscription est confirmée</h1>
                            <p>
                                Votre badge personnel est prêt. Présentez la référence ci-dessous le jour de
                                l'événement ; le certificat sera disponible après confirmation de votre présence.
                            </p>
                        @else
                            <h1>Inscription enregistrée</h1>
                            <p>
                                Votre inscription est en attente de validation. Le badge et le certificat
                                seront activés dès que votre inscription sera confirmée.
                            </p>
                        @endif
                    </div>

                    <img class="reg-confirm-logo" src="{{ asset('assets/img/logo-iit-white.png') }}"
                        alt="Institut International de Technologie de Sfax">
                </div>

                <div class="reg-confirm-ref">
                    <span>Référence</span>
                    <strong>{{ $registration->reference }}</strong>
                </div>

                <div class="reg-confirm-pills">
                    <span class="reg-confirm-pill" style="background: {{ $registration->status_color }};">
                        <i class="fa fa-check-circle"></i> {{ $registration->status_label }}
                    </span>
                    <span class="reg-confirm-pill {{ $registration->isFree() || $registration->payment_status === 'paid' ? 'is-green' : ($registration->payment_status === 'refunded' ? 'is-red' : 'is-amber') }}">
                        <i class="fa fa-credit-card"></i> {{ $registration->payment_label }}
                    </span>
                    @if ($registration->status !== 'cancelled')
                        @if ($registration->isCheckedIn())
                            <span class="reg-confirm-pill is-green">
                                <i class="fa fa-check-square-o"></i> Présence confirmée
                            </span>
                        @else
                            <span class="reg-confirm-pill is-amber">
                                <i class="fa fa-clock-o"></i> Présence en attente
                            </span>
                        @endif
                    @endif
                </div>
            </div>

            <div class="reg-confirm-grid">
                <div>
                    <div class="reg-panel">
                        <div class="reg-panel-head">
                            <h2><i class="fa fa-calendar"></i> Informations de l'événement</h2>
                            @if ($registration->event?->category)
                                <span class="iit-small iit-muted">{{ $registration->event->category->name }}</span>
                            @endif
                        </div>

                        <div class="reg-panel-body">
                            <div class="reg-details">
                                <div class="reg-detail">
                                    <span>Événement</span>
                                    <strong>{{ $registration->event?->title ?? 'Événement IIT' }}</strong>
                                </div>
                                <div class="reg-detail">
                                    <span>Date</span>
                                    <strong>{{ $registration->event?->date_label ?? '—' }}</strong>
                                </div>
                                <div class="reg-detail">
                                    <span>Horaire</span>
                                    <strong>{{ $registration->event?->time_label ?? '—' }}</strong>
                                </div>
                                <div class="reg-detail">
                                    <span>Lieu</span>
                                    <strong>
                                        {{ $registration->event?->salle?->nom ?? $registration->event?->location ?? '—' }}
                                        @if ($registration->event?->city)
                                            — {{ $registration->event->city }}
                                        @endif
                                    </strong>
                                </div>
                                <div class="reg-detail">
                                    <span>Formule</span>
                                    <strong>{{ $registration->ticketType?->name ?? '—' }}</strong>
                                </div>
                                <div class="reg-detail">
                                    <span>Montant</span>
                                    <strong>{{ $registration->amount_label }}</strong>
                                </div>
                                <div class="reg-detail">
                                    <span>Participants</span>
                                    <strong>{{ $registration->participants_count }}</strong>
                                </div>
                                <div class="reg-detail">
                                    <span>Inscrit le</span>
                                    <strong>{{ $registration->created_at?->locale('fr')->translatedFormat('d F Y à H:i') }}</strong>
                                </div>
                            </div>
                        </div>

                        @if ($registration->event?->excerpt)
                            <p class="reg-panel-note">{{ $registration->event->excerpt }}</p>
                        @endif
                    </div>

                    <div class="reg-panel" style="margin-top:24px;">
                        <div class="reg-panel-head">
                            <h2><i class="fa fa-user"></i> Informations du participant</h2>
                        </div>

                        <div class="reg-panel-body">
                            <div class="reg-details">
                                <div class="reg-detail">
                                    <span>Nom complet</span>
                                    <strong>{{ $registration->full_name }}</strong>
                                </div>
                                <div class="reg-detail">
                                    <span>Adresse e-mail</span>
                                    <strong>{{ $registration->email }}</strong>
                                </div>
                                <div class="reg-detail">
                                    <span>Téléphone</span>
                                    <strong>{{ $registration->phone }}</strong>
                                </div>
                                <div class="reg-detail">
                                    <span>Établissement</span>
                                    <strong>{{ $registration->institution ?: '—' }}</strong>
                                </div>
                                <div class="reg-detail">
                                    <span>Niveau d'études</span>
                                    <strong>{{ $registration->study_level ?: '—' }}</strong>
                                </div>
                                <div class="reg-detail">
                                    <span>Statut du paiement</span>
                                    <strong>{{ $registration->payment_label }}</strong>
                                </div>
                            </div>
                        </div>

                        @if ($registration->message)
                            <p class="reg-panel-note"><strong>Message :</strong> {{ $registration->message }}</p>
                        @endif
                    </div>
                </div>

                <div>
                    <div class="reg-badge-card">
                        <div class="reg-badge-card-title"><i class="fa fa-id-card-o"></i> Mon badge</div>

                        @if ($registration->status === 'confirmed' && $badge && $qrCode)
                            <div class="reg-badge-preview">
                                <img class="reg-badge-logo" src="{{ asset('assets/img/logo-iit.png') }}"
                                    alt="IIT Sfax">
                                <div class="reg-badge-role">Badge participant</div>
                                <div class="reg-badge-name">{{ $registration->full_name }}</div>
                                <div class="reg-badge-event">{{ $registration->event?->title ?? 'Événement IIT' }}</div>

                                <div class="reg-badge-qr">
                                    <img src="{{ $qrCode }}" alt="QR code du badge {{ $badge->qr_code }}">
                                </div>
                                <div class="reg-badge-code">{{ $badge->qr_code }}</div>
                            </div>
                        @else
                            <div class="reg-badge-locked">
                                <i class="fa fa-lock"></i>
                                <strong>Badge non disponible</strong>
                                <div style="margin-top:6px;">
                                    Le badge avec QR code sera généré après confirmation de l'inscription.
                                </div>
                            </div>
                        @endif
                    </div>

                    <div class="reg-attendance {{ $registration->isCheckedIn() ? 'is-confirmed' : '' }}">
                        @if ($registration->isCheckedIn())
                            <i class="fa fa-check-circle"></i>
                            <strong>Présence confirmée</strong> le
                            {{ $registration->checked_in_at->locale('fr')->translatedFormat('d F Y à H:i') }}.
                            Le certificat PDF est désormais disponible.
                        @else
                            <i class="fa fa-info-circle"></i>
                            <strong>Présence non encore confirmée.</strong>
                            L'organisateur doit valider votre présence pour activer le certificat PDF.
                        @endif
                    </div>
                </div>
            </div>

            <div class="reg-actions-wrap no-print">
                <div class="reg-actions-title">Actions rapides</div>

                <div class="reg-actions">
                    <button type="button" class="reg-action reg-action--primary" onclick="window.print()">
                        <i class="fa fa-print"></i> Imprimer
                    </button>

                    @if ($registration->status === 'confirmed')
                        <a href="{{ route('registrations.badge', $registration) }}" target="_blank" rel="noopener"
                            class="reg-action reg-action--outline">
                            <i class="fa fa-qrcode"></i> Mon badge
                        </a>
                        <a href="{{ route('registrations.badge.pdf', $registration) }}"
                            class="reg-action reg-action--outline">
                            <i class="fa fa-file-pdf-o"></i> Badge PDF
                        </a>
                    @endif

                    @if ($registration->canGetCertificate())
                        <a href="{{ route('registrations.certificat.pdf', $registration) }}"
                            class="reg-action reg-action--outline">
                            <i class="fa fa-file-pdf-o"></i> Certificat PDF
                        </a>
                        <a href="{{ route('registrations.certificat', $registration) }}" target="_blank"
                            rel="noopener" class="reg-action reg-action--outline">
                            <i class="fa fa-certificate"></i> Mon certificat
                        </a>
                    @else
                        <button type="button" class="reg-action reg-action--muted" disabled
                            title="Disponible après confirmation de votre présence par l'organisateur.">
                            <i class="fa fa-file-pdf-o"></i> Certificat PDF
                        </button>
                    @endif

                    @if ($registration->event)
                        <a href="{{ route('events.show', $registration->event) }}"
                            class="reg-action reg-action--outline">
                            <i class="fa fa-eye"></i> Voir l'événement
                        </a>
                    @endif

                    <a href="{{ route('contact') }}" class="reg-action reg-action--outline">
                        <i class="fa fa-envelope-o"></i> Nous contacter
                    </a>

                    @if ($registration->status !== 'cancelled')
                        <form action="{{ route('registrations.cancel', $registration) }}" method="POST"
                            onsubmit="return confirm('Voulez-vous vraiment annuler cette inscription ? Cette action est définitive.');">
                            @csrf
                            <button type="submit" class="reg-action reg-action--danger">
                                <i class="fa fa-times-circle"></i> Annuler mon inscription
                            </button>
                        </form>
                    @endif
                </div>

                @if ($registration->status === 'confirmed' && ! $registration->canGetCertificate())
                    <p class="reg-actions-note">
                        Le certificat PDF sera activé automatiquement dès que l'organisateur aura confirmé
                        votre présence. Aucune autre action n'est nécessaire de votre part.
                    </p>
                @endif
            </div>
        </div>
    </section>
@endsection

@push('styles')
    <style>
        @media print {
            body {
                background: #ffffff;
            }

            .header-section,
            .footer-section,
            .iit-breadcrumb,
            .iit-flash-wrap,
            .no-print {
                display: none !important;
            }

            .iit-section {
                padding: 0 !important;
            }

            .container {
                width: 100% !important;
                max-width: none !important;
            }

            .reg-confirm-hero {
                border-radius: 0;
                box-shadow: none;
                padding: 22px 24px;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .reg-confirm-grid {
                grid-template-columns: minmax(0, 1fr) 320px;
                gap: 14px;
                margin-top: 14px;
            }

            .reg-panel,
            .reg-badge-card,
            .reg-attendance {
                box-shadow: none;
                break-inside: avoid;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .reg-badge-preview {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>
@endpush
