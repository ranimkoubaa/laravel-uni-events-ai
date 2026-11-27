@extends('layouts.app')

@section('title', 'Événements - IIT Events')
@section('meta_description', 'Événements de l\'IIT Sfax : conférences, ateliers et hackathons.')

@section('content')
    @include('layouts.partials.breadcrumb', ['title' => 'Événements', 'current' => 'Tous les événements'])

    <section class="iit-section">
        <div class="container">

            <div class="row">
                <div class="col-lg-12">
                    <div class="iit-section-title">
                        <h2>Agenda des événements</h2>
                        <p>Conférences, ateliers et hackathons.</p>
                    </div>
                </div>
            </div>

            <div class="iit-filter-bar">
                <div class="iit-tabs">
                    <a href="{{ route('events.index', ['period' => 'upcoming']) }}"
                        class="{{ $period === 'upcoming' ? 'active' : '' }}">À venir</a>
                    <a href="{{ route('events.index', ['period' => 'past']) }}"
                        class="{{ $period === 'past' ? 'active' : '' }}">Passés</a>
                    <a href="{{ route('events.index', ['period' => 'all']) }}"
                        class="{{ $period === 'all' ? 'active' : '' }}">Tous</a>
                </div>
            </div>

            @if ($events->isNotEmpty())
                <div class="row">
                    @foreach ($events as $event)
                        <div class="col-lg-4 col-md-6">
                            @include('events.partials.card', ['event' => $event])
                        </div>
                    @endforeach
                </div>

                <div class="iit-pagination">
                    {{ $events->links() }}
                </div>
            @else
                <div class="iit-empty">
                    <i class="fa fa-calendar-o"></i>
                    <h4>Aucun événement trouvé</h4>
                    <a href="{{ route('events.index') }}" class="primary-btn" style="margin-top:15px;">
                        Voir les événements
                    </a>
                </div>
            @endif

        </div>
    </section>
@endsection
