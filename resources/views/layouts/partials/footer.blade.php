<!-- Footer Section Begin -->
<footer class="footer-section iit-footer">
    <div class="container">
        <div class="row iit-footer-grid">

            <div class="col-lg-4">
                <a href="{{ route('home') }}" class="iit-footer-brand">
                    @include('layouts.partials.logo', ['variant' => 'white', 'size' => 'md'])
                </a>
                <p class="iit-footer-text">
                    Événements de l'IIT Sfax : conférences, ateliers et hackathons.
                </p>

                <div class="ft-social">
                    <a href="{{ config('iit.social.facebook') }}" target="_blank" rel="noopener" aria-label="Facebook">
                        <i class="fa fa-facebook"></i>
                    </a>
                    <a href="{{ config('iit.social.instagram') }}" target="_blank" rel="noopener" aria-label="Instagram">
                        <i class="fa fa-instagram"></i>
                    </a>
                    <a href="{{ config('iit.social.linkedin') }}" target="_blank" rel="noopener" aria-label="LinkedIn">
                        <i class="fa fa-linkedin"></i>
                    </a>
                    <a href="{{ config('iit.social.youtube') }}" target="_blank" rel="noopener" aria-label="YouTube">
                        <i class="fa fa-youtube-play"></i>
                    </a>
                </div>
            </div>

            <div class="col-lg-4">
                <h4 class="iit-footer-title">Navigation</h4>
                <ul class="iit-footer-links">
                    <li><a href="{{ route('home') }}">Accueil</a></li>
                    <li><a href="{{ route('events.index') }}">Événements</a></li>
                    <li><a href="{{ route('about') }}">À propos</a></li>
                    <li><a href="{{ route('speakers.index') }}">Intervenants</a></li>
                    <li><a href="{{ route('schedule') }}">Programme</a></li>
                    <li><a href="{{ route('pricing') }}">Tarifs</a></li>
                    <li><a href="{{ route('posts.index') }}">Actualités</a></li>
                    <li><a href="{{ route('contact') }}">Contact</a></li>
                    <li><a href="{{ route('registrations.create') }}">S'inscrire</a></li>
                </ul>
            </div>

            <div class="col-lg-4">
                <h4 class="iit-footer-title">Nous contacter</h4>
                <ul class="iit-footer-contact">
                    <li><i class="fa fa-map-marker"></i> Route Mharza, Sfax, Tunisie</li>
                    <li><i class="fa fa-envelope"></i> contact@iit.tn</li>
                    <li><i class="fa fa-phone"></i> +216 74 000 000</li>
                </ul>

                <div class="iit-footer-access">
                    @guest
                        <a href="{{ route('login') }}"><i class="fa fa-user"></i> Connexion</a>
                        <a href="{{ route('admin.login') }}"><i class="fa fa-lock"></i> Espace Admin</a>
                    @else
                        <a href="{{ (auth()->user()->isAdmin() || auth()->user()->isOrganizer()) ? route('admin.dashboard') : route('participant.dashboard') }}">
                            <i class="fa fa-dashboard"></i> Mon espace
                        </a>
                    @endguest
                </div>
            </div>
        </div>

        <div class="iit-footer-bottom">
            <p>
                Copyright &copy; {{ date('Y') }}
                <strong>IIT Events</strong> — IIT Sfax.
                Tous droits réservés.
            </p>
            <a href="{{ route('admin.login') }}">Administration</a>
        </div>
    </div>
</footer>
<!-- Footer Section End -->
