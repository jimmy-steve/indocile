<x-app-layout>

    <x-slot name="header">
        <div class="ind-home-masthead">
            <span>INDOCILE / MÉDIA INDÉPENDANT / ÉDITION 001</span>
            <span class="d-none d-md-inline">CULTURE LIBRE. ESPRITS LIBRES.</span>
        </div>
    </x-slot>

    {{-- =========================================
         HERO / COUVERTURE
    ========================================== --}}

    <section class="ind-cover">

        <div class="ind-cover-noise"></div>

        <div class="container-fluid px-4 px-lg-5">

            <div class="ind-cover-top">
                <span>LE WEB HORS DES RANGS.</span>
                <span class="ind-cover-edition">VOL. 01 — DEPUIS 2026</span>
            </div>

            <div class="row align-items-center g-4">

                <div class="col-lg-8">

                    <div class="ind-cover-kicker">
                        <span class="ind-sticker">PAS DE PERMISSION.</span>
                        <span>BIENVENUE CHEZ INDOCILE.</span>
                    </div>

                    <h1 class="ind-cover-title">
                        LE WEB<br>
                        <span class="ind-outline-text">N'EST PAS</span><br>
                        À VENDRE<span class="ind-red">.</span>
                    </h1>

                    <p class="ind-cover-description">
                        Moins de bruit commercial.<br>
                        Plus de culture. Plus de création.<br>
                        Plus de liberté.
                    </p>

                    <div class="ind-cover-actions">

                        <a href="#univers" class="ind-button ind-button-red">
                            EXPLORER LE TERRAIN
                            <i class="bi bi-arrow-down-right"></i>
                        </a>

                        <a href="{{ route('communaute') }}" class="ind-button ind-button-light">
                            REJOINDRE LE MOUVEMENT
                            <i class="bi bi-arrow-up-right"></i>
                        </a>

                    </div>

                </div>

                <div class="col-lg-4">

                    <div class="ind-cover-art">

                        <span class="ind-art-top">DIY / CULTURE / LIBERTÉ</span>

                        <div class="ind-art-symbol">
                            <span>INDO</span>
                            <span class="ind-art-x">X</span>
                            <span>CILE</span>
                        </div>

                        <div class="ind-art-message">
                            FAIS DU BRUIT.<br>
                            PAS DU TRAFIC.
                        </div>

                        <span class="ind-art-bottom">
                            CRÉÉ PAR DES GENS. POUR DES GENS.
                        </span>

                        <span class="ind-art-star">✳</span>

                    </div>

                    <div class="ind-cover-handnote">
                        <span>La liberté ne se met pas à jour.</span>
                        <i class="bi bi-arrow-90deg-down"></i>
                    </div>

                </div>

            </div>

            <div class="ind-cover-bottom">
                <span>001 — INDOCILE</span>
                <span>INDÉPENDANT PAR NATURE.</span>
                <a href="#manifeste">LIRE NOTRE MANIFESTE ↓</a>
            </div>

        </div>

    </section>


    {{-- =========================================
         BANDEAU ANIMÉ
    ========================================== --}}

    <div class="ind-ticker" aria-label="Le manifeste INDOCILE">

        <div class="ind-ticker-track">

            @foreach (range(1, 4) as $i)
                <span>
                    DIY IS NOT DEAD <b>✳</b>
                    LE WEB EST À NOUS <b>✳</b>
                    PAS DE PERMISSION <b>✳</b>
                    RESTE INDOCILE <b>✳</b>
                </span>
            @endforeach

        </div>

    </div>


    {{-- =========================================
         INTRODUCTION
    ========================================== --}}

    <section class="ind-introduction">

        <div class="container-fluid px-4 px-lg-5">

            <div class="row g-4 align-items-start">

                <div class="col-lg-4">

                    <span class="ind-section-label">
                        01 / POURQUOI ON EXISTE
                    </span>

                    <span class="ind-intro-stamp">
                        HORS CADRE
                    </span>

                </div>

                <div class="col-lg-8">

                    <h2 class="ind-heading-xl">
                        ON N'EST PAS<br>
                        ICI POUR <span>FAIRE<br>
                            COMME LES AUTRES.</span>
                    </h2>

                    <p class="ind-intro-copy">
                        INDOCILE est un média indépendant.
                        Un espace pour la musique, la culture,
                        les artistes et les idées qui méritent
                        de circuler.
                    </p>

                    <p class="ind-intro-copy">
                        Pas besoin d'être célèbre.
                        Pas besoin d'être populaire.
                        Il faut simplement avoir quelque chose à partager.
                    </p>

                    <a href="#manifeste" class="ind-text-link">
                        COMPRENDRE NOTRE ESPRIT
                        <i class="bi bi-arrow-right"></i>
                    </a>

                </div>

            </div>

        </div>

    </section>


    {{-- =========================================
         UNIVERS / CATÉGORIES
    ========================================== --}}

    <section id="univers" class="ind-univers-section">

        <div class="container-fluid px-4 px-lg-5">

            <div class="ind-section-topline">
                <span>02 / NOS UNIVERS</span>
                <span>CHOISIS TON TERRAIN.</span>
            </div>

            <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-5">

                <h2 class="ind-heading-xl mb-0">
                    SIX UNIVERS.<br>
                    <span>ZÉRO FRONTIÈRE.</span>
                </h2>

                <p class="ind-section-intro">
                    Des choses à découvrir.<br>
                    Des gens à rencontrer.<br>
                    Des idées à faire circuler.
                </p>

            </div>

            <div class="row g-3">

                <div class="col-md-6 col-xl-4">
                    <a href="{{ route('culture') }}" class="ind-universe-card ind-card-culture">
                        <span class="ind-card-number">01 / CULTURE</span>
                        <div class="ind-card-graphic">
                            <i class="bi bi-eye"></i>
                        </div>
                        <div class="ind-card-content">
                            <h3>LA CULTURE<br>NE DEMANDE PAS<br>LA PERMISSION.</h3>
                            <p>Cinéma, livres, art et contre-culture.</p>
                            <span class="ind-card-link">EXPLORER <i class="bi bi-arrow-up-right"></i></span>
                        </div>
                    </a>
                </div>

                <div class="col-md-6 col-xl-4">
                    <a href="{{ route('musique') }}" class="ind-universe-card ind-card-music">
                        <span class="ind-card-number">02 / MUSIQUE</span>
                        <div class="ind-card-graphic">
                            <i class="bi bi-volume-up"></i>
                        </div>
                        <div class="ind-card-content">
                            <h3>MONTE<br>LE VOLUME.</h3>
                            <p>Scènes indépendantes, albums et découvertes.</p>
                            <span class="ind-card-link">ÉCOUTER <i class="bi bi-arrow-up-right"></i></span>
                        </div>
                    </a>
                </div>

                <div class="col-md-6 col-xl-4">
                    <a href="{{ route('artistes') }}" class="ind-universe-card ind-card-artists">
                        <span class="ind-card-number">03 / ARTISTES</span>
                        <div class="ind-card-graphic">
                            <i class="bi bi-brush"></i>
                        </div>
                        <div class="ind-card-content">
                            <h3>CRÉE.<br>DÉRANGE.<br>RECOMMENCE.</h3>
                            <p>Des gens qui font les choses à leur façon.</p>
                            <span class="ind-card-link">RENCONTRER <i class="bi bi-arrow-up-right"></i></span>
                        </div>
                    </a>
                </div>

                <div class="col-md-6 col-xl-4">
                    <a href="{{ route('fanzines') }}" class="ind-universe-card ind-card-zines">
                        <span class="ind-card-number">04 / FANZINES</span>
                        <div class="ind-card-graphic">
                            <i class="bi bi-journal-richtext"></i>
                        </div>
                        <div class="ind-card-content">
                            <h3>DU PAPIER.<br>DES IDÉES.<br>DU CARACTÈRE.</h3>
                            <p>Publications libres et créations indépendantes.</p>
                            <span class="ind-card-link">FEUILLETER <i class="bi bi-arrow-up-right"></i></span>
                        </div>
                    </a>
                </div>

                <div class="col-md-6 col-xl-4">
                    <a href="{{ route('repertoire') }}" class="ind-universe-card ind-card-directory">
                        <span class="ind-card-number">05 / RÉPERTOIRE</span>
                        <div class="ind-card-graphic">
                            <i class="bi bi-signpost-split"></i>
                        </div>
                        <div class="ind-card-content">
                            <h3>LES BONNES<br>ADRESSES.<br>LES VRAIES.</h3>
                            <p>Lieux, labels, collectifs et initiatives.</p>
                            <span class="ind-card-link">DÉNICHER <i class="bi bi-arrow-up-right"></i></span>
                        </div>
                    </a>
                </div>

                <div class="col-md-6 col-xl-4">
                    <a href="{{ route('communaute') }}" class="ind-universe-card ind-card-community">
                        <span class="ind-card-number">06 / COMMUNAUTÉ</span>
                        <div class="ind-card-graphic">
                            <i class="bi bi-people"></i>
                        </div>
                        <div class="ind-card-content">
                            <h3>SEULS,<br>ON VA VITE.<br>ENSEMBLE, ON VA LOIN.</h3>
                            <p>Des rencontres. Des échanges. Du mouvement.</p>
                            <span class="ind-card-link">NOUS REJOINDRE <i class="bi bi-arrow-up-right"></i></span>
                        </div>
                    </a>
                </div>

            </div>

        </div>

    </section>


    {{-- =========================================
         SÉLECTION ÉDITORIALE
    ========================================== --}}

    <section class="ind-editorial-section">

        <div class="container-fluid px-4 px-lg-5">

            <div class="ind-section-topline">
                <span>03 / À EXPLORER</span>
                <span>LA CURIOSITÉ N'EST PAS UN DÉFAUT.</span>
            </div>

            <div class="row g-4 align-items-stretch">

                <div class="col-lg-7">

                    <div class="ind-editorial-feature">

                        <span class="ind-feature-tag">LE COIN DES CURIEUX</span>

                        <div class="ind-feature-symbol">
                            <span>?</span>
                        </div>

                        <div class="ind-feature-content">

                            <span class="ind-feature-kicker">
                                PAS DE RECETTE. PAS DE MODE D'EMPLOI.
                            </span>

                            <h2>
                                ET SI ON<br>
                                REGARDAIT<br>
                                AILLEURS<span>.</span>
                            </h2>

                            <p>
                                Il existe des artistes à découvrir,
                                des lieux à trouver et des histoires
                                qui ne demandent qu'à être racontées.
                            </p>

                            <a href="{{ route('culture') }}" class="ind-button ind-button-red">
                                PARTIR À LA DÉCOUVERTE
                                <i class="bi bi-arrow-up-right"></i>
                            </a>

                        </div>

                    </div>

                </div>

                <div class="col-lg-5">

                    <div class="ind-editorial-side">

                        <div class="ind-editorial-note">
                            <span>UNE IDÉE À PARTAGER ?</span>
                            <i class="bi bi-lightbulb"></i>
                        </div>

                        <h3>
                            TON TRUC<br>
                            A SA PLACE ICI.
                        </h3>

                        <p>
                            Tu connais un groupe.
                            Tu crées quelque chose.
                            Tu as une histoire à raconter.
                        </p>

                        <a href="{{ route('communaute') }}" class="ind-text-link">
                            FAIS-NOUS DÉCOUVRIR TON UNIVERS
                            <i class="bi bi-arrow-right"></i>
                        </a>

                        <div class="ind-editorial-divider"></div>

                        <span class="ind-handwritten">
                            Pas besoin de permission.
                        </span>

                    </div>

                </div>

            </div>

        </div>

    </section>


    {{-- =========================================
         MANIFESTE
    ========================================== --}}

    <section id="manifeste" class="ind-manifesto-section">

        <div class="container-fluid px-4 px-lg-5">

            <div class="ind-manifesto-top">
                <span>04 / LE MANIFESTE INDOCILE</span>
                <span>À LIRE. À PARTAGER. À VIVRE.</span>
            </div>

            <div class="row g-4 align-items-center">

                <div class="col-lg-8">

                    <h2>
                        ON NE SUIT<br>
                        PAS LE MOUVEMENT.<br>
                        <span>ON LE CRÉE.</span>
                    </h2>

                    <p>
                        On croit aux idées libres.
                        Aux artistes indépendants.
                        Aux gens qui essaient.
                        Aux projets qui commencent dans un sous-sol
                        et finissent par faire du bruit.
                    </p>

                    <p class="ind-manifesto-last">
                        On croit surtout que le Web peut être autre chose.
                    </p>

                </div>

                <div class="col-lg-4">

                    <div class="ind-manifesto-poster">
                        <span>INDOCILE</span>
                        <strong>RESTE<br>LIBRE.</strong>
                        <small>NE DEVIENS PAS UNE COPIE.</small>
                        <div class="ind-manifesto-star">✳</div>
                    </div>

                </div>

            </div>

        </div>

    </section>


    {{-- =========================================
         CTA / COMMUNAUTÉ
    ========================================== --}}

    <section class="ind-join-section">

        <div class="container-fluid px-4 px-lg-5">

            <div class="ind-join-box">

                <div class="ind-join-content">

                    <span class="ind-section-label">
                        05 / À TON TOUR
                    </span>

                    <h2>
                        ASSEZ<br>
                        REGARDÉ.<br>
                        <span>PARTICIPE.</span>
                    </h2>

                    <p>
                        INDOCILE est aussi fait par celles et ceux
                        qui le font vivre.
                    </p>

                    <p>
                        Rejoins la communauté.
                        Fais connaître tes découvertes.
                        Partage tes projets.
                    </p>

                    <div class="ind-cover-actions">

                        <a href="{{ route('communaute') }}" class="ind-button ind-button-red">
                            DÉCOUVRIR LA COMMUNAUTÉ
                            <i class="bi bi-arrow-up-right"></i>
                        </a>

                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="ind-button ind-button-dark">
                                CRÉER MON COMPTE
                                <i class="bi bi-person-plus"></i>
                            </a>
                        @endif

                    </div>

                </div>

                <div class="ind-join-decoration">
                    <span class="ind-join-circle">DO<br>IT<br>YOUR<br>SELF.</span>
                    <span class="ind-join-hand">C'EST À TOI.</span>
                </div>

            </div>

        </div>

    </section>


    {{-- =========================================
         SIGNATURE FINALE
    ========================================== --}}

    <section class="ind-final-section">

        <div class="container-fluid px-4 px-lg-5">

            <span class="ind-final-small">INDOCILE / LE WEB HORS DES RANGS</span>

            <h2>
                RESTE<br>
                <span>INDOCILE.</span>
            </h2>

            <p>
                Le Web est à nous. Fais-en quelque chose.
            </p>

            <a href="{{ route('home') }}" class="ind-final-link">
                RETOUR AU DÉBUT <i class="bi bi-arrow-up-right"></i>
            </a>

        </div>

    </section>

</x-app-layout>
