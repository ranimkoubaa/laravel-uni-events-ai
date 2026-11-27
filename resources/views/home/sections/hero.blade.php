<!-- Hero Section Begin -->
<section class="hero-section set-bg" data-setbg="{{ asset('assets/img/hero.jpg') }}">
    <div class="container">
        <div class="row">

            <div class="col-lg-7">
                <div class="hero-text">

                    <span>Institut International de Technologie - Sfax</span>

                    @if ($nextEvent)
                        <div class="iit-hero-badge">
                            <i class="fa fa-calendar"></i>
                            Prochain événement : {{ $nextEvent->title }} — {{ $nextEvent->date_label }}
                        </div>
                    @endif

                    <h2>
                        Les événements
                        <br />
                        de l'IIT
                    </h2>

                    <p>
                        Conférences, ateliers et rencontres à l'IIT.
                        Inscrivez-vous en ligne.
                    </p>

                    <a href="{{ route('events.index') }}" class="primary-btn">
                        Voir les événements
                    </a>

                </div>
            </div>

            <div class="col-lg-5">
                <img src="{{ asset('assets/img/hero-right.png') }}" alt="IIT Events">
            </div>

        </div>
    </div>
</section>
<!-- Hero Section End -->
