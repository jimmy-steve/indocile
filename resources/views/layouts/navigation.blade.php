<nav class="ind-navigation navbar navbar-expand-lg" aria-label="Navigation principale">

    <div class="container-fluid px-4 px-lg-5">

        <a href="{{ url('/') }}" class="ind-nav-mobile-brand d-lg-none">
            INDOCILE<span>.</span>
        </a>

        <button class="navbar-toggler ind-nav-toggler" type="button" data-bs-toggle="collapse"
            data-bs-target="#indocileNavigation" aria-controls="indocileNavigation" aria-expanded="false"
            aria-label="Ouvrir le menu">
            <i class="bi bi-list"></i>
        </button>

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
                    <a href="{{ url('/fanzines') }}" class="nav-link {{ request()->is('fanzines*') ? 'active' : '' }}">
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
                    <a href="{{ url('/design') }}" class="nav-link {{ request()->is('design*') ? 'active' : '' }}">
                        Design
                    </a>
                </li>

            </ul>

            <div class="ind-nav-extra ms-lg-auto">
                <a href="#" aria-label="Rechercher">
                    <i class="bi bi-search"></i>
                </a>

                <span class="ind-nav-status">
                    <span class="ind-status-dot"></span>
                    LE WEB EST À NOUS
                </span>
            </div>

        </div>

    </div>

</nav>
