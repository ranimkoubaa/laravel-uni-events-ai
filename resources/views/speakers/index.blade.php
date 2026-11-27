@extends('layouts.app')

@section('title', 'Intervenants - IIT Events')
@section('meta_description', 'Enseignants et experts qui animent les événements de l\'IIT.')

@section('content')
    @include('layouts.partials.breadcrumb', ['title' => 'Intervenants', 'current' => 'Nos intervenants'])

    <section class="iit-section">
        <div class="container">

            <div class="row align-items-end">
                <div class="col-lg-7">
                    <div class="iit-section-title">
                        <h2>Nos intervenants</h2>
                        <p>Enseignants et experts qui animent nos événements.</p>
                    </div>
                </div>

                <div class="col-lg-5">
                    <form action="{{ route('speakers.index') }}" method="GET" class="iit-filter-bar" style="margin-bottom:30px;">
                        <div class="d-flex" style="gap:10px;">
                            <input type="text" name="q" value="{{ request('q') }}" class="form-control"
                                placeholder="Rechercher un intervenant...">
                            <button type="submit" class="primary-btn" style="padding:11px 22px;white-space:nowrap;">
                                <i class="fa fa-search"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            @if ($speakers->isNotEmpty())
                <div class="row">
                    @foreach ($speakers as $speaker)
                        <div class="col-lg-4 col-md-6">
                            <div class="iit-speaker-card">
                                <a href="{{ route('speakers.show', $speaker) }}"
                                    class="iit-speaker-photo set-bg"
                                    data-setbg="{{ $speaker->photo_url }}"></a>

                                <div class="iit-speaker-body">
                                    <h5>
                                        <a href="{{ route('speakers.show', $speaker) }}">{{ $speaker->name }}</a>
                                    </h5>
                                    <span class="speaker-role">{{ $speaker->role }}</span>

                                    <p class="iit-small iit-muted">
                                        {{ Str::limit($speaker->bio, 105) }}
                                    </p>

                                    <div class="speaker-socials">
                                        @if ($speaker->facebook)
                                            <a href="{{ $speaker->facebook }}" target="_blank" rel="noopener" aria-label="Facebook"><i class="fa fa-facebook"></i></a>
                                        @endif
                                        @if ($speaker->linkedin)
                                            <a href="{{ $speaker->linkedin }}" target="_blank" rel="noopener" aria-label="LinkedIn"><i class="fa fa-linkedin"></i></a>
                                        @endif
                                        @if ($speaker->twitter)
                                            <a href="{{ $speaker->twitter }}" target="_blank" rel="noopener" aria-label="X / Twitter"><i class="fa fa-twitter"></i></a>
                                        @endif
                                        @if ($speaker->email)
                                            <a href="mailto:{{ $speaker->email }}" aria-label="Email"><i class="fa fa-envelope"></i></a>
                                        @endif
                                    </div>

                                    <div class="iit-small" style="margin-top:14px;">
                                        <a href="{{ route('speakers.show', $speaker) }}" class="iit-link">
                                            {{ $speaker->events_count }} événement(s)
                                            <i class="fa fa-arrow-right"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="iit-pagination">
                    {{ $speakers->links() }}
                </div>
            @else
                <div class="iit-empty">
                    <i class="fa fa-users"></i>
                    <h4>Aucun intervenant trouvé</h4>
                    <p>Essayez une autre recherche.</p>
                    <a href="{{ route('speakers.index') }}" class="primary-btn" style="margin-top:15px;">Voir tous les intervenants</a>
                </div>
            @endif

        </div>
    </section>
@endsection
