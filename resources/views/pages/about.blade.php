@extends('layouts.app')

@section('title', 'À propos - IIT Events')
@section('meta_description', 'IIT Events : les événements de l\'IIT Sfax, programme et inscriptions.')

@section('content')
    @include('layouts.partials.breadcrumb', ['title' => 'À propos', 'current' => 'IIT Events'])

    <section class="about-section" style="padding-top:80px;">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="about-pic">
                        <img src="{{ asset('assets/img/about-us.jpg') }}" alt="Institut International de Technologie">
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="about-text">
                        <h3>L'IIT Sfax</h3>
                        <p>
                            L'IIT est une école d'ingénieurs à Sfax.
                            Il forme en informatique, réseaux, génie civil et gestion.
                        </p>
                        <p>
                            Conférences, ateliers et hackathons ont lieu toute l'année.
                            IIT Events les rassemble.
                        </p>

                        <ul>
                            <li><span class="icon_check"></span> Des événements pour tous les étudiants</li>
                            <li><span class="icon_check"></span> Des intervenants et des partenaires</li>
                            <li><span class="icon_check"></span> Inscription en ligne et suivi du statut</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="iit-section-sm">
        <div class="container">
            <div class="iit-about-stats">
                <div>
                    <strong>{{ $stats['events'] }}</strong>
                    <span>Événements publiés</span>
                </div>
                <div>
                    <strong>{{ $stats['speakers'] }}</strong>
                    <span>Intervenants</span>
                </div>
                <div>
                    <strong>{{ $stats['participants'] }}</strong>
                    <span>Participants inscrits</span>
                </div>
                <div>
                    <strong>{{ $stats['years'] }}</strong>
                    <span>Années d'expérience</span>
                </div>
            </div>
        </div>
    </section>

    <section class="story-section spad" style="background:#f7f9fc;">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="section-title">
                        <h2>IIT Events</h2>
                        <p>Créez et suivez les événements de l'IIT.</p>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-4 col-md-6">
                    <div class="iit-content-card" style="height:100%;">
                        <i class="fa fa-calendar-check-o" style="font-size:34px;color:#b3261e;"></i>
                        <h3 style="margin-top:16px;">Gestion des événements</h3>
                        <p class="iit-muted">
                            Créez un événement avec ses sessions et ses intervenants.
                        </p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="iit-content-card" style="height:100%;">
                        <i class="fa fa-ticket" style="font-size:34px;color:#b3261e;"></i>
                        <h3 style="margin-top:16px;">Inscriptions en ligne</h3>
                        <p class="iit-muted">
                            Inscrivez-vous en ligne et suivez votre statut.
                        </p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="iit-content-card" style="height:100%;">
                        <i class="fa fa-line-chart" style="font-size:34px;color:#b3261e;"></i>
                        <h3 style="margin-top:16px;">Suivi des inscriptions</h3>
                        <p class="iit-muted">
                            Suivez les inscriptions, les messages et la newsletter.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @if($featuredEvents->isNotEmpty())
        <section class="iit-section">
            <div class="container">
                <div class="iit-section-title text-center">
                    <h2>Prochains événements</h2>
                    <p>Inscrivez-vous aux prochains événements.</p>
                </div>

                <div class="row">
                    @foreach($featuredEvents as $event)
                        <div class="col-lg-6">
                            @include('events.partials.card', ['event' => $event])
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section class="iit-section-sm" style="padding-bottom:80px;">
        <div class="container">
            <div class="iit-cta">
                <div>
                    <h3>Événements à venir</h3>
                    <p>Les inscriptions sont ouvertes.</p>
                </div>
                <a href="{{ route('events.index') }}" class="iit-btn-white">
                    Voir les événements <i class="fa fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </section>
@endsection
