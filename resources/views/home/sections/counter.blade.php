<!-- Counter Section Begin -->
<section class="counter-section bg-gradient">
    <div class="container">
        <div class="row">

            <div class="col-lg-4">
                <div class="counter-text">
                    <span>Prochain événement IIT</span>
                    <h3>
                        @if($nextEvent)
                            {{ $nextEvent->title }}

                            <br />
                            <a href="{{ route('events.show', $nextEvent) }}" class="iit-white iit-small">
                                Voir l'événement <i class="fa fa-arrow-right"></i>
                            </a>
                        @else
                            Prochain événement
                            <br />
                            à venir
                        @endif
                    </h3>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="cd-timer" id="countdown"
                    data-countdown="{{ $nextEvent?->start_date?->format('Y/m/d H:i:s') }}">

                    <div class="cd-item">
                        <span>00</span>
                        <p>Jours</p>
                    </div>

                    <div class="cd-item">
                        <span>00</span>
                        <p>Heures</p>
                    </div>

                    <div class="cd-item">
                        <span>00</span>
                        <p>Minutes</p>
                    </div>

                    <div class="cd-item">
                        <span>00</span>
                        <p>Secondes</p>
                    </div>

                </div>

                <div class="iit-stats">
                    <div class="iit-stat">
                        <strong>{{ $stats['events'] }}</strong>
                        <span>Événements</span>
                    </div>
                    <div class="iit-stat">
                        <strong>{{ $stats['speakers'] }}</strong>
                        <span>Intervenants</span>
                    </div>
                    <div class="iit-stat">
                        <strong>{{ $stats['participants'] }}</strong>
                        <span>Participants</span>
                    </div>
                    <div class="iit-stat">
                        <strong>{{ $stats['subscribers'] }}</strong>
                        <span>Abonnés</span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
<!-- Counter Section End -->
