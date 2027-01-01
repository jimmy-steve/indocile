<x-app-layout>

    <x-slot name="header">
        <div class="fz-header">
            <div class="fz-header-inner">
                <span class="fz-header-kicker">INDOCILE / PUBLICATIONS INDÉPENDANTES</span>
                <span class="fz-header-edition">LE MUR DES IDÉES — VOL. 001</span>
            </div>
        </div>
    </x-slot>

    <main class="fz-page">

        {{-- HERO / COUVERTURE --}}
        <section class="fz-hero">
            <div class="fz-hero-top">
                <span>PUBLICATIONS NON AUTORISÉES</span>
                <span>DIY · TEXTES · CULTURE · OPINIONS</span>
            </div>

            <div class="fz-hero-grid">
                <div class="fz-hero-copy">
                    <div class="fz-overline">
                        <span class="fz-dot"></span>
                        LE COIN DES IRRÉDUCTIBLES
                    </div>

                    <h1>
                        PAS UN<br>
                        <span class="fz-title-outline">MAGAZINE.</span><br>
                        UN <span class="fz-title-red">FANZINE.</span>
                    </h1>

                    <p class="fz-hero-text">
                        Des idées qui dérangent. Des histoires qui restent.
                        Des textes qui ne demandent pas la permission.
                    </p>

                    <div class="fz-hero-actions">
                        <a href="#articles" class="fz-btn fz-btn-red">
                            LIRE LES ARTICLES <i class="bi bi-arrow-down-right"></i>
                        </a>
                        <a href="#contribuer" class="fz-link">
                            PRENDRE LA PLUME <i class="bi bi-arrow-up-right"></i>
                        </a>
                    </div>
                </div>

                <div class="fz-cover-stage">
                    <div class="fz-cover-shadow"></div>

                    <article class="fz-cover">
                        <div class="fz-cover-tape"></div>

                        <div class="fz-cover-top">
                            <span>INDOCILE</span>
                            <span>NO. 001 / ÉDITION LIBRE</span>
                        </div>

                        <div class="fz-cover-logo">
                            <span>LE</span>
                            <span>BRUIT</span>
                            <span class="fz-cover-logo-red">IMPRIMÉ</span>
                        </div>

                        <div class="fz-cover-cutout">
                            PAS<br>
                            DE<br>
                            CENSURE.
                        </div>

                        <div class="fz-cover-bottom">
                            <span>DES MOTS. DU BRUIT. DES GENS.</span>
                            <span>FAIT À LA MAIN.</span>
                        </div>

                        <span class="fz-cover-stamp">DIY<br>OR<br>DIE</span>
                        <span class="fz-cover-star">✳</span>
                    </article>

                    <div class="fz-floating-note">
                        <span>À LIRE.</span>
                        <span>À GARDER.</span>
                        <span>À PARTAGER.</span>
                    </div>
                </div>
            </div>

            <div class="fz-hero-bottom">
                <span>LE PAPIER N'A PAS D'ALGORITHME.</span>
                <span>INDOCILE — DEPUIS LE DÉBUT.</span>
            </div>
        </section>

        {{-- BANDEAU --}}
        <div class="fz-ticker" aria-label="Slogan">
            <div class="fz-ticker-track">
                @foreach (range(1, 4) as $i)
                    <span>
                        ÉCRIRE POUR EXISTER <b>✳</b>
                        PUBLIER SANS PERMISSION <b>✳</b>
                        PENSER AUTREMENT <b>✳</b>
                        RESTER INDOCILE <b>✳</b>
                    </span>
                @endforeach
            </div>
        </div>

        {{-- INTRODUCTION --}}
        <section class="fz-intro">
            <div class="fz-section-index">01 / LE PRINCIPE</div>

            <div class="fz-intro-content">
                <h2>
                    LE MONDE<br>
                    PARLE TROP.<br>
                    <span>ON ÉCRIT MIEUX.</span>
                </h2>

                <div class="fz-intro-description">
                    <p>
                        Le fanzine, c'est la liberté de publier sans attendre
                        l'approbation d'un comité, d'une marque ou d'un algorithme.
                    </p>
                    <p>
                        Ici, on donne de la place aux idées, aux découvertes,
                        aux opinions et aux créations qui méritent d'être lues.
                    </p>
                    <span class="fz-handwritten">Pas besoin d'être célèbre.</span>
                </div>
            </div>
        </section>

        {{-- ARTICLE À LA UNE --}}
        <section class="fz-featured" id="articles">
            <div class="fz-section-heading">
                <div>
                    <span class="fz-section-index">02 / À LA UNE</span>
                    <h2>LE DOSSIER<br><span>INDOCILE.</span></h2>
                </div>
                <span class="fz-issue-mark">SÉLECTION<br>ÉDITORIALE</span>
            </div>

            <article class="fz-feature-card">
                <div class="fz-feature-art">
                    <span class="fz-feature-number">001</span>
                    <div class="fz-feature-art-title">
                        QUI<br>
                        A DIT<br>
                        <span>NON ?</span>
                    </div>
                    <div class="fz-feature-art-footer">
                        UNE AUTRE FAÇON DE VOIR LE MONDE.
                    </div>
                    <span class="fz-feature-cross">✳</span>
                </div>

                <div class="fz-feature-content">
                    <div class="fz-meta">
                        <span>ARTICLE ÉDITORIAL</span>
                        <span>À DÉCOUVRIR</span>
                    </div>

                    <h3>Les idées n'ont pas besoin de permission.</h3>

                    <p>
                        Un espace pour les voix indépendantes, les pensées
                        différentes et les gens qui refusent de rentrer dans le rang.
                    </p>

                    <a href="{{ route('culture') }}" class="fz-read-link">
                        EXPLORER LA CULTURE
                        <i class="bi bi-arrow-up-right"></i>
                    </a>
                </div>
            </article>
        </section>

        {{-- KIOSQUE INDOCILE : FANZINES ET NUMÉROS --}}
        <section class="fz-kiosk" id="kiosque">

            {{-- EN-TÊTE --}}
            <div class="fz-kiosk-heading">

                <div>
                    <span class="fz-section-index">03 / LE KIOSQUE INDOCILE</span>

                    <h2>
                        DU PAPIER.<br>
                        <span>DES IDÉES.</span>
                    </h2>
                </div>

                <div class="fz-kiosk-intro">

                    <p>
                        Des publications indépendantes d'ici et d'ailleurs.
                        Des univers différents, des voix singulières et des
                        créations qui méritent de circuler.
                    </p>

                    <div class="fz-kiosk-stats">

                        <div>
                            <strong>{{ $totalFanzines }}</strong>
                            <span>FANZINES</span>
                        </div>

                        <div>
                            <strong>{{ $totalIssues }}</strong>
                            <span>NUMÉROS</span>
                        </div>

                    </div>

                </div>

            </div>


            {{-- =====================================================
                LES PUBLICATIONS
            ====================================================== --}}

            <div class="fz-kiosk-subheading">

                <h3>LES PUBLICATIONS</h3>

                <span>01 — LE RÉPERTOIRE</span>

            </div>


            @if ($fanzines->isNotEmpty())

                <div class="fz-kiosk-grid">

                    @foreach ($fanzines as $fanzine)
                        @php
                            $fanzineMedia = $fanzine->mediaCollection('cover')->first();

                            $fanzineCover =
                                $fanzineMedia?->url ?:
                                ($fanzine->cover_image
                                    ? \Illuminate\Support\Facades\Storage::disk('public')->url($fanzine->cover_image)
                                    : null);

                            $fanzineUrl = route('fanzines.show', [
                                'fanzine' => $fanzine->slug,
                            ]);
                        @endphp

                        <article class="fz-zine-card">

                            {{-- COUVERTURE CLIQUABLE --}}
                            <a href="{{ $fanzineUrl }}" class="fz-zine-cover"
                                aria-label="Découvrir {{ $fanzine->name }}">

                                @if ($fanzineCover)
                                    <img src="{{ $fanzineCover }}"
                                        alt="{{ $fanzine->cover_image_alt ?: $fanzine->name }}" loading="lazy">
                                @else
                                    <div class="fz-zine-placeholder">

                                        <span>INDOCILE</span>

                                        <strong>{{ $fanzine->name }}</strong>

                                        <small>PUBLICATION INDÉPENDANTE</small>

                                    </div>
                                @endif

                                @if ($fanzine->is_featured)
                                    <span class="fz-zine-featured">
                                        <i class="bi bi-star-fill"></i>
                                        À LA UNE
                                    </span>
                                @endif

                                <span class="fz-card-open">
                                    <i class="bi bi-arrow-up-right"></i>
                                </span>

                            </a>


                            {{-- CONTENU --}}
                            <div class="fz-zine-content">

                                <div class="fz-zine-meta">

                                    <span>
                                        {{ $fanzine->publisher ?: 'ÉDITION INDÉPENDANTE' }}
                                    </span>

                                    <span>
                                        {{ $fanzine->country ?: 'INDÉPENDANT' }}
                                    </span>

                                </div>


                                {{-- TITRE CLIQUABLE --}}
                                <h3>
                                    <a href="{{ $fanzineUrl }}">
                                        {{ $fanzine->name }}
                                    </a>
                                </h3>


                                @if ($fanzine->subtitle)
                                    <div class="fz-zine-subtitle">
                                        {{ $fanzine->subtitle }}
                                    </div>
                                @endif


                                <p>
                                    {{ \Illuminate\Support\Str::limit($fanzine->description, 145) }}
                                </p>


                                <div class="fz-zine-bottom">

                                    <span>
                                        {{ $fanzine->published_issues_count }}

                                        {{ \Illuminate\Support\Str::plural('NUMÉRO', $fanzine->published_issues_count) }}
                                    </span>

                                    <div class="fz-zine-links">

                                        @if ($fanzine->website)
                                            <a href="{{ $fanzine->website }}" target="_blank" rel="noopener noreferrer"
                                                title="Visiter le site officiel">

                                                SITE OFFICIEL
                                                <i class="bi bi-box-arrow-up-right"></i>

                                            </a>
                                        @endif

                                        <a href="{{ $fanzineUrl }}" class="fz-discover-link">

                                            DÉCOUVRIR
                                            <i class="bi bi-arrow-right"></i>

                                        </a>

                                    </div>

                                </div>

                            </div>

                        </article>
                    @endforeach

                </div>
            @else
                <div class="fz-kiosk-empty">

                    <i class="bi bi-journal-richtext"></i>

                    <h3>LE KIOSQUE EST EN PRÉPARATION.</h3>

                    <p>
                        Les premières publications indépendantes seront bientôt
                        présentées ici.
                    </p>

                </div>

            @endif



            {{-- =====================================================
                DERNIERS NUMÉROS
            ====================================================== --}}

            <div class="fz-kiosk-issues">

                <div class="fz-kiosk-subheading">

                    <h3>LES DERNIERS NUMÉROS</h3>

                    <span>02 — LES ÉDITIONS</span>

                </div>


                @if ($latestIssues->isNotEmpty())

                    <div class="fz-issues-grid">

                        @foreach ($latestIssues as $issue)
                            @php
                                $issueMedia = $issue->mediaCollection('cover')->first();

                                $issueCover =
                                    $issueMedia?->url ?:
                                    ($issue->cover_image
                                        ? \Illuminate\Support\Facades\Storage::disk('public')->url($issue->cover_image)
                                        : null);

                                $parentMedia = $issue->fanzine->mediaCollection('cover')->first();

                                $parentCover =
                                    $parentMedia?->url ?:
                                    ($issue->fanzine->cover_image
                                        ? \Illuminate\Support\Facades\Storage::disk('public')->url(
                                            $issue->fanzine->cover_image,
                                        )
                                        : null);

                                $issueCover = $issueCover ?: $parentCover;

                                $issueUrl = route('fanzines.issues.show', [
                                    'fanzine' => $issue->fanzine->slug,
                                    'issue' => $issue->slug,
                                ]);

                                $pdfAvailable =
                                    filled($issue->pdf_file) &&
                                    \Illuminate\Support\Facades\Storage::disk('public')->exists($issue->pdf_file);
                            @endphp


                            <article class="fz-issue-card">

                                {{-- COUVERTURE CLIQUABLE --}}
                                <a href="{{ $issueUrl }}" class="fz-issue-cover"
                                    aria-label="Consulter {{ $issue->title }}">

                                    @if ($issueCover)
                                        <img src="{{ $issueCover }}"
                                            alt="{{ $issue->cover_image_alt ?: $issue->title }}" loading="lazy">
                                    @else
                                        <div class="fz-issue-placeholder">

                                            <span>{{ $issue->fanzine->name }}</span>

                                            <strong>{{ $issue->title }}</strong>

                                            <small>NO. {{ $issue->issue_number }}</small>

                                        </div>
                                    @endif

                                    @if ($issue->is_free)
                                        <span class="fz-issue-free">
                                            GRATUIT
                                        </span>
                                    @endif

                                    <span class="fz-card-open">
                                        <i class="bi bi-arrow-up-right"></i>
                                    </span>

                                </a>


                                {{-- INFORMATIONS DU NUMÉRO --}}
                                <div class="fz-issue-content">

                                    <a href="{{ route('fanzines.show', $issue->fanzine->slug) }}"
                                        class="fz-issue-parent">

                                        {{ $issue->fanzine->name }}

                                    </a>


                                    <h4>
                                        <a href="{{ $issueUrl }}">
                                            {{ $issue->title }}
                                        </a>
                                    </h4>


                                    <div class="fz-issue-details">

                                        @if ($issue->issue_number)
                                            <span>
                                                NO. {{ $issue->issue_number }}
                                            </span>
                                        @endif

                                        @if ($issue->volume_number)
                                            <span>
                                                VOL. {{ $issue->volume_number }}
                                            </span>
                                        @endif

                                        @if ($issue->published_at)
                                            <span>
                                                {{ $issue->published_at->format('Y') }}
                                            </span>
                                        @endif

                                    </div>


                                    @if ($issue->description)
                                        <p>
                                            {{ \Illuminate\Support\Str::limit($issue->description, 100) }}
                                        </p>
                                    @endif


                                    {{-- ACTIONS --}}
                                    <div class="fz-issue-bottom">

                                        @if ($pdfAvailable)
                                            <a href="{{ $issueUrl }}" class="fz-issue-read">

                                                LIRE LE NUMÉRO
                                                <i class="bi bi-book-half"></i>

                                            </a>
                                        @else
                                            <a href="{{ $issueUrl }}" class="fz-issue-read">

                                                DÉCOUVRIR
                                                <i class="bi bi-arrow-right"></i>

                                            </a>

                                            <span class="fz-issue-unavailable">
                                                VERSION IMPRIMÉE
                                            </span>
                                        @endif

                                    </div>

                                </div>

                            </article>
                        @endforeach

                    </div>
                @else
                    <div class="fz-issues-empty">

                        <span>✳</span>

                        <p>
                            Les prochains numéros seront affichés ici.
                        </p>

                    </div>

                @endif

            </div>

        </section>


        {{-- TABLE DE RÉDACTION --}}
        <section class="fz-editorial">
            <div class="fz-editorial-heading">
                <div>
                    <span class="fz-section-index">03 / SUR LA TABLE</span>
                    <h2>À LIRE.<br><span>À DÉCOUVRIR.</span></h2>
                </div>
                <p>
                    Des textes, des idées et des découvertes.
                    Pas de remplissage. Du contenu qui a du fond.
                </p>
            </div>

            <div class="fz-article-grid">

                <article class="fz-article-card fz-card-paper">
                    <div class="fz-article-visual fz-visual-one">
                        <span class="fz-article-category">CULTURE</span>
                        <span class="fz-visual-big">HORS<br>CADRE.</span>
                        <span class="fz-visual-small">PENSER AUTREMENT</span>
                    </div>
                    <div class="fz-article-info">
                        <span class="fz-article-meta">01 — CULTURE INDÉPENDANTE</span>
                        <h3>La culture ne devrait jamais être un produit.</h3>
                        <p>Découvrir, créer, transmettre. Sans demander la permission.</p>
                        <a href="{{ route('culture') }}">EXPLORER <i class="bi bi-arrow-up-right"></i></a>
                    </div>
                </article>

                <article class="fz-article-card fz-card-red">
                    <div class="fz-article-visual fz-visual-two">
                        <span class="fz-article-category">MUSIQUE</span>
                        <span class="fz-visual-big">TURN<br>IT<br>UP!</span>
                        <span class="fz-visual-small">NOISE IS A CHOICE</span>
                    </div>
                    <div class="fz-article-info">
                        <span class="fz-article-meta">02 — SCÈNE ALTERNATIVE</span>
                        <h3>Le bruit est parfois la meilleure réponse.</h3>
                        <p>Des découvertes musicales loin des listes préfabriquées.</p>
                        <a href="{{ route('musique') }}">MONTER LE SON <i class="bi bi-arrow-up-right"></i></a>
                    </div>
                </article>

                <article class="fz-article-card fz-card-dark">
                    <div class="fz-article-visual fz-visual-three">
                        <span class="fz-article-category">CRÉATION</span>
                        <span class="fz-visual-big">MAKE<br>IT<br>YOURSELF.</span>
                        <span class="fz-visual-small">CREATE / REPEAT</span>
                    </div>
                    <div class="fz-article-info">
                        <span class="fz-article-meta">03 — ARTISTES INDÉPENDANTS</span>
                        <h3>Créer sans attendre qu'on te donne une place.</h3>
                        <p>Des artistes, des démarches et des univers singuliers.</p>
                        <a href="{{ route('artistes') }}">RENCONTRER <i class="bi bi-arrow-up-right"></i></a>
                    </div>
                </article>

            </div>
        </section>

        {{-- RUBRIQUES --}}
        <section class="fz-rubrics">
            <div class="fz-section-index">04 / LES RUBRIQUES</div>
            <h2>PLUSIEURS VOIX.<br><span>UN MÊME ESPRIT.</span></h2>

            <div class="fz-rubric-list">
                <a href="{{ route('culture') }}">
                    <span>01</span>
                    <strong>CULTURE</strong>
                    <small>Idées, mouvements, société</small>
                    <i class="bi bi-arrow-up-right"></i>
                </a>
                <a href="{{ route('musique') }}">
                    <span>02</span>
                    <strong>MUSIQUE</strong>
                    <small>Découvertes et scènes alternatives</small>
                    <i class="bi bi-arrow-up-right"></i>
                </a>
                <a href="{{ route('artistes') }}">
                    <span>03</span>
                    <strong>ARTISTES</strong>
                    <small>Les gens derrière les créations</small>
                    <i class="bi bi-arrow-up-right"></i>
                </a>
                <a href="{{ route('repertoire') }}">
                    <span>04</span>
                    <strong>RÉPERTOIRE</strong>
                    <small>Les ressources à connaître</small>
                    <i class="bi bi-arrow-up-right"></i>
                </a>
            </div>
        </section>

        {{-- ARCHIVES --}}
        <section class="fz-archive">
            <div class="fz-archive-paper">
                <div class="fz-archive-top">
                    <span>LES ARCHIVES INDOCILES</span>
                    <span>DEPUIS LE PREMIER MOT</span>
                </div>

                <h2>RIEN<br>N'EST<br><span>JETABLE.</span></h2>

                <p>
                    Les idées vieillissent. Les textes restent.
                    On construit une bibliothèque de découvertes,
                    de réflexions et de créations indépendantes.
                </p>

                <a href="{{ route('culture') }}" class="fz-btn fz-btn-dark">
                    EXPLORER LES UNIVERS
                    <i class="bi bi-arrow-up-right"></i>
                </a>

                <span class="fz-archive-stamp">ARCHIVES<br>OUVERTES</span>
            </div>
        </section>

        {{-- CONTRIBUER --}}
        <section class="fz-contribute" id="contribuer">
            <div class="fz-contribute-mark">✳</div>

            <span class="fz-section-index">05 / À TON TOUR</span>

            <h2>
                T'AS QUELQUE<br>
                CHOSE À <span>DIRE ?</span>
            </h2>

            <p>
                Un texte. Une idée. Une découverte. Une opinion.
                On veut entendre les voix qui ne restent pas dans leur coin.
            </p>

            <a href="{{ route('communaute') }}" class="fz-btn fz-btn-red">
                REJOINDRE LE MOUVEMENT
                <i class="bi bi-arrow-up-right"></i>
            </a>

            <span class="fz-contribute-note">PAS BESOIN DE PERMISSION.</span>
        </section>

        {{-- SIGNATURE --}}
        <footer class="fz-footer">
            <span>INDOCILE — LE WEB HORS DES RANGS.</span>
            <span>FAIT DE MOTS. FAIT DE MONDE.</span>
        </footer>

    </main>

    <style>
        .fz-page {
            --fz-black: #111;
            --fz-red: #d92727;
            --fz-paper: #e8e3d5;
            --fz-white: #f5f2e9;
            --fz-grey: #777268;
            color: var(--fz-black);
            background: var(--fz-white);
            overflow: hidden;
            font-family: 'DM Sans', sans-serif;
        }

        .fz-header {
            background: #111;
            color: var(--fz-paper);
            padding: 12px 5%;
            border-bottom: 3px solid var(--fz-red);
        }

        .fz-header-inner,
        .fz-hero-top,
        .fz-hero-bottom,
        .fz-cover-top,
        .fz-cover-bottom,
        .fz-archive-top {
            display: flex;
            justify-content: space-between;
            gap: 15px;
        }

        .fz-header-kicker,
        .fz-header-edition {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: .75rem;
            font-weight: 900;
            letter-spacing: 2px;
        }

        .fz-hero {
            position: relative;
            padding: 28px 6% 20px;
            color: var(--fz-white);
            background:
                radial-gradient(circle at 20% 30%, #292929 0, transparent 40%),
                #111;
        }

        .fz-hero-top,
        .fz-hero-bottom {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: .72rem;
            font-weight: 800;
            letter-spacing: 2px;
        }

        .fz-hero-top {
            padding-bottom: 17px;
            border-bottom: 1px solid #555;
        }

        .fz-hero-grid {
            display: grid;
            grid-template-columns: 1.15fr .85fr;
            align-items: center;
            gap: 50px;
            max-width: 1450px;
            margin: 55px auto 65px;
        }

        .fz-overline,
        .fz-section-index {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: .8rem;
            font-weight: 900;
            letter-spacing: 3px;
        }

        .fz-overline {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #ccc;
        }

        .fz-dot {
            width: 9px;
            height: 9px;
            background: var(--fz-red);
            border-radius: 50%;
            box-shadow: 0 0 0 5px #d9272730;
        }

        .fz-hero h1 {
            margin: 25px 0;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: clamp(4rem, 8.5vw, 8.5rem);
            font-weight: 900;
            line-height: .78;
            letter-spacing: -5px;
        }

        .fz-title-outline {
            color: transparent;
            -webkit-text-stroke: 2px var(--fz-white);
        }

        .fz-title-red {
            color: var(--fz-red);
        }

        .fz-hero-text {
            max-width: 460px;
            margin: 30px 0;
            color: #c8c4ba;
            font-size: 1.05rem;
            line-height: 1.8;
        }

        .fz-hero-actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 25px;
        }

        .fz-btn {
            display: inline-flex;
            align-items: center;
            gap: 25px;
            padding: 15px 20px;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: .95rem;
            font-weight: 900;
            letter-spacing: 1.5px;
            text-decoration: none;
            transition: .25s ease;
        }

        .fz-btn-red {
            color: white;
            background: var(--fz-red);
            box-shadow: 5px 5px 0 white;
        }

        .fz-btn-red:hover {
            color: white;
            transform: translate(-3px, -3px);
            box-shadow: 8px 8px 0 white;
        }

        .fz-btn-dark {
            color: white;
            background: #111;
            box-shadow: 5px 5px 0 var(--fz-red);
        }

        .fz-btn-dark:hover {
            color: white;
            transform: translate(-3px, -3px);
        }

        .fz-link {
            color: var(--fz-white);
            font-family: 'Barlow Condensed', sans-serif;
            font-weight: 800;
            letter-spacing: 1px;
            text-decoration: none;
            border-bottom: 1px solid var(--fz-red);
            padding-bottom: 5px;
        }

        .fz-cover-stage {
            position: relative;
            max-width: 440px;
            width: 100%;
            margin: auto;
            padding: 20px 20px 30px;
        }

        .fz-cover-shadow {
            position: absolute;
            inset: 30px 5px 10px 45px;
            background: var(--fz-red);
            transform: rotate(7deg);
        }

        .fz-cover {
            position: relative;
            isolation: isolate;
            min-height: 500px;
            padding: 25px;
            overflow: hidden;
            color: #111;
            background:
                repeating-linear-gradient(0deg, transparent 0 3px, #1111110a 3px 4px),
                #e8e3d5;
            border: 2px solid #111;
            box-shadow: 8px 8px 0 #111;
            transform: rotate(-3deg);
            transition: transform .4s ease;
        }

        .fz-cover:hover {
            transform: rotate(0) scale(1.025);
        }

        .fz-cover-tape {
            position: absolute;
            z-index: 4;
            top: -5px;
            left: 35%;
            width: 100px;
            height: 25px;
            background: #d5c79b;
            opacity: .9;
            transform: rotate(4deg);
        }

        .fz-cover-top {
            position: relative;
            z-index: 2;
            font-family: 'Barlow Condensed', sans-serif;
            font-weight: 900;
            font-size: .7rem;
            letter-spacing: 1px;
        }

        .fz-cover-logo {
            position: relative;
            z-index: 2;
            display: flex;
            flex-direction: column;
            margin-top: 45px;
            font-family: 'Permanent Marker', cursive;
            font-size: clamp(3.5rem, 7vw, 5.5rem);
            line-height: .76;
            letter-spacing: -5px;
            transform: rotate(-5deg);
        }

        .fz-cover-logo-red {
            color: var(--fz-red);
            margin-left: 20px;
        }

        .fz-cover-cutout {
            position: relative;
            z-index: 2;
            width: fit-content;
            margin: 30px 0 15px auto;
            padding: 12px 18px;
            color: white;
            background: #111;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 2rem;
            font-weight: 900;
            line-height: .85;
            transform: rotate(4deg);
            box-shadow: 5px 5px 0 var(--fz-red);
        }

        .fz-cover-bottom {
            position: absolute;
            right: 20px;
            bottom: 20px;
            left: 20px;
            padding-top: 12px;
            border-top: 3px solid #111;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: .65rem;
            font-weight: 900;
        }

        .fz-cover-stamp {
            position: absolute;
            z-index: 3;
            bottom: 85px;
            left: 22px;
            padding: 12px;
            color: var(--fz-red);
            border: 4px solid var(--fz-red);
            border-radius: 50%;
            font-family: 'Permanent Marker', cursive;
            font-size: 1rem;
            line-height: .95;
            text-align: center;
            transform: rotate(-15deg);
        }

        .fz-cover-star {
            position: absolute;
            top: 38%;
            right: -15px;
            color: var(--fz-red);
            font-size: 7rem;
            animation: fz-spin 30s linear infinite;
        }

        .fz-floating-note {
            position: absolute;
            z-index: 5;
            right: -15px;
            bottom: 15px;
            display: flex;
            flex-direction: column;
            padding: 12px 15px;
            color: white;
            background: var(--fz-red);
            font-family: 'Permanent Marker', cursive;
            font-size: .8rem;
            line-height: 1.5;
            transform: rotate(5deg);
        }

        .fz-hero-bottom {
            padding-top: 18px;
            border-top: 1px solid #555;
        }

        .fz-ticker {
            overflow: hidden;
            padding: 15px 0;
            color: #111;
            background: var(--fz-red);
            transform: rotate(-1deg) scale(1.02);
            margin-top: -20px;
        }

        .fz-ticker-track {
            display: flex;
            width: max-content;
            animation: fz-ticker 35s linear infinite;
        }

        .fz-ticker-track span {
            flex-shrink: 0;
            padding-right: 35px;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 1.2rem;
            font-weight: 900;
            letter-spacing: 2px;
        }

        .fz-ticker-track b {
            padding: 0 15px;
            color: white;
        }

        .fz-intro,
        .fz-featured,
        .fz-editorial,
        .fz-rubrics {
            padding: 110px 7%;
        }

        .fz-page .fz-section-index {
            color: var(--fz-red);
        }

        .fz-intro-content {
            display: grid;
            grid-template-columns: 1fr .65fr;
            gap: 70px;
            align-items: end;
            margin-top: 40px;
        }

        .fz-intro h2,
        .fz-editorial-heading h2,
        .fz-rubrics h2 {
            margin: 0;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: clamp(3.5rem, 7vw, 7rem);
            font-weight: 900;
            line-height: .82;
            letter-spacing: -3px;
        }

        .fz-intro h2 span,
        .fz-editorial-heading h2 span,
        .fz-rubrics h2 span {
            color: var(--fz-red);
        }

        .fz-intro-description {
            max-width: 460px;
            color: #555;
            font-size: 1rem;
            line-height: 1.9;
        }

        .fz-handwritten {
            display: inline-block;
            margin-top: 10px;
            color: var(--fz-red);
            font-family: 'Rock Salt', cursive;
            font-size: .85rem;
            transform: rotate(-4deg);
        }

        .fz-featured {
            color: var(--fz-white);
            background: #111;
        }

        .fz-section-heading,
        .fz-editorial-heading {
            display: flex;
            justify-content: space-between;
            align-items: end;
            gap: 30px;
            margin-bottom: 55px;
        }

        .fz-section-heading h2 {
            margin: 20px 0 0;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: clamp(3.5rem, 7vw, 7rem);
            font-weight: 900;
            line-height: .8;
        }

        .fz-section-heading h2 span {
            color: var(--fz-red);
        }

        .fz-issue-mark {
            padding: 12px;
            color: var(--fz-red);
            border: 2px solid var(--fz-red);
            font-family: 'Permanent Marker', cursive;
            font-size: .85rem;
            line-height: 1.2;
            text-align: center;
            transform: rotate(8deg);
        }

        .fz-feature-card {
            display: grid;
            grid-template-columns: 1fr 1fr;
            min-height: 430px;
            background: var(--fz-paper);
            color: #111;
        }

        .fz-feature-art {
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: center;
            min-height: 400px;
            padding: 35px;
            overflow: hidden;
            color: #111;
            background: var(--fz-red);
        }

        .fz-feature-number {
            position: absolute;
            top: 20px;
            left: 25px;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 1rem;
            font-weight: 900;
        }

        .fz-feature-art-title {
            position: relative;
            z-index: 2;
            font-family: 'Permanent Marker', cursive;
            font-size: clamp(3.5rem, 6vw, 6rem);
            line-height: .85;
            transform: rotate(-7deg);
        }

        .fz-feature-art-title span {
            color: white;
            text-shadow: 5px 5px 0 #111;
        }

        .fz-feature-art-footer {
            position: absolute;
            bottom: 20px;
            left: 25px;
            font-family: 'Barlow Condensed', sans-serif;
            font-weight: 900;
            letter-spacing: 1px;
        }

        .fz-feature-cross {
            position: absolute;
            top: 20%;
            right: -20px;
            color: #111;
            font-size: 11rem;
            opacity: .2;
        }

        .fz-feature-content {
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: clamp(30px, 5vw, 65px);
        }

        .fz-meta {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            color: var(--fz-red);
            font-family: 'Barlow Condensed', sans-serif;
            font-size: .75rem;
            font-weight: 900;
            letter-spacing: 1px;
        }

        .fz-feature-content h3 {
            margin: 30px 0 15px;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: clamp(2rem, 3vw, 3.4rem);
            font-weight: 900;
            line-height: .95;
        }

        .fz-feature-content p {
            color: #555;
            line-height: 1.8;
        }

        .fz-read-link {
            display: inline-flex;
            align-items: center;
            gap: 15px;
            width: fit-content;
            margin-top: 25px;
            padding-bottom: 7px;
            color: #111;
            border-bottom: 3px solid var(--fz-red);
            font-family: 'Barlow Condensed', sans-serif;
            font-weight: 900;
            text-decoration: none;
        }

        .fz-editorial-heading p {
            max-width: 340px;
            color: #666;
            line-height: 1.8;
        }

        .fz-article-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }

        .fz-article-card {
            min-width: 0;
            border: 1px solid #111;
            box-shadow: 6px 6px 0 #111;
            transition: transform .3s ease, box-shadow .3s ease;
        }

        .fz-article-card:hover {
            transform: translate(-4px, -5px) rotate(-1deg);
            box-shadow: 11px 12px 0 var(--fz-red);
        }

        .fz-card-paper {
            background: var(--fz-paper);
        }

        .fz-card-red {
            background: var(--fz-red);
            color: white;
        }

        .fz-card-dark {
            background: #111;
            color: white;
        }

        .fz-article-visual {
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: center;
            min-height: 260px;
            padding: 25px;
            overflow: hidden;
        }

        .fz-visual-one {
            color: #111;
            background:
                repeating-linear-gradient(135deg, #111 0 2px, transparent 2px 7px),
                #e8e3d5;
        }

        .fz-visual-two {
            color: #111;
            background: #e8e3d5;
        }

        .fz-visual-three {
            color: white;
            background:
                radial-gradient(circle, #777 1px, transparent 1.5px),
                #111;
            background-size: 7px 7px;
        }

        .fz-article-category {
            position: absolute;
            top: 15px;
            left: 15px;
            padding: 5px 8px;
            color: white;
            background: #111;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: .7rem;
            font-weight: 900;
            letter-spacing: 1px;
        }

        .fz-visual-big {
            position: relative;
            z-index: 2;
            font-family: 'Permanent Marker', cursive;
            font-size: clamp(2.3rem, 4vw, 4rem);
            line-height: .85;
            transform: rotate(-5deg);
        }

        .fz-visual-two .fz-visual-big {
            color: var(--fz-red);
            font-size: clamp(2.5rem, 4vw, 4.5rem);
            text-shadow: 3px 3px 0 #111;
        }

        .fz-visual-small {
            position: absolute;
            right: 15px;
            bottom: 15px;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: .7rem;
            font-weight: 900;
            letter-spacing: 1px;
        }

        .fz-article-info {
            padding: 25px;
        }

        .fz-article-meta {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: .7rem;
            font-weight: 900;
            letter-spacing: 1px;
            opacity: .7;
        }

        .fz-article-info h3 {
            margin: 18px 0 12px;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 2rem;
            font-weight: 900;
            line-height: .95;
        }

        .fz-article-info p {
            font-size: .9rem;
            line-height: 1.7;
            opacity: .75;
        }

        .fz-article-info a {
            display: inline-flex;
            gap: 10px;
            margin-top: 15px;
            color: inherit;
            font-family: 'Barlow Condensed', sans-serif;
            font-weight: 900;
            letter-spacing: 1px;
            text-decoration: none;
            border-bottom: 2px solid currentColor;
            padding-bottom: 5px;
        }

        .fz-rubrics {
            color: white;
            background: var(--fz-red);
        }

        .fz-rubrics .fz-section-index {
            color: #111;
        }

        .fz-rubrics h2 {
            margin: 30px 0 55px;
        }

        .fz-rubrics h2 span {
            color: #111;
        }

        .fz-rubric-list {
            border-top: 2px solid #111;
        }

        .fz-rubric-list a {
            display: grid;
            grid-template-columns: 60px 1fr 1fr 35px;
            align-items: center;
            gap: 15px;
            padding: 22px 5px;
            color: white;
            border-bottom: 2px solid #111;
            text-decoration: none;
            transition: padding .25s ease, color .25s ease;
        }

        .fz-rubric-list a:hover {
            padding-left: 20px;
            color: #111;
        }

        .fz-rubric-list a>span {
            font-family: 'Barlow Condensed', sans-serif;
            font-weight: 900;
        }

        .fz-rubric-list strong {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: clamp(1.6rem, 3vw, 2.7rem);
            font-weight: 900;
        }

        .fz-rubric-list small {
            font-size: .85rem;
        }

        .fz-rubric-list i {
            font-size: 1.5rem;
            text-align: right;
        }

        .fz-archive {
            padding: 100px 7%;
            background:
                radial-gradient(circle at 10% 20%, #ddd8ca 0 1px, transparent 2px),
                #d5d0c2;
            background-size: 8px 8px;
        }

        .fz-archive-paper {
            position: relative;
            max-width: 1100px;
            min-height: 500px;
            margin: auto;
            padding: clamp(35px, 7vw, 80px);
            overflow: hidden;
            background: var(--fz-paper);
            border: 2px solid #111;
            box-shadow: 12px 12px 0 #111;
            transform: rotate(-1deg);
        }

        .fz-archive-top {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: .75rem;
            font-weight: 900;
            letter-spacing: 2px;
        }

        .fz-archive h2 {
            position: relative;
            z-index: 2;
            margin: 45px 0 20px;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: clamp(4rem, 9vw, 8rem);
            font-weight: 900;
            line-height: .75;
            letter-spacing: -4px;
        }

        .fz-archive h2 span {
            color: var(--fz-red);
        }

        .fz-archive p {
            position: relative;
            z-index: 2;
            max-width: 470px;
            margin: 30px 0;
            color: #555;
            line-height: 1.8;
        }

        .fz-archive-stamp {
            position: absolute;
            right: 8%;
            bottom: 12%;
            padding: 20px;
            color: var(--fz-red);
            border: 5px solid var(--fz-red);
            font-family: 'Permanent Marker', cursive;
            font-size: 1.4rem;
            line-height: 1;
            text-align: center;
            transform: rotate(12deg);
        }

        .fz-contribute {
            position: relative;
            padding: 120px 7%;
            overflow: hidden;
            color: white;
            background: #111;
            text-align: center;
        }

        .fz-contribute h2 {
            position: relative;
            z-index: 2;
            margin: 30px 0;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: clamp(3.8rem, 9vw, 8rem);
            font-weight: 900;
            line-height: .78;
        }

        .fz-contribute h2 span {
            color: var(--fz-red);
        }

        .fz-contribute p {
            position: relative;
            z-index: 2;
            max-width: 550px;
            margin: 0 auto 35px;
            color: #ccc;
            line-height: 1.8;
        }

        .fz-contribute .fz-btn {
            position: relative;
            z-index: 2;
        }

        .fz-contribute-mark {
            position: absolute;
            top: -100px;
            right: -50px;
            color: #292929;
            font-size: 30rem;
            line-height: 1;
            animation: fz-spin 50s linear infinite;
        }

        .fz-contribute-note {
            display: block;
            margin-top: 35px;
            color: #aaa;
            font-family: 'Rock Salt', cursive;
            font-size: .75rem;
            transform: rotate(-3deg);
        }

        .fz-footer {
            display: flex;
            justify-content: space-between;
            gap: 20px;
            padding: 20px 6%;
            color: var(--fz-paper);
            background: #050505;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: .75rem;
            font-weight: 900;
            letter-spacing: 1.5px;
        }

        @keyframes fz-ticker {
            from {
                transform: translateX(0);
            }

            to {
                transform: translateX(-50%);
            }
        }

        @keyframes fz-spin {
            to {
                transform: rotate(360deg);
            }
        }

        @media (max-width: 991.98px) {

            .fz-hero-grid,
            .fz-intro-content,
            .fz-feature-card {
                grid-template-columns: 1fr;
            }

            .fz-hero-grid {
                gap: 30px;
            }

            .fz-cover-stage {
                max-width: 390px;
            }

            .fz-article-grid {
                grid-template-columns: 1fr 1fr;
            }

            .fz-article-card:last-child {
                grid-column: 1 / -1;
            }
        }

        @media (max-width: 575.98px) {

            .fz-header-inner,
            .fz-hero-top,
            .fz-hero-bottom,
            .fz-footer {
                flex-direction: column;
            }

            .fz-hero {
                padding: 22px 5%;
            }

            .fz-hero-grid {
                margin: 45px auto;
            }

            .fz-hero h1 {
                font-size: clamp(3.5rem, 17vw, 5.5rem);
                letter-spacing: -3px;
            }

            .fz-cover {
                min-height: 430px;
            }

            .fz-cover-logo {
                font-size: 4rem;
            }

            .fz-floating-note {
                right: -5px;
            }

            .fz-intro,
            .fz-featured,
            .fz-editorial,
            .fz-rubrics {
                padding: 75px 6%;
            }

            .fz-intro-content {
                gap: 30px;
            }

            .fz-section-heading,
            .fz-editorial-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .fz-feature-art {
                min-height: 330px;
            }

            .fz-article-grid {
                grid-template-columns: 1fr;
            }

            .fz-article-card:last-child {
                grid-column: auto;
            }

            .fz-rubric-list a {
                grid-template-columns: 30px 1fr 25px;
            }

            .fz-rubric-list small {
                display: none;
            }

            .fz-archive {
                padding: 65px 6%;
            }

            .fz-archive-paper {
                min-height: 520px;
            }

            .fz-archive-stamp {
                right: 7%;
                bottom: 8%;
            }

            .fz-contribute {
                padding: 90px 6%;
            }

            .fz-contribute-mark {
                font-size: 20rem;
            }
        }

        @media (prefers-reduced-motion: reduce) {

            .fz-page *,
            .fz-page *::before,
            .fz-page *::after {
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
                scroll-behavior: auto !important;
                transition-duration: .01ms !important;
            }
        }


        /* =========================================================
   KIOSQUE — LIENS ET INTERACTIONS
========================================================= */

        .fz-zine-cover,
        .fz-issue-cover {
            display: block;
            position: relative;
            overflow: hidden;
            text-decoration: none;
        }

        .fz-zine-cover img,
        .fz-issue-cover img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .45s ease;
        }

        .fz-zine-card:hover .fz-zine-cover img,
        .fz-issue-card:hover .fz-issue-cover img {
            transform: scale(1.045);
        }

        .fz-card-open {
            position: absolute;
            right: 12px;
            bottom: 12px;
            display: grid;
            place-items: center;
            width: 38px;
            height: 38px;
            background: #a52d2d;
            color: #fff;
            font-size: 1.1rem;
            opacity: 0;
            transform: translateY(8px);
            transition: .25s ease;
        }

        .fz-zine-card:hover .fz-card-open,
        .fz-issue-card:hover .fz-card-open {
            opacity: 1;
            transform: translateY(0);
        }

        .fz-zine-content h3 a,
        .fz-issue-content h4 a {
            color: inherit;
            text-decoration: none;
            transition: color .2s ease;
        }

        .fz-zine-content h3 a:hover,
        .fz-issue-content h4 a:hover {
            color: #a52d2d;
        }

        .fz-zine-links {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 14px;
        }

        .fz-zine-links a,
        .fz-issue-read {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            color: #a52d2d;
            font-size: .68rem;
            font-weight: 900;
            text-decoration: none;
            transition: .2s ease;
        }

        .fz-zine-links a:hover,
        .fz-issue-read:hover {
            color: #171717;
            transform: translateX(3px);
        }

        .fz-issue-content h4 a {
            color: inherit;
            text-decoration: none;
        }

        .fz-issue-read {
            padding: 10px 13px;
            background: #a52d2d;
            color: #fff;
        }

        .fz-issue-read:hover {
            background: #171717;
            color: #fff;
        }

        .fz-issue-free {
            position: absolute;
            top: 12px;
            left: 12px;
            padding: 7px 10px;
            background: #e9c46a;
            color: #171717;
            font-size: .62rem;
            font-weight: 900;
            letter-spacing: .08em;
        }

        @media (max-width: 767px) {
            .fz-card-open {
                opacity: 1;
                transform: none;
            }

            .fz-zine-links {
                align-items: flex-start;
                flex-direction: column;
                gap: 10px;
            }
        }
    </style>

</x-app-layout>
