@extends('layouts.app')

@section('title', 'Tarifs & formules - IIT Events')
@section('meta_description', 'Tarifs de l\'IIT : formule étudiante et tarif groupe.')

@section('content')
    @include('layouts.partials.breadcrumb', ['title' => 'Tarifs', 'current' => 'Formules d\'inscription'])

    <section class="pricing-section set-bg spad" data-setbg="{{ asset('assets/img/pricing-bg.jpg') }}">
        <div class="container">

            <div class="row">
                <div class="col-lg-12">
                    <div class="section-title">
                        <h2>Formules d'inscription</h2>
                        <p>
                            Choisissez votre formule d'inscription.
                        </p>
                    </div>
                </div>
            </div>

            <div class="row justify-content-center">
                @forelse ($ticketTypes as $ticket)
                    <div class="col-lg-4 col-md-8">
                        <div class="price-item {{ $ticket->is_featured ? 'top-rated' : '' }}">

                            @if ($ticket->is_featured)
                                <div class="tr-tag">
                                    <i class="fa fa-star"></i>
                                </div>
                            @endif

                            <h4>{{ $ticket->name }}</h4>

                            <div class="pi-price">
                                <h2><span>DT</span>{{ number_format((float) $ticket->price, 0, ',', ' ') }}</h2>
                            </div>

                            <ul>
                                @foreach ($ticket->features ?? [] as $feature)
                                    <li>{{ $feature }}</li>
                                @endforeach
                            </ul>

                            <a href="{{ route('registrations.create') }}" class="price-btn">
                                S'inscrire
                                <span class="arrow_right"></span>
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-lg-8">
                        <div class="iit-empty">
                            <i class="fa fa-ticket"></i>
                            <h4>Les formules arrivent bientôt</h4>
                            <p>Les tarifs seront publiés prochainement.</p>
                        </div>
                    </div>
                @endforelse
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="iit-pricing-note">
                        <h4><i class="fa fa-info-circle" style="color:#b3261e;"></i> À savoir</h4>
                        <p>
                            Les tarifs sont par personne. Certains événements ont leur propre prix.
                        </p>
                        <ul style="padding-left:18px;margin-bottom:0;">
                            <li>Formule étudiante : étudiants de l'IIT et partenaires.</li>
                            <li>Formule groupe dès 3 participants.</li>
                            <li>Paiement possible sur place.</li>
                            <li>Une attestation est remise à la fin.</li>
                        </ul>
                    </div>
                </div>
            </div>

        </div>
    </section>

    @if ($upcomingEvent)
        <section class="iit-section-sm">
            <div class="container">
                <div class="iit-cta">
                    <div>
                        <h3>{{ $upcomingEvent->title }}</h3>
                        <p>
                            {{ $upcomingEvent->date_label }} — {{ $upcomingEvent->location }}
                        </p>
                    </div>
                    <a href="{{ route('events.show', $upcomingEvent) }}" class="iit-btn-white">
                        Voir l'événement <i class="fa fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </section>
    @endif
@endsection
