@extends('layouts.app')

@section('title', 'Inscription '.$registration->reference.' - IIT Events')
@section('meta_description', 'Votre inscription aux événements de l\'IIT Sfax.')

@section('content')
    @include('layouts.partials.breadcrumb', [
        'title' => 'Mon inscription',
        'parentTitle' => 'Événements',
        'parentUrl' => route('events.index'),
        'current' => $registration->reference,
    ])

    <section class="iit-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">

                    @if ($registration->status === 'cancelled')
                        <div class="iit-alert iit-alert-danger">
                            <i class="fa fa-exclamation-circle"></i>
                            Inscription annulée. Vous pouvez vous réinscrire sur la page de
                            l'événement.
                        </div>
                    @elseif ($registration->payment_status !== 'paid' && (float) $registration->amount > 0)
                        <div class="iit-alert">
                            <i class="fa fa-info-circle"></i>
                            Inscription enregistrée. Payez
                            <strong>{{ number_format((float) $registration->amount, 2, ',', ' ') }} DT</strong>
                            selon les indications reçues.
                        </div>
                    @elseif ($registration->status === 'confirmed')
                        <div class="iit-alert iit-alert-info">
                            <i class="fa fa-check-circle"></i>
                            Inscription confirmée. Présentez cette référence le jour J.
                        </div>
                    @endif

                    <div class="iit-ticket">
                        <div class="iit-ticket-head">
                            <span>{{ $registration->status === 'cancelled' ? 'Inscription annulée' : 'Confirmation d\'inscription' }}</span>
                            <h3>{{ $registration->event?->title ?? 'Événement IIT' }}</h3>
                            <p style="margin:8px 0 0;color:rgba(255,255,255,.9);">
                                <i class="fa fa-calendar"></i>
                                {{ $registration->event?->date_label }}
                                &nbsp;&nbsp;
                                <i class="fa fa-map-marker"></i>
                                {{ $registration->event?->location }}
                            </p>
                        </div>

                        <div class="iit-ticket-body">
                            <div class="text-center" style="margin-bottom:22px;">
                                <div class="iit-small iit-muted">Référence d'inscription</div>
                                <div class="iit-ticket-ref">{{ $registration->reference }}</div>
                                <div style="margin-top:10px;">
                                    <span class="iit-badge" style="background: {{ $registration->status_color }};">
                                        {{ $registration->status_label }}
                                    </span>
                                    <span class="iit-badge iit-badge-soft">{{ $registration->payment_label }}</span>
                                </div>
                            </div>

                            <div class="iit-ticket-row">
                                <span>Participant</span>
                                <strong>{{ $registration->full_name }}</strong>
                            </div>
                            <div class="iit-ticket-row">
                                <span>Adresse e-mail</span>
                                <strong>{{ $registration->email }}</strong>
                            </div>
                            <div class="iit-ticket-row">
                                <span>Téléphone</span>
                                <strong>{{ $registration->phone }}</strong>
                            </div>
                            @if ($registration->institution)
                                <div class="iit-ticket-row">
                                    <span>Établissement</span>
                                    <strong>{{ $registration->institution }}</strong>
                                </div>
                            @endif
                            @if ($registration->study_level)
                                <div class="iit-ticket-row">
                                    <span>Niveau d'études</span>
                                    <strong>{{ $registration->study_level }}</strong>
                                </div>
                            @endif
                            <div class="iit-ticket-row">
                                <span>Formule</span>
                                <strong>{{ $registration->ticketType?->name ?? '—' }}</strong>
                            </div>
                            <div class="iit-ticket-row">
                                <span>Participants</span>
                                <strong>{{ $registration->participants_count }}</strong>
                            </div>
                            <div class="iit-ticket-row">
                                <span>Montant</span>
                                <strong>
                                    {{ (float) $registration->amount > 0
                                        ? number_format((float) $registration->amount, 2, ',', ' ').' DT'
                                        : 'Gratuit' }}
                                </strong>
                            </div>
                            <div class="iit-ticket-row">
                                <span>Date d'inscription</span>
                                <strong>{{ $registration->created_at->locale('fr')->translatedFormat('d F Y à H:i') }}</strong>
                            </div>
                            @if ($registration->message)
                                <div class="iit-ticket-row" style="display:block;">
                                    <span>Message</span>
                                    <strong style="display:block;text-align:left;margin-top:6px;font-weight:500;">
                                        {{ $registration->message }}
                                    </strong>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="d-flex flex-wrap align-items-center no-print" style="gap:10px;margin-top:24px;">
                        <button type="button" class="primary-btn" onclick="window.print()">
                            <i class="fa fa-print"></i> Imprimer
                        </button>

                        @if ($registration->status === 'confirmed')
                            <a href="{{ route('registrations.badge', $registration) }}" target="_blank" rel="noopener"
                                class="iit-btn-outline">
                                <i class="fa fa-qrcode"></i> Mon badge
                            </a>
                            <a href="{{ route('registrations.badge.pdf', $registration) }}" class="iit-btn-outline">
                                <i class="fa fa-file-pdf-o"></i> Badge PDF
                            </a>
                            <a href="{{ route('registrations.certificat', $registration) }}" target="_blank" rel="noopener"
                                class="iit-btn-outline">
                                <i class="fa fa-certificate"></i> Mon certificat
                            </a>
                            <a href="{{ route('registrations.certificat.pdf', $registration) }}" class="iit-btn-outline">
                                <i class="fa fa-file-pdf-o"></i> Certificat PDF
                            </a>
                        @endif

                        @if ($registration->event)
                            <a href="{{ route('events.show', $registration->event) }}" class="iit-btn-outline">
                                Voir l'événement
                            </a>
                        @endif

                        <a href="{{ route('contact') }}" class="iit-btn-outline">
                            Nous contacter
                        </a>

                        @if ($registration->status !== 'cancelled')
                            <form action="{{ route('registrations.cancel', $registration) }}" method="POST"
                                style="margin-left:auto;"
                                onsubmit="return confirm('Voulez-vous vraiment annuler cette inscription ? Cette action est définitive.');">
                                @csrf
                                <button type="submit" class="iit-link" style="background:none;border:none;padding:0;cursor:pointer;">
                                    <i class="fa fa-times-circle"></i> Annuler mon inscription
                                </button>
                            </form>
                        @endif
                    </div>

                    <div class="iit-content-card" style="margin-top:30px;">
                        <h3 style="font-size:20px;">Informations pratiques</h3>
                        <div class="row">
                            <div class="col-md-6">
                                <ul class="iit-info-list">
                                    <li>
                                        <i class="fa fa-calendar"></i>
                                        <div><strong>Date</strong>{{ $registration->event?->date_label ?? '—' }}</div>
                                    </li>
                                    <li>
                                        <i class="fa fa-clock-o"></i>
                                        <div><strong>Horaire</strong>{{ $registration->event?->time_label ?? '—' }}</div>
                                    </li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <ul class="iit-info-list">
                                    <li>
                                        <i class="fa fa-map-marker"></i>
                                        <div>
                                            <strong>Lieu</strong>
                                            {{ $registration->event?->location ?? '—' }}
                                            @if ($registration->event?->city)
                                                — {{ $registration->event->city }}
                                            @endif
                                        </div>
                                    </li>
                                    <li>
                                        <i class="fa fa-ticket"></i>
                                        <div><strong>Référence</strong>{{ $registration->reference }}</div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>
@endsection

@push('styles')
    <style>
        @media print {
            .header-section,
            .footer-section,
            .iit-breadcrumb,
            .iit-flash-wrap,
            .no-print {
                display: none !important;
            }

            .iit-section {
                padding: 0;
            }

            .iit-ticket {
                box-shadow: none;
                border: 1px solid #ddd;
            }
        }
    </style>
@endpush
