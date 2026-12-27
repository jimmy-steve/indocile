<x-app-layout>

    <x-slot name="header">
        <div class="ind-dashboard-header container">
            <div>
                <div class="ind-dashboard-eyebrow">
                    <span class="ind-status-dot"></span>
                    INDOCILE / ESPACE MEMBRE
                </div>
                <h1>TABLEAU DE <span>BORD.</span></h1>
                <p>Ton espace de contrôle. Tes découvertes. Ton univers indépendant.</p>
            </div>

            <div class="ind-dashboard-header-actions">
                <span class="ind-dashboard-date">
                    <i class="bi bi-calendar3"></i>
                    {{ now()->translatedFormat('d F Y') }}
                </span>
                <a href="{{ route('home') }}" class="ind-dashboard-site-link">
                    <i class="bi bi-arrow-up-right"></i>
                    VOIR LE SITE
                </a>
            </div>
        </div>
    </x-slot>

    @php
        $user = auth()->user();
        $hour = now()->hour;

        $greeting = match (true) {
            $hour < 12 => 'BON MATIN',
            $hour < 18 => 'BON APRÈS-MIDI',
            default => 'BON SOIR',
        };
    @endphp

    <div class="ind-dashboard container">

        {{-- INTRODUCTION --}}
        <section class="ind-dashboard-welcome">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <div class="ind-section-index">001 / TON ESPACE PERSONNEL</div>
                    <h2>{{ $greeting }}, {{ strtoupper($user->name) }}.</h2>
                    <p>
                        Bienvenue dans ton quartier général INDOCILE.
                        Ici, tu peux gérer ton profil, explorer la communauté
                        et suivre tes activités.
                    </p>
                </div>

                <div class="col-lg-4 text-lg-end">
                    <div class="ind-member-card">
                        <div class="ind-member-avatar">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                        <div class="ind-member-info">
                            <strong>{{ $user->name }}</strong>
                            <span>MEMBRE INDOCILE</span>
                        </div>
                        <i class="bi bi-patch-check-fill"></i>
                    </div>
                </div>
            </div>
        </section>

        {{-- STATISTIQUES --}}
        <section class="ind-dashboard-stats">
            <div class="row g-3">

                <div class="col-6 col-xl-3">
                    <div class="ind-stat-card">
                        <div class="ind-stat-top">
                            <span>MON COMPTE</span>
                            <i class="bi bi-person-circle"></i>
                        </div>
                        <div class="ind-stat-value">01</div>
                        <div class="ind-stat-bottom">PROFIL PERSONNEL</div>
                    </div>
                </div>

                <div class="col-6 col-xl-3">
                    <div class="ind-stat-card ind-stat-red">
                        <div class="ind-stat-top">
                            <span>COMMUNAUTÉ</span>
                            <i class="bi bi-people"></i>
                        </div>
                        <div class="ind-stat-value">—</div>
                        <div class="ind-stat-bottom">CONNEXIONS</div>
                    </div>
                </div>

                <div class="col-6 col-xl-3">
                    <div class="ind-stat-card">
                        <div class="ind-stat-top">
                            <span>CONTRIBUTIONS</span>
                            <i class="bi bi-pencil-square"></i>
                        </div>
                        <div class="ind-stat-value">—</div>
                        <div class="ind-stat-bottom">MES PUBLICATIONS</div>
                    </div>
                </div>

                <div class="col-6 col-xl-3">
                    <div class="ind-stat-card">
                        <div class="ind-stat-top">
                            <span>EXPLORATION</span>
                            <i class="bi bi-compass"></i>
                        </div>
                        <div class="ind-stat-value">∞</div>
                        <div class="ind-stat-bottom">DÉCOUVERTES À FAIRE</div>
                    </div>
                </div>

            </div>
        </section>

        {{-- CONTENU PRINCIPAL --}}
        <section class="ind-dashboard-main">
            <div class="row g-4">

                {{-- COLONNE PRINCIPALE --}}
                <div class="col-lg-8">

                    {{-- ACCÈS RAPIDES --}}
                    <div class="ind-dashboard-section">
                        <div class="ind-dashboard-section-heading">
                            <div>
                                <span class="ind-section-index">002 / NAVIGATION</span>
                                <h3>MON QUARTIER GÉNÉRAL<span>.</span></h3>
                            </div>
                            <span class="ind-section-number">04 MODULES</span>
                        </div>

                        <div class="row g-3">

                            <div class="col-md-6">
                                <a href="{{ route('profile.edit') }}" class="ind-dashboard-module">
                                    <div class="ind-module-icon">
                                        <i class="bi bi-person-gear"></i>
                                    </div>
                                    <div class="ind-module-content">
                                        <span>01 / IDENTITÉ</span>
                                        <h4>MON PROFIL</h4>
                                        <p>Informations personnelles et paramètres de compte.</p>
                                    </div>
                                    <i class="bi bi-arrow-up-right ind-module-arrow"></i>
                                </a>
                            </div>

                            <div class="col-md-6">
                                <a href="{{ route('home') }}" class="ind-dashboard-module">
                                    <div class="ind-module-icon">
                                        <i class="bi bi-newspaper"></i>
                                    </div>
                                    <div class="ind-module-content">
                                        <span>02 / CULTURE</span>
                                        <h4>ACTUALITÉS</h4>
                                        <p>Explore les nouvelles et les découvertes indépendantes.</p>
                                    </div>
                                    <i class="bi bi-arrow-up-right ind-module-arrow"></i>
                                </a>
                            </div>

                            <div class="col-md-6">
                                <a href="{{ route('home') }}" class="ind-dashboard-module">
                                    <div class="ind-module-icon">
                                        <i class="bi bi-music-note-beamed"></i>
                                    </div>
                                    <div class="ind-module-content">
                                        <span>03 / SON</span>
                                        <h4>UNIVERS MUSICAL</h4>
                                        <p>Découvre les artistes, les sons et les scènes alternatives.</p>
                                    </div>
                                    <i class="bi bi-arrow-up-right ind-module-arrow"></i>
                                </a>
                            </div>

                            <div class="col-md-6">
                                <a href="{{ route('home') }}" class="ind-dashboard-module">
                                    <div class="ind-module-icon">
                                        <i class="bi bi-globe2"></i>
                                    </div>
                                    <div class="ind-module-content">
                                        <span>04 / EXPLORATION</span>
                                        <h4>RÉPERTOIRE WEB</h4>
                                        <p>Pars à la découverte des sites qui sortent des rangs.</p>
                                    </div>
                                    <i class="bi bi-arrow-up-right ind-module-arrow"></i>
                                </a>
                            </div>

                        </div>
                    </div>

                    {{-- ESPACE COMMUNAUTAIRE --}}
                    <div class="ind-community-banner">
                        <div class="ind-community-content">
                            <span>003 / LA COMMUNAUTÉ</span>
                            <h3>LE WEB EST À NOUS<span>.</span></h3>
                            <p>
                                INDOCILE est un espace de découverte, de partage
                                et de liberté. Fais partie du mouvement.
                            </p>
                            <a href="{{ route('home') }}">
                                EXPLORER INDOCILE
                                <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                        <div class="ind-community-symbol">I.</div>
                    </div>

                </div>

                {{-- COLONNE SECONDAIRE --}}
                <div class="col-lg-4">

                    {{-- ÉTAT DU COMPTE --}}
                    <div class="ind-dashboard-side-panel">
                        <div class="ind-side-panel-heading">
                            <span>004 / MON COMPTE</span>
                            <i class="bi bi-shield-check"></i>
                        </div>

                        <div class="ind-account-status">
                            <div class="ind-account-status-icon">
                                <i class="bi bi-check-lg"></i>
                            </div>
                            <div>
                                <strong>COMPTE ACTIF</strong>
                                <span>Ton espace est accessible.</span>
                            </div>
                        </div>

                        <div class="ind-account-detail">
                            <span>MEMBRE DEPUIS</span>
                            <strong>{{ $user->created_at?->translatedFormat('d F Y') ?? '—' }}</strong>
                        </div>

                        <div class="ind-account-detail">
                            <span>ADRESSE COURRIEL</span>
                            <strong>{{ $user->email }}</strong>
                        </div>

                        <div class="ind-account-detail">
                            <span>VÉRIFICATION</span>
                            <strong>
                                @if ($user->hasVerifiedEmail())
                                    <span class="ind-verified">VÉRIFIÉ</span>
                                @else
                                    <span class="ind-unverified">À VÉRIFIER</span>
                                @endif
                            </strong>
                        </div>

                        <a href="{{ route('profile.edit') }}" class="ind-side-panel-link">
                            GÉRER MON COMPTE
                            <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>

                    {{-- MESSAGE INDOCILE --}}
                    <div class="ind-dashboard-quote">
                        <div class="ind-quote-mark">“</div>
                        <blockquote>
                            Le Web n'a pas été créé pour rentrer dans le rang.
                        </blockquote>
                        <span>LA PHILOSOPHIE INDOCILE</span>
                    </div>

                    {{-- LIENS UTILES --}}
                    <div class="ind-dashboard-links">
                        <span class="ind-section-index">005 / LIENS RAPIDES</span>

                        <a href="{{ route('profile.edit') }}">
                            <i class="bi bi-sliders"></i>
                            Paramètres du profil
                            <i class="bi bi-arrow-up-right"></i>
                        </a>

                        <a href="{{ route('home') }}">
                            <i class="bi bi-house"></i>
                            Retour à l'accueil
                            <i class="bi bi-arrow-up-right"></i>
                        </a>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit">
                                <i class="bi bi-box-arrow-right"></i>
                                Déconnexion
                                <i class="bi bi-arrow-right"></i>
                            </button>
                        </form>
                    </div>

                </div>
            </div>
        </section>

        {{-- PIED DE PAGE --}}
        <footer class="ind-dashboard-footer">
            <span>INDOCILE / TON ESPACE, TES RÈGLES.</span>
            <span>LE WEB HORS DES RANGS. © {{ date('Y') }}</span>
        </footer>

    </div>

</x-app-layout>
