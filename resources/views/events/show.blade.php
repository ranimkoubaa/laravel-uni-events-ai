@extends('layouts.app')

@section('title', $event->title.' - IIT Events')
@section('meta_description', $event->excerpt ?? Str::limit(strip_tags($event->description), 155))

@section('content')
    @include('layouts.partials.breadcrumb', [
        'title' => 'Détail de l\'événement',
        'parentTitle' => 'Événements',
        'parentUrl' => route('events.index'),
        'current' => $event->title,
    ])

    <section class="iit-section">
        <div class="container">

            <div class="row">
                <div class="col-lg-8">

                    <div class="iit-detail-hero set-bg" data-setbg="{{ $event->image_url }}">
                        <div class="iit-detail-hero-overlay"></div>
                        <div class="iit-detail-hero-content">
                            <span class="iit-tag" style="background: {{ $event->category?->color ?? '#b3261e' }};">
                                {{ $event->category?->name ?? 'Événement' }}
                            </span>
                            <h2>{{ $event->title }}</h2>
                            <p style="margin:10px 0 0;color:rgba(255,255,255,.9);">
                                <i class="fa fa-calendar"></i> {{ $event->date_label }}

                                &nbsp;&nbsp;
                                <i class="fa fa-map-marker"></i> {{ $event->location }}
                            </p>
                        </div>
                    </div>

                    <div class="iit-content-card">
                        <h3>À propos de l'événement</h3>

                        @if ($event->excerpt)
                            <p style="font-size:17px;color:#233454;font-weight:500;line-height:1.8;">
                                {{ $event->excerpt }}
                            </p>
                        @endif

                        <div class="iit-prose">
                            @if ($event->description)
                                {!! nl2br(e($event->description)) !!}
                            @else
                                <p>La description sera publiée prochainement.</p>
                            @endif
                        </div>
                    </div>

                    @if ($event->speakers->isNotEmpty())
                        <div class="iit-content-card">
                            <h3>Intervenants</h3>

                            <div class="row">
                                @foreach ($event->speakers as $speaker)
                                    <div class="col-md-6">
                                        <div class="d-flex align-items-center" style="gap:15px;margin-bottom:20px;">
                                            <img src="{{ $speaker->photo_url }}" alt="{{ $speaker->name }}"
                                                style="width:74px;height:74px;object-fit:cover;border-radius:50%;">
                                            <div>
                                                <h5 style="margin-bottom:3px;font-weight:700;">
                                                    <a href="{{ route('speakers.show', $speaker) }}" style="color:#0d1b3e;">
                                                        {{ $speaker->name }}
                                                    </a>
                                                </h5>
                                                <span class="iit-small" style="color:#b3261e;">{{ $speaker->role }}</span>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if ($event->sessions->isNotEmpty())
                        @php($sessionsByDay = $event->sessions->groupBy(fn ($session) => $session->starts_at->toDateString()))
                        <div class="iit-content-card">
                            <h3>Programme</h3>

                            @foreach ($sessionsByDay as $date => $sessions)
                                <div class="iit-programme-day">
                                    <h4>
                                        <span>{{ $sessions->first()->starts_at->locale('fr')->translatedFormat('l') }}</span>
                                        {{ $sessions->first()->starts_at->locale('fr')->translatedFormat('d F Y') }}
                                    </h4>

                                    @foreach ($sessions as $session)
                                        <div class="iit-session">
                                            <div class="iit-session-time">
                                                {{ $session->time_label }}

                                                <small>{{ $session->room }}</small>
                                            </div>
                                            <div class="iit-session-body">
                                                <h5>{{ $session->title }}</h5>
                                                @if ($session->description)
                                                    <p>{{ $session->description }}</p>
                                                @endif
                                                <div class="iit-session-meta">
                                                    @if ($session->speaker)
                                                        <span><i class="fa fa-user"></i>{{ $session->speaker->name }}</span>
                                                    @endif
                                                    @if ($session->room)
                                                        <span><i class="fa fa-map-marker"></i>{{ $session->room }}</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <div class="iit-content-card">
                        <h3>Informations pratiques</h3>
                        <div class="row">
                            <div class="col-md-6">
                                <ul class="iit-info-list">
                                    <li>
                                        <i class="fa fa-calendar"></i>
                                        <div><strong>Dates</strong>{{ $event->date_label }}</div>
                                    </li>
                                    <li>
                                        <i class="fa fa-clock-o"></i>
                                        <div><strong>Horaires</strong>{{ $event->time_label }}</div>
                                    </li>
                                    <li>
                                        <i class="fa fa-map-marker"></i>
                                        <div>
                                            <strong>Lieu</strong>
                                            {{ $event->location }}@if ($event->address), {{ $event->address }}@endif
                                            — {{ $event->city }}
                                        </div>
                                    </li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <ul class="iit-info-list">
                                    <li>
                                        <i class="fa fa-user"></i>
                                        <div><strong>Organisateur</strong>{{ $event->organizer ?: config('iit.institute') }}</div>
                                    </li>
                                    <li>
                                        <i class="fa fa-ticket"></i>
                                        <div>
                                            <strong>Tarif</strong>
                                            {{ (float) $event->price === 0.0 || $event->is_free ? 'Gratuit' : number_format((float) $event->price, 0, ',', ' ').' DT' }}
                                        </div>
                                    </li>
                                    <li>
                                        <i class="fa fa-users"></i>
                                        <div>
                                            <strong>Places restantes</strong>
                                            {{ $event->remainingSeats() }} / {{ $event->capacity }}
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="col-lg-4">
                    <div class="iit-info-card">
                        <h4>Inscription</h4>

                        @if ($event->canRegister())
                            <p class="iit-muted iit-small">
                                Réservez votre place. Places limitées à
                                {{ $event->capacity }}.
                            </p>
                            <a href="{{ route('registrations.create', ['event' => $event->slug]) }}"
                                class="primary-btn iit-btn-block">
                                <i class="fa fa-ticket"></i> Je m'inscris
                            </a>
                        @else
                            <div class="iit-alert {{ $event->status === 'cancelled' ? 'iit-alert-danger' : '' }}">
                                @if ($event->status === 'cancelled')
                                    Événement annulé.
                                @elseif ($event->isFull())
                                    Événement complet.
                                @elseif ($event->isPast())
                                    Événement terminé.
                                @else
                                    Inscriptions fermées.
                                @endif
                            </div>
                        @endif

                        <div class="iit-progress">
                            <span style="width: {{ $event->capacity > 0 ? min(100, round($event->registeredPeopleCount() / $event->capacity * 100)) : 0 }}%;"></span>
                        </div>
                        <p class="iit-small iit-muted" style="margin-bottom:0;">
                            {{ $event->registeredPeopleCount() }} inscrit(s) —
                            {{ $event->remainingSeats() }} place(s) disponible(s)
                        </p>
                    </div>

                    <div class="iit-info-card">
                        <h4>En bref</h4>

                        <ul class="iit-info-list">
                            <li>
                                <i class="fa fa-calendar"></i>
                                <div><strong>Date</strong>{{ $event->date_label }}</div>
                            </li>
                            <li>
                                <i class="fa fa-clock-o"></i>
                                <div><strong>Horaire</strong>{{ $event->time_label }}</div>
                            </li>
                            <li>
                                <i class="fa fa-map-marker"></i>
                                <div><strong>Lieu</strong>{{ $event->location }}</div>
                            </li>
                            <li>
                                <i class="fa fa-tag"></i>
                                <div><strong>Catégorie</strong>{{ $event->category?->name ?? 'Événement' }}</div>
                            </li>
                            <li>
                                <i class="fa fa-info-circle"></i>
                                <div><strong>Statut</strong>{{ $event->status_label }}</div>
                            </li>
                        </ul>

                        <div class="iit-divider"></div>

                        <p class="iit-small iit-muted">Partager l'événement</p>
                        <div class="iit-social-lg">
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(route('events.show', $event)) }}"
                                target="_blank" rel="noopener" aria-label="Partager sur Facebook">
                                <i class="fa fa-facebook"></i>
                            </a>
                            <a href="https://twitter.com/intent/tweet?url={{ urlencode(route('events.show', $event)) }}&text={{ urlencode($event->title) }}"
                                target="_blank" rel="noopener" aria-label="Partager sur X">
                                <i class="fa fa-twitter"></i>
                            </a>
                            <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(route('events.show', $event)) }}"
                                target="_blank" rel="noopener" aria-label="Partager sur LinkedIn">
                                <i class="fa fa-linkedin"></i>
                            </a>
                        </div>
                    </div>

                    <div class="iit-info-card">
                        <h4>Une question ?</h4>
                        <p class="iit-small iit-muted">
                            Écrivez-nous pour votre inscription.
                        </p>
                        <a href="{{ route('contact') }}" class="iit-btn-outline">Nous contacter</a>
                    </div>
                </div>
            </div>

            @if ($relatedEvents->isNotEmpty())
                <div class="iit-divider" style="margin:50px 0 40px;"></div>

                <div class="row">
                    <div class="col-lg-12">
                        <div class="iit-section-title">
                            <h2>Événements similaires</h2>
                        </div>
                    </div>
                </div>

                <div class="row">
                    @foreach ($relatedEvents as $relatedEvent)
                        <div class="col-lg-4 col-md-6">
                            @include('events.partials.card', ['event' => $relatedEvent])
                        </div>
                    @endforeach
                </div>
            @endif

        </div>
    </section>
@endsection
