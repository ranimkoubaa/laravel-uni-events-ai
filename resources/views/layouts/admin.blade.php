<!doctype html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Administration - IIT Events')</title>

    <link rel="icon" href="{{ asset('assets/img/favicon-iit.png') }}" type="image/png">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Work+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 et icônes du template Rocker -->
    <link href="{{ asset('assets/rocker/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/rocker/css/icons.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/font-awesome.min.css') }}" rel="stylesheet">

    <!-- Styles IIT Events -->
    <link href="{{ asset('assets/css/iit.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/admin.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/agent-chat.css') }}" rel="stylesheet">
    @stack('styles')
</head>

<body class="admin-body">

    @php
        $utilisateur = auth()->user();
        $estAdmin = $utilisateur?->isAdmin() ?? false;
        $demandesOrganisateursEnAttente = $estAdmin
            ? \App\Models\OrganizerRequest::pending()->count()
            : 0;
    @endphp

    <div class="admin-shell">

        <!-- Sidebar -->
        <aside class="admin-sidebar" id="adminSidebar">
            <div class="admin-brand">
                <a href="{{ route('admin.dashboard') }}" aria-label="IIT Events - Tableau de bord">
                    @include('layouts.partials.logo', ['size' => 'sm'])
                </a>
                <button type="button" class="admin-sidebar-close" id="adminSidebarClose" aria-label="Fermer le menu">
                    <i class="bx bx-x"></i>
                </button>
            </div>

            <nav class="admin-nav">
                <span class="admin-nav-label">Accueil</span>
                <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="bx bx-home-circle"></i><span>Tableau de bord</span>
                </a>

                <span class="admin-nav-label">Événements</span>
                <a href="{{ route('admin.events.index') }}" class="{{ request()->routeIs('admin.events.*') ? 'active' : '' }}">
                    <i class="bx bx-calendar-event"></i><span>Événements</span>
                </a>
                <a href="{{ route('admin.registrations.index') }}" class="{{ request()->routeIs('admin.registrations.*') ? 'active' : '' }}">
                    <i class="bx bx-receipt"></i><span>Inscriptions</span>
                </a>
                <a href="{{ route('admin.badges.index') }}" class="{{ request()->routeIs('admin.badges.*') ? 'active' : '' }}">
                    <i class="bx bx-qr"></i><span>Badges</span>
                </a>
                <a href="{{ route('admin.certificats.index') }}" class="{{ request()->routeIs('admin.certificats.*') ? 'active' : '' }}">
                    <i class="bx bx-certification"></i><span>Certificats</span>
                </a>

                @if ($estAdmin)
                    <span class="admin-nav-label">Organisation</span>
                    <a href="{{ route('admin.salles.index') }}" class="{{ request()->routeIs('admin.salles.*') ? 'active' : '' }}">
                        <i class="bx bx-door-open"></i><span>Salles</span>
                    </a>
                    <a href="{{ route('admin.tickets.index') }}" class="{{ request()->routeIs('admin.tickets.*') ? 'active' : '' }}">
                        <i class="bx bx-purchase-tag"></i><span>Formules</span>
                    </a>

                    <span class="admin-nav-label">Administration</span>
                    <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                        <i class="bx bx-user-circle"></i><span>Utilisateurs</span>
                    </a>
                    <a href="{{ route('admin.organizer-requests.index') }}"
                        class="{{ request()->routeIs('admin.organizer-requests.*') ? 'active' : '' }}">
                        <i class="bx bx-user-plus"></i><span>Demandes Organisateurs</span>
                        @if ($demandesOrganisateursEnAttente > 0)
                            <span class="admin-nav-count">{{ $demandesOrganisateursEnAttente }}</span>
                        @endif
                    </a>
                @endif

                <span class="admin-nav-label">Compte</span>
                <a href="{{ route('home') }}" target="_blank" rel="noopener">
                    <i class="bx bx-globe"></i><span>Voir le site</span>
                </a>
                <a href="#" onclick="event.preventDefault(); document.getElementById('admin-logout-form').submit();">
                    <i class="bx bx-log-out-circle"></i><span>Déconnexion</span>
                </a>
            </nav>

            <div class="admin-sidebar-footer">
                © {{ date('Y') }} IIT Events
            </div>
        </aside>

        <!-- Contenu -->
        <div class="admin-main">
            <header class="admin-topbar">
                <button type="button" class="admin-burger" id="adminBurger" aria-label="Ouvrir le menu">
                    <i class="bx bx-menu"></i>
                </button>

                <div class="admin-topbar-title">
                    <strong>@yield('page_title', 'Tableau de bord')</strong>
                    <span>@yield('page_subtitle', 'L\'essentiel en un coup d\'œil')</span>
                </div>

                <div class="admin-topbar-actions">
                    <a href="{{ route('admin.badges.scan') }}" class="admin-topbar-btn" title="Scanner un badge">
                        <i class="bx bx-qr-scan"></i>
                    </a>

                    <a href="{{ route('home') }}" target="_blank" rel="noopener" class="admin-topbar-btn"
                        title="Voir le site">
                        <i class="bx bx-globe"></i>
                    </a>

                    <div class="admin-user">
                        <span class="admin-user-avatar">{{ strtoupper(substr($utilisateur?->prenom ?: $utilisateur?->name ?: 'I', 0, 1)) }}</span>
                        <span class="admin-user-info">
                            <strong>{{ $utilisateur?->nom_complet }}</strong>
                            <small>{{ $utilisateur?->role_label }}</small>
                        </span>
                        @if ($estAdmin)
                            <a href="{{ route('admin.users.edit', $utilisateur->id) }}" class="admin-user-link" title="Mon profil">
                                <i class="bx bx-user"></i>
                            </a>
                        @endif
                    </div>
                </div>
            </header>

            <main class="admin-content">
                @include('layouts.partials.flash')
                @yield('content')
            </main>

            <footer class="admin-footer">
                <span>© {{ date('Y') }} IIT Events</span>
            </footer>
        </div>
    </div>

    <div class="admin-overlay" id="adminOverlay"></div>

    <form id="admin-logout-form" action="{{ route('admin.logout') }}" method="POST" class="d-none">
        @csrf
    </form>

    @include('partials.agent-chat')

    <script src="{{ asset('assets/rocker/js/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/rocker/js/bootstrap.bundle.min.js') }}"></script>
    <script>
        (function () {
            const sidebar = document.getElementById('adminSidebar');
            const overlay = document.getElementById('adminOverlay');
            const burger = document.getElementById('adminBurger');
            const close = document.getElementById('adminSidebarClose');

            function toggleSidebar(open) {
                sidebar.classList.toggle('is-open', open);
                overlay.classList.toggle('is-open', open);
            }

            burger?.addEventListener('click', function () { toggleSidebar(true); });
            close?.addEventListener('click', function () { toggleSidebar(false); });
            overlay?.addEventListener('click', function () { toggleSidebar(false); });

            $(document).on('submit', 'form[data-confirm]', function () {
                return window.confirm($(this).data('confirm'));
            });

            $(document).on('click', '.iit-flash-close', function () {
                $(this).closest('.iit-flash').remove();
            });

            window.setTimeout(function () {
                $('.iit-flash').fadeOut(400);
            }, 6000);
        })();
    </script>
    <script src="{{ asset('assets/js/agent-chat.js') }}" defer></script>
    @stack('scripts')
</body>

</html>
