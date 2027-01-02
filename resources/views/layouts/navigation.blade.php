<nav class="ind-navigation navbar navbar-expand-xl" aria-label="Navigation principale">

    <div class="container-fluid px-3 px-lg-5">

        {{-- IDENTITÉ --}}
        <a href="{{ url('/') }}" class="ind-nav-brand">
            <span class="ind-brand-name">INDOCILE<span>.</span></span>
            <span class="ind-brand-baseline">LE WEB HORS DES RANGS.</span>
        </a>

        {{-- MOBILE --}}
        <div class="ind-nav-mobile-actions">

            @auth
                <a href="{{ route('notifications.index') }}" class="ind-nav-notification" aria-label="Mes notifications">

                    <i class="bi bi-bell"></i>

                    @php
                        $unreadNotificationsCount = auth()->user()->unreadNotifications()->count();
                    @endphp

                    @if ($unreadNotificationsCount > 0)
                        <span class="ind-nav-notification-badge">
                            {{ $unreadNotificationsCount > 99 ? '99+' : $unreadNotificationsCount }}
                        </span>
                    @endif
                </a>
            @endauth

            <button class="navbar-toggler ind-nav-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#indocileNavigation" aria-controls="indocileNavigation" aria-expanded="false"
                aria-label="Ouvrir le menu">

                <i class="bi bi-list"></i>
            </button>

        </div>

        {{-- NAVIGATION --}}
        <div class="collapse navbar-collapse" id="indocileNavigation">

            <ul class="navbar-nav ind-nav-list">

                <li class="nav-item">
                    <a href="{{ url('/') }}" class="nav-link {{ request()->is('/') ? 'active' : '' }}">
                        ACCUEIL
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ url('/culture') }}" class="nav-link {{ request()->is('culture*') ? 'active' : '' }}">
                        CULTURE
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ url('/musique') }}" class="nav-link {{ request()->is('musique*') ? 'active' : '' }}">
                        MUSIQUE
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ url('/artistes') }}" class="nav-link {{ request()->is('artistes*') ? 'active' : '' }}">
                        ARTISTES
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ url('/fanzines') }}"
                        class="nav-link {{ request()->is('fanzines*') ? 'active' : '' }}">
                        FANZINES
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ url('/repertoire') }}"
                        class="nav-link {{ request()->is('repertoire*') ? 'active' : '' }}">
                        RÉPERTOIRE
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ url('/communaute') }}"
                        class="nav-link {{ request()->is('communaute*') ? 'active' : '' }}">
                        COMMUNAUTÉ
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ url('/agenda') }}"
                        class="nav-link ind-nav-agenda {{ request()->is('agenda*') ? 'active' : '' }}">
                        <i class="bi bi-calendar-event"></i>
                        AGENDA
                    </a>
                </li>

            </ul>

            {{-- ACTIONS --}}
            <div class="ind-nav-extra ms-xl-auto">

                {{-- RECHERCHE --}}
                <form action="{{ route('search') }}" method="GET" class="ind-nav-search-form">

                    <label for="indNavSearch" class="visually-hidden">
                        Rechercher sur INDOCILE
                    </label>

                    <input id="indNavSearch" type="search" name="q" value="{{ request('q') }}"
                        placeholder="RECHERCHER..." aria-label="Rechercher sur INDOCILE">

                    <button type="submit" aria-label="Lancer la recherche">
                        <i class="bi bi-search"></i>
                    </button>

                </form>

                {{-- NOTIFICATIONS --}}
                @auth
                    <a href="{{ route('notifications.index') }}"
                        class="ind-nav-notification ind-nav-desktop-notification {{ request()->routeIs('notifications.*') ? 'active' : '' }}"
                        aria-label="Mes notifications">

                        <i class="bi bi-bell"></i>

                        @if ($unreadNotificationsCount > 0)
                            <span class="ind-nav-notification-badge">
                                {{ $unreadNotificationsCount > 99 ? '99+' : $unreadNotificationsCount }}
                            </span>
                        @endif

                    </a>
                @endauth

                {{-- COMPTE --}}
                <div class="dropdown ind-account-dropdown">

                    @auth

                        <button class="ind-account-trigger" type="button" data-bs-toggle="dropdown" aria-expanded="false">

                            <span class="ind-account-avatar">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </span>

                            <span class="ind-account-label">
                                <small>ESPACE PERSONNEL</small>
                                {{ auth()->user()->name }}
                            </span>

                            <i class="bi bi-chevron-down ind-account-chevron"></i>

                        </button>

                        <div class="dropdown-menu dropdown-menu-end ind-account-menu">

                            <div class="ind-account-menu-heading">
                                <span class="ind-menu-eyebrow">BIENVENUE DANS LE MOUVEMENT</span>
                                <strong>{{ auth()->user()->name }}</strong>
                                <span>MEMBRE INDOCILE</span>
                            </div>

                            <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                <i class="bi bi-person"></i>
                                Mon profil
                            </a>

                            @if (Route::has('dashboard'))
                                <a class="dropdown-item" href="{{ route('dashboard') }}">
                                    <i class="bi bi-grid"></i>
                                    Mon espace
                                </a>
                            @endif

                            <div class="ind-account-menu-divider"></div>

                            @if (auth()->user()->isAdmin())
                                <a class="dropdown-item {{ request()->is('admin*') ? 'active' : '' }}"
                                    href="{{ route('admin.dashboard') }}">
                                    <i class="bi bi-shield-lock"></i>
                                    Administration
                                    <i class="bi bi-arrow-up-right ms-auto"></i>
                                </a>
                            @endif

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf

                                <button type="submit" class="dropdown-item ind-logout-item">
                                    <i class="bi bi-box-arrow-right"></i>
                                    Déconnexion
                                </button>
                            </form>

                        </div>
                    @else
                        <button class="ind-account-trigger ind-account-guest" type="button" data-bs-toggle="dropdown"
                            aria-expanded="false">

                            <span class="ind-account-avatar">
                                <i class="bi bi-person"></i>
                            </span>

                            <span class="ind-account-label">
                                <small>REJOIGNEZ LE MOUVEMENT</small>
                                MON ESPACE
                            </span>

                            <i class="bi bi-chevron-down ind-account-chevron"></i>

                        </button>

                        <div class="dropdown-menu dropdown-menu-end ind-account-menu">

                            <div class="ind-account-menu-heading">
                                <span class="ind-menu-eyebrow">LE WEB EST À NOUS.</span>
                                <strong>ENTREZ DANS LA COMMUNAUTÉ.</strong>
                                <span>Un espace pour les esprits indépendants.</span>
                            </div>

                            <a class="dropdown-item ind-login-item" href="{{ route('login') }}">
                                <i class="bi bi-box-arrow-in-right"></i>
                                Se connecter
                                <i class="bi bi-arrow-up-right ms-auto"></i>
                            </a>

                            @if (Route::has('register'))
                                <a class="dropdown-item ind-register-item" href="{{ route('register') }}">
                                    <i class="bi bi-person-plus"></i>
                                    Créer un compte
                                    <i class="bi bi-arrow-up-right ms-auto"></i>
                                </a>
                            @endif

                            <div class="ind-account-menu-divider"></div>

                            <div class="ind-account-menu-footer">
                                PAS DE PUB. PAS DE FRONTIÈRES. JUSTE DU WEB LIBRE.
                            </div>

                        </div>

                    @endauth

                </div>

            </div>

            {{-- SIGNATURE --}}
            <div class="ind-nav-mobile-signature">
                <span>INDOCILE — MÉDIA CULTUREL INDÉPENDANT</span>
                <span>LE WEB EST À NOUS.</span>
            </div>

        </div>

    </div>

</nav>
