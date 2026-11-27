@extends('layouts.app')

@section('title', 'Programme - IIT Events')
@section('meta_description', 'Programme des conférences, ateliers et activités de l\'IIT.')

@section('content')
    @include('layouts.partials.breadcrumb', ['title' => 'Programme', 'current' => 'Programme des événements'])

    <section class="iit-section">
        <div class="container">

            <div class="row align-items-end">
                <div class="col-lg-8">
                    <div class="iit-section-title">
                        <h2>Programme des événements</h2>
                        <p>Sessions, horaires et salles de chaque événement.</p>
                    </div>
                </div>

                <div class="col-lg-4">
                    <form action="{{ route('schedule') }}" method="GET" class="iit-filter-bar" style="margin-bottom:30px;">
                        <label for="event" class="iit-small">Filtrer par événement</label>
                        <div class="d-flex" style="gap:10px;">
                            <select name="event" id="event" class="form-control" onchange="this.form.submit()">
                                <option value="">Tous les événements à venir</option>
                                @foreach ($events as $event)
                                    <option value="{{ $event->slug }}"
                                        {{ $selectedEvent?->id === $event->id ? 'selected' : '' }}>
                                        {{ $event->title }}
                                    </option>
                                @endforeach
                            </select>
                            <noscript>
                                <button type="submit" class="primary-btn" style="padding:11px 20px;">OK</button>
                            </noscript>
                        </div>
                    </form>
                </div>
            </div>

            @if ($selectedEvent)
                <div class="iit-info-card" style="display:flex;justify-content:space-between;gap:20px;flex-wrap:wrap;align-items:center;">
                    <div>
                        <span class="iit-tag" style="background:{{ $selectedEvent->category?->color ?? '#b3261e' }};">
                            {{ $selectedEvent->category?->name ?? 'Événement' }}
                        </span>
                        <h3 style="margin:12px 0 6px;">{{ $selectedEvent->title }}</h3>
                        <p class="iit-muted" style="margin:0;">
                            <i class="fa fa-calendar"></i> {{ $selectedEvent->date_label }}

                            &nbsp;&nbsp;
                            <i class="fa fa-map-marker"></i> {{ $selectedEvent->location }}
                        </p>
                    </div>
                    <a href="{{ route('events.show', $selectedEvent) }}" class="iit-btn-dark">
                        Voir l'événement <i class="fa fa-arrow-right"></i>
                    </a>
                </div>
            @endif

            @if ($programme->isNotEmpty())
                @foreach ($programme as $jour)
                    <div class="iit-programme-day">
                        <h4>
                            <span>{{ $jour['date']->locale('fr')->translatedFormat('l') }}</span>
                            {{ $jour['date']->locale('fr')->translatedFormat('d F Y') }}
                        </h4>

                        @foreach ($jour['sessions'] as $session)
                            <div class="iit-session">
                                <div class="iit-session-time">
                                    {{ $session->time_label }}

                                    <small>{{ $session->room ?: $session->event->location }}</small>
                                </div>

                                <div class="iit-session-body">
                                    <h5>{{ $session->title }}</h5>

                                    <p>
                                        <a href="{{ route('events.show', $session->event) }}" class="iit-link">
                                            {{ $session->event->title }}
                                        </a>
                                        @if ($session->description)
                                            — {{ $session->description }}
                                        @endif
                                    </p>

                                    <div class="iit-session-meta">
                                        @if ($session->speaker)
                                            <span>
                                                <i class="fa fa-user"></i>
                                                <a href="{{ route('speakers.show', $session->speaker) }}"
                                                    style="color:#6f8098;">
                                                    {{ $session->speaker->name }}
                                                </a>
                                            </span>
                                        @endif
                                        <span><i class="fa fa-map-marker"></i>{{ $session->room ?: $session->event->location }}</span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endforeach
            @else
                <div class="iit-empty">
                    <i class="fa fa-calendar-o"></i>
                    <h4>Aucune session programmée</h4>
                    <p>Le programme sera publié bientôt.</p>
                    <a href="{{ route('events.index') }}" class="primary-btn" style="margin-top:15px;">Voir les événements</a>
                </div>
            @endif

        </div>
    </section>
@endsection
