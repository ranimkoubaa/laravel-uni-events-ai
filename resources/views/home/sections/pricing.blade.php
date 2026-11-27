<!-- Pricing Section Begin -->
<section class="pricing-section set-bg spad" data-setbg="{{ asset('assets/img/pricing-bg.jpg') }}">
    <div class="container">

        <div class="row">
            <div class="col-lg-12">
                <div class="section-title">
                    <h2>Formules d'inscription</h2>
                    <p>Choisissez votre formule d'inscription.</p>
                </div>
            </div>
        </div>

        <div class="row justify-content-center">

            @forelse($ticketTypes as $ticket)
                <div class="col-lg-4 col-md-8">
                    <div class="price-item {{ $ticket->is_featured ? 'top-rated' : '' }}">

                        @if($ticket->is_featured)
                            <div class="tr-tag">
                                <i class="fa fa-star"></i>
                            </div>
                        @endif

                        <h4>{{ $ticket->name }}</h4>

                        <div class="pi-price">
                            <h2><span>DT</span>{{ number_format((float) $ticket->price, 0, ',', ' ') }}</h2>
                        </div>

                        <ul>
                            @foreach($ticket->features ?? [] as $feature)
                                <li>{{ $feature }}</li>
                            @endforeach
                        </ul>

                        <a href="{{ route('registrations.create') }}" class="price-btn">
                            {{ (float) $ticket->price === 0.0 ? 'Découvrir les événements' : 'S\'inscrire' }}

                            <span class="arrow_right"></span>
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-lg-8">
                    <div class="iit-empty">
                        <i class="fa fa-ticket"></i>
                        <h4>Formules à venir</h4>
                        <p>Les tarifs seront publiés ici.</p>
                    </div>
                </div>
            @endforelse

        </div>

        <div class="row justify-content-center" style="margin-top:35px;">
            <div class="col-lg-8 text-center">
                <a href="{{ route('pricing') }}" class="iit-btn-outline" style="border-color:#ffffff;color:#ffffff;">
                    Voir les tarifs
                </a>
            </div>
        </div>
    </div>
</section>
<!-- Pricing Section End -->
