@extends('layouts.app')

@section('title', $speaker->name.' - Intervenant IIT Events')
@section('meta_description', $speaker->role.' - '.Str::limit($speaker->bio, 150))

@section('content')
    @include('layouts.partials.breadcrumb', [
        'title' => 'Profil intervenant',
        'parentTitle' => 'Intervenants',
        'parentUrl' => route('speakers.index'),
        'current' => $speaker->name,
    ])

    <section class="iit-section">
        <div class="container">
            <div class="row">

                <div class="col-lg-4">
                    <div class="iit-info-card" style="padding:0;overflow:hidden;">
                        <img src="{{ $speaker->photo_url }}" alt="{{ $speaker->name }}"
                            style="width:100%;height:360px;object-fit:cover;">

                        <div style="padding:24px;">
                            <h4 style="margin-bottom:4px;">{{ $speaker->name }}</h4>
                            <p style="color:#b3261e;font-weight:600;margin-bottom:14px;">{{ $speaker->role }}</p>

                            @if ($speaker->organization)
                                <p class="iit-small iit-muted">
                                    <i class="fa fa-building-o"></i> {{ $speaker->organization }}
                                </p>
                            @endif

                            <div class="iit-social-lg">
                                @if ($speaker->facebook)
                                    <a href="{{ $speaker->facebook }}" target="_blank" rel="noopener" aria-label="Facebook"><i class="fa fa-facebook"></i></a>
                                @endif
                                @if ($speaker->linkedin)
                                    <a href="{{ $speaker->linkedin }}" target="_blank" rel="noopener" aria-label="LinkedIn"><i class="fa fa-linkedin"></i></a>
                                @endif
                                @if ($speaker->twitter)
                                    <a href="{{ $speaker->twitter }}" target="_blank" rel="noopener" aria-label="X / Twitter"><i class="fa fa-twitter"></i></a>
                                @endif
                                @if ($speaker->website)
                                    <a href="{{ $speaker->website }}" target="_blank" rel="noopener" aria-label="Site web"><i class="fa fa-globe"></i></a>
                                @endif
                            </div>

                            <div class="iit-divider"></div>

                            <ul class="iit-info-list">
                                @if ($speaker->email)
                                    <li>
                                        <i class="fa fa-envelope"></i>
                                        <div><strong>Email</strong>
                                            <a href="mailto:{{ $speaker->email }}">{{ $speaker->email }}</a>
                                        </div>
                                    </li>
                                @endif
                                @if ($speaker->phone)
                                    <li>
                                        <i class="fa fa-phone"></i>
                                        <div><strong>Téléphone</strong>
                                            <a href="tel:{{ str_replace(' ', '', $speaker->phone) }}">{{ $speaker->phone }}</a>
                                        </div>
                                    </li>
                                @endif
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="col-lg-8">
                    <div class="iit-content-card">
                        <h3>Biographie</h3>
                        <div class="iit-prose">
                            {!! nl2br(e($speaker->bio ?: 'La biographie de cet intervenant sera publiée prochainement.')) !!}
                        </div>
                    </div>

                    @if ($speaker->sessions->isNotEmpty())
                        <div class="iit-content-card">
                            <h3>Ses sessions</h3>

                            @foreach ($speaker->sessions as $session)
                                <div class="iit-session">
                                    <div class="iit-session-time">
                                        {{ $session->starts_at->locale('fr')->translatedFormat('d M') }}
                                        <small>{{ $session->time_label }}</small>
                                    </div>
                                    <div class="iit-session-body">
                                        <h5>{{ $session->title }}</h5>
                                        <p>
                                            <a href="{{ route('events.show', $session->event) }}" class="iit-link">
                                                {{ $session->event->title }}
                                            </a>
                                        </p>
                                        <div class="iit-session-meta">
                                            <span><i class="fa fa-map-marker"></i>{{ $session->room ?: $session->event->location }}</span>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    @if ($speaker->events->isNotEmpty())
                        <div class="iit-content-card">
                            <h3>Ses événements</h3>

                            <div class="row">
                                @foreach ($speaker->events->take(3) as $event)
                                    <div class="col-md-6 col-lg-4">
                                        @include('events.partials.card', ['event' => $event])
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <a href="{{ route('speakers.index') }}" class="iit-btn-outline">
                        <i class="fa fa-arrow-left"></i> Tous les intervenants
                    </a>
                </div>

            </div>
        </div>
    </section>
@endsection
