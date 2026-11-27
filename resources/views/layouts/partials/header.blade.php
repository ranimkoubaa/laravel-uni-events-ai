<!-- Bandeau supérieur -->
<div class="iit-topbar">
    <div class="container iit-topbar-inner">
        <span class="iit-topbar-info">
            <i class="fa fa-map-marker"></i>
            IIT Sfax
        </span>

        <div class="iit-topbar-actions">
            @auth
                @if (auth()->user()->isAdmin() || auth()->user()->isOrganizer())
                    <a href="{{ route('admin.dashboard') }}">
                        <i class="fa fa-dashboard"></i> Tableau de bord
                    </a>
                @else
                    <a href="{{ route('participant.dashboard') }}">
                        <i class="fa fa-user"></i> Mon espace
                    </a>
                @endif

                <form action="{{ (auth()->user()->isAdmin() || auth()->user()->isOrganizer()) ? route('admin.logout') : route('logout') }}"
                    method="POST" class="iit-topbar-form">
                    @csrf
                    <button type="submit">
                        <i class="fa fa-sign-out"></i> Déconnexion
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}">
                    <i class="fa fa-user"></i> Connexion
                </a>
                <a href="{{ route('admin.login') }}">
                    <i class="fa fa-lock"></i> Espace Admin
                </a>
            @endauth
        </div>
    </div>
</div>

<!-- Header Section Begin -->
<header class="header-section header-normal">
    <div class="container">

        <!-- Logo de l'IIT -->
        <div class="logo">
            <a href="{{ route('home') }}" title="IIT Events - IIT Sfax">
                @include('layouts.partials.logo', ['size' => 'md'])
            </a>
        </div>

        <!-- Navigation Menu -->
        <div class="nav-menu">
            <nav class="mainmenu mobile-menu">
                <ul>
                    <li class="{{ request()->routeIs('home') ? 'active' : '' }}">
                        <a href="{{ route('home') }}">Accueil</a>
                    </li>

                    <li class="{{ request()->routeIs('events.*') ? 'active' : '' }}">
                        <a href="{{ route('events.index') }}">Événements</a>
                    </li>

                    <li class="{{ request()->routeIs('about') ? 'active' : '' }}">
                        <a href="{{ route('about') }}">À propos</a>
                    </li>

                    <li class="{{ request()->routeIs('speakers.*') ? 'active' : '' }}">
                        <a href="{{ route('speakers.index') }}">Intervenants</a>
                    </li>

                    <li class="{{ request()->routeIs('schedule') ? 'active' : '' }}">
                        <a href="{{ route('schedule') }}">Programme</a>
                    </li>

                    <li class="{{ request()->routeIs('pricing') ? 'active' : '' }}">
                        <a href="{{ route('pricing') }}">Tarifs</a>
                    </li>

                    <li class="{{ request()->routeIs('posts.*') ? 'active' : '' }}">
                        <a href="{{ route('posts.index') }}">Actualités</a>
                    </li>

                    <li class="{{ request()->routeIs('contact') ? 'active' : '' }}">
                        <a href="{{ route('contact') }}">Contact</a>
                    </li>
                </ul>
            </nav>

            <!-- Bouton d'inscription -->
            <a href="{{ route('registrations.create') }}" class="primary-btn top-btn">
                <i class="fa fa-ticket"></i>
                S'inscrire
            </a>
        </div>

        <!-- Mobile Menu -->
        <div id="mobile-menu-wrap"></div>

    </div>
</header>
<!-- Header End -->
