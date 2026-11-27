<!-- Team Member Section Begin -->
<section class="team-member-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="section-title">
                    <h2>Nos intervenants</h2>
                    <p>
                        Enseignants et experts qui animent les événements de l'IIT.
                    </p>
                </div>
            </div>
        </div>
    </div>

    @forelse($speakers as $speaker)
        <div class="member-item set-bg"
            data-setbg="{{ $speaker->photo_url }}">

            <div class="mi-social">
                <div class="mi-social-inner bg-gradient">
                    <a href="{{ $speaker->facebook ?: '#' }}" aria-label="Facebook" @if($speaker->facebook) target="_blank" rel="noopener" @endif><i class="fa fa-facebook"></i></a>
                    <a href="{{ $speaker->twitter ?: '#' }}" aria-label="X / Twitter" @if($speaker->twitter) target="_blank" rel="noopener" @endif><i class="fa fa-twitter"></i></a>
                    <a href="{{ $speaker->linkedin ?: '#' }}" aria-label="LinkedIn" @if($speaker->linkedin) target="_blank" rel="noopener" @endif><i class="fa fa-linkedin"></i></a>
                </div>
            </div>

            <div class="mi-text">
                <h5>
                    <a href="{{ route('speakers.show', $speaker) }}" style="color:#0d1b3e;">
                        {{ $speaker->name }}

                    </a>
                </h5>
                <span>{{ $speaker->role }}</span>
            </div>
        </div>
    @empty
        <div class="container">
            <div class="iit-empty">
                <i class="fa fa-users"></i>
                <h4>Aucun intervenant</h4>
                <p>Ils seront annoncés ici.</p>
            </div>
        </div>
    @endforelse

    @if($speakers->isNotEmpty())
        <div class="container text-center" style="padding-top:40px;">
            <a href="{{ route('speakers.index') }}" class="primary-btn">Tous les intervenants</a>
        </div>
    @endif
</section>
<!-- Team Member Section End -->
