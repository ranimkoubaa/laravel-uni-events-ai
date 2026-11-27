<!-- Schedule Section Begin -->
<section class="schedule-section spad" id="schedule">
    <div class="container">

        <!-- Section Title -->
        <div class="row">
            <div class="col-lg-12">
                <div class="section-title">
                    <h2>Programme de l'IIT</h2>
                    <p>
                        Conférences, ateliers et activités de l'IIT.
                    </p>
                </div>
            </div>
        </div>

        @if($programme->isNotEmpty())
            <div class="row">
                <div class="col-lg-12">

                    <div class="schedule-tab">

                        <!-- Navigation des jours -->
                        <ul class="nav nav-tabs" role="tablist">
                            @foreach($programme as $index => $jour)
                                <li class="nav-item">
                                    <a class="nav-link {{ $index == 0 ? 'active' : '' }}"
                                        data-toggle="tab"
                                        href="#tabs-{{ $index + 1 }}"
                                        role="tab">

                                        <h5>Jour {{ $index + 1 }}</h5>
                                        <p>{{ $jour['date']->locale('fr')->translatedFormat('d F Y') }}</p>

                                    </a>
                                </li>
                            @endforeach
                        </ul>

                        <!-- Contenu des programmes -->
                        <div class="tab-content">
                            @foreach($programme as $index => $jour)
                                <div class="tab-pane {{ $index == 0 ? 'active' : '' }}"
                                    id="tabs-{{ $index + 1 }}"
                                    role="tabpanel">

                                    @foreach($jour['sessions'] as $session)
                                        <div class="st-content">
                                            <div class="container">
                                                <div class="row">

                                                    <!-- Image -->
                                                    <div class="col-lg-3">
                                                        <div class="sc-pic">
                                                            <a href="{{ route('events.show', $session->event) }}">
                                                                <img src="{{ $session->event->image_url }}"
                                                                    alt="{{ $session->event->title }}">
                                                            </a>
                                                        </div>
                                                    </div>

                                                    <!-- Informations -->
                                                    <div class="col-lg-5">
                                                        <div class="sc-text">
                                                            <h4>{{ $session->title }}</h4>

                                                            <ul>
                                                                <li>
                                                                    <i class="fa fa-calendar"></i>
                                                                    {{ $session->event->title }}

                                                                </li>

                                                                <li>
                                                                    <i class="fa fa-user"></i>
                                                                    {{ $session->speaker?->name ?? 'Intervenant IIT' }}

                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </div>

                                                    <!-- Horaire et lieu -->
                                                    <div class="col-lg-4">
                                                        <ul class="sc-widget">
                                                            <li>
                                                                <i class="fa fa-clock-o"></i>
                                                                {{ $session->time_label }}

                                                            </li>

                                                            <li>
                                                                <i class="fa fa-map-marker"></i>
                                                                {{ $session->room ?: $session->event->location }}

                                                            </li>
                                                        </ul>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                    @endforeach

                                </div>
                            @endforeach
                        </div>
                    </div>

                </div>
            </div>

            <div class="text-center" style="padding-top:35px;">
                <a href="{{ route('schedule') }}" class="primary-btn">Programme complet</a>
            </div>
        @else
            <div class="iit-empty">
                <i class="fa fa-calendar-o"></i>
                <h4>Programme à venir</h4>
                <p>Voir les événements à venir.</p>
                <a href="{{ route('events.index') }}" class="primary-btn" style="margin-top:15px;">Voir les événements</a>
            </div>
        @endif

    </div>
</section>
<!-- Schedule Section End -->
