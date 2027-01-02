<x-app-layout>

    <x-slot name="header">
        <div class="ind-culture-header">
            <span>INDOCILE / LES UNIVERS</span>
            <span class="ind-culture-header-right">CULTURE INDÉPENDANTE — 001</span>
        </div>
    </x-slot>

    <main class="ind-culture">

        {{-- INTRODUCTION --}}
        <section class="ind-culture-hero">
            <div class="ind-culture-hero-inner">
                <div class="ind-culture-kicker">
                    <span class="ind-culture-dot"></span>
                    LE CONTRE-COURANT CULTUREL
                </div>

                <h1>
                    LA CULTURE<br>
                    <span>N'EST PAS</span><br>
                    À VENDRE.
                </h1>

                <div class="ind-culture-hero-bottom">
                    <p>
                        Des idées qui dérangent. Des créations qui sortent du cadre.
                        Des voix qu'on n'entend pas assez.
                    </p>

                    <a href="#selection" class="ind-culture-button">
                        EXPLORER LA CULTURE
                        <i class="bi bi-arrow-down-right"></i>
                    </a>
                </div>

                <div class="ind-culture-stamp">
                    <span>NO</span>
                    <span>MAINSTREAM</span>
                    <span>✳ DIY ✳</span>
                </div>
            </div>

            <div class="ind-culture-vertical">FAIS TA PROPRE CULTURE — RESTE INDOCILE</div>
        </section>

        {{-- BANDEAU --}}
        <div class="ind-culture-ticker">
            <div class="ind-culture-ticker-track">
                @foreach (range(1, 4) as $i)
                    <span>
                        CULTURE LIBRE <b>✳</b>
                        CRÉATION INDÉPENDANTE <b>✳</b>
                        AUCUNE AUTORISATION REQUISE <b>✳</b>
                    </span>
                @endforeach
            </div>
        </div>

        {{-- INTRO --}}
        <section class="ind-culture-intro">
            <div>
                <span class="ind-culture-label">01 / POUR LES CURIEUX</span>
                <h2>
                    PAS BESOIN<br>
                    D'ÊTRE <span>À LA MODE.</span>
                </h2>
            </div>

            <div class="ind-culture-intro-copy">
                <p>
                    La culture ne se résume pas aux tendances du moment.
                    Elle vit dans les petites salles, les ateliers, les pages
                    photocopiées et les idées qui refusent de disparaître.
                </p>
                <p>
                    Ici, on met en lumière les découvertes, les initiatives
                    et les créations qui méritent qu'on s'y attarde.
                </p>
            </div>
        </section>

        {{-- SÉLECTION DES ARTICLES --}}
        <section class="ind-culture-selection" id="selection">

            <div class="ind-culture-section-heading">
                <div>
                    <span class="ind-culture-label">02 / LE MAGAZINE INDÉPENDANT</span>
                    <h2>
                        NOS DERNIÈRES <span>PUBLICATIONS.</span>
                    </h2>
                </div>

                <a href="{{ route('articles.index') }}" class="ind-culture-issue">
                    VOIR TOUS LES ARTICLES
                    <i class="bi bi-arrow-up-right"></i>
                </a>
            </div>

            @if ($cultureArticles->isNotEmpty())

                <div class="ind-culture-feature-grid">

                    @foreach ($cultureArticles as $article)
                        <article
                            class="ind-culture-feature
                    {{ $loop->first ? 'ind-culture-feature-main' : '' }}">

                            <a href="{{ route('articles.show', $article->slug) }}" class="ind-culture-article-link">

                                <div
                                    class="ind-culture-feature-art
                            {{ $loop->first ? 'ind-culture-art-one' : ($loop->iteration === 2 ? 'ind-culture-art-two' : 'ind-culture-art-three') }}">

                                    @if ($article->featured_image)
                                        <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($article->featured_image) }}"
                                            alt="{{ $article->featured_image_alt ?: $article->title }}"
                                            class="ind-culture-article-image" loading="lazy">
                                    @else
                                        <span class="ind-culture-art-number">
                                            {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                                        </span>

                                        <span class="ind-culture-art-word">
                                            {{ $article->category?->name ?? 'CULTURE' }}
                                        </span>

                                        <span class="ind-culture-art-symbol">✳</span>
                                    @endif

                                    @if ($article->is_featured)
                                        <span class="ind-culture-article-featured">
                                            <i class="bi bi-star-fill"></i>
                                            À LA UNE
                                        </span>
                                    @endif

                                    <span class="ind-culture-article-read">
                                        LIRE L'ARTICLE
                                        <i class="bi bi-arrow-up-right"></i>
                                    </span>

                                </div>

                                <div class="ind-culture-card-meta">
                                    <span>
                                        {{ strtoupper($article->category?->name ?? 'CULTURE') }}
                                    </span>

                                    <span>
                                        {{ $article->published_at?->translatedFormat('d M Y') }}
                                    </span>
                                </div>

                                <h3>{{ $article->title }}</h3>

                                @if ($article->subtitle)
                                    <p>{{ $article->subtitle }}</p>
                                @elseif($article->excerpt)
                                    <p>{{ \Illuminate\Support\Str::limit($article->excerpt, 160) }}</p>
                                @endif

                                <span class="ind-culture-article-cta">
                                    DÉCOUVRIR L'ARTICLE
                                    <i class="bi bi-arrow-right"></i>
                                </span>

                            </a>

                        </article>
                    @endforeach

                </div>

                <div class="ind-culture-all-articles">
                    <div>
                        <span class="ind-culture-label">LE MAGAZINE INDOCILE</span>
                        <strong>{{ $totalArticles }} PUBLICATION(S)</strong>
                    </div>

                    <a href="{{ route('articles.index') }}" class="ind-culture-button">
                        EXPLORER TOUS LES ARTICLES
                        <i class="bi bi-arrow-up-right"></i>
                    </a>
                </div>
            @else
                <div class="ind-culture-empty">
                    <span class="ind-culture-empty-symbol">✳</span>

                    <h3>LE CONTENU SE PRÉPARE.</h3>

                    <p>
                        Nos premières publications arrivent bientôt.
                        En attendant, explore les autres univers INDOCILE.
                    </p>

                </div>

            @endif

        </section>

        {{-- RUBRIQUES --}}
        <section class="ind-culture-categories">
            <div class="ind-culture-section-heading">
                <div>
                    <span class="ind-culture-label">03 / NOS TERRITOIRES</span>
                    <h2>EXPLORE <span>LES UNIVERS.</span></h2>
                </div>
            </div>

            <div class="ind-culture-category-list">

                <a href="{{ route('musique') }}" class="ind-culture-category">
                    <span class="ind-culture-category-number">01</span>
                    <span class="ind-culture-category-title">MUSIQUE</span>
                    <span class="ind-culture-category-description">Du son. Du vrai.</span>
                    <i class="bi bi-arrow-up-right"></i>
                </a>

                <a href="{{ route('artistes') }}" class="ind-culture-category">
                    <span class="ind-culture-category-number">02</span>
                    <span class="ind-culture-category-title">ARTISTES</span>
                    <span class="ind-culture-category-description">Les gens derrière les idées.</span>
                    <i class="bi bi-arrow-up-right"></i>
                </a>

                <a href="{{ route('fanzines') }}" class="ind-culture-category">
                    <span class="ind-culture-category-number">03</span>
                    <span class="ind-culture-category-title">FANZINES</span>
                    <span class="ind-culture-category-description">Du papier. Des opinions.</span>
                    <i class="bi bi-arrow-up-right"></i>
                </a>

                <a href="{{ route('repertoire') }}" class="ind-culture-category">
                    <span class="ind-culture-category-number">04</span>
                    <span class="ind-culture-category-title">RÉPERTOIRE</span>
                    <span class="ind-culture-category-description">Les bonnes adresses.</span>
                    <i class="bi bi-arrow-up-right"></i>
                </a>

            </div>
        </section>

        {{-- MANIFESTE --}}
        <section class="ind-culture-manifesto">
            <div class="ind-culture-manifesto-inner">
                <span class="ind-culture-label">04 / NOTRE POSITION</span>

                <h2>
                    LA CULTURE<br>
                    SE VIT.<br>
                    <span>ELLE NE SE CONSOMME PAS.</span>
                </h2>

                <p>
                    Soutiens les créateurs. Découvre les indépendants.
                    Partage ce qui te fait vibrer.
                </p>

                <a href="{{ route('communaute') }}" class="ind-culture-button ind-culture-button-light">
                    REJOINDRE LE MOUVEMENT
                    <i class="bi bi-arrow-up-right"></i>
                </a>
            </div>

            <div class="ind-culture-manifesto-mark">IND.</div>
        </section>

        {{-- FOOTER CTA --}}
        <section class="ind-culture-bottom">
            <span>LE WEB HORS DES RANGS.</span>
            <h2>RESTE <span>INDOCILE.</span></h2>

            <a href="{{ route('home') }}" class="ind-culture-bottom-link">
                RETOUR À L'ACCUEIL
                <i class="bi bi-arrow-up-right"></i>
            </a>
        </section>

    </main>

    <style>
        /* ==========================================
           INDOCILE — PAGE CULTURE
        ========================================== */

        .ind-culture {
            --culture-black: #111;
            --culture-red: #d92727;
            --culture-paper: #e8e3d5;
            --culture-white: #f5f2e9;
            --culture-grey: #777268;
            background: var(--culture-paper);
            color: var(--culture-black);
            font-family: var(--ind-body, 'DM Sans', sans-serif);
            overflow: hidden;
        }

        .ind-culture-header {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 12px 5%;
            background: var(--culture-black);
            color: var(--culture-white);
            font-family: var(--ind-display, sans-serif);
            font-size: .75rem;
            font-weight: 800;
            letter-spacing: 2px;
        }

        .ind-culture-header-right {
            color: #aaa;
            text-align: right;
        }

        .ind-culture-hero {
            position: relative;
            min-height: 650px;
            padding: 100px 8% 75px;
            background: var(--culture-black);
            color: var(--culture-white);
            isolation: isolate;
        }

        .ind-culture-hero::before {
            content: "";
            position: absolute;
            inset: 0;
            z-index: -1;
            opacity: .13;
            background-image: repeating-linear-gradient(0deg,
                    transparent,
                    transparent 3px,
                    #fff 3px,
                    #fff 4px);
            pointer-events: none;
        }

        .ind-culture-hero-inner {
            position: relative;
            max-width: 1100px;
            margin: auto;
        }

        .ind-culture-kicker,
        .ind-culture-label {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-family: var(--ind-display, sans-serif);
            font-size: .85rem;
            font-weight: 800;
            letter-spacing: 2px;
        }

        .ind-culture-dot {
            width: 9px;
            height: 9px;
            border-radius: 50%;
            background: var(--culture-red);
            box-shadow: 0 0 0 5px rgba(217, 39, 39, .2);
        }

        .ind-culture-hero h1 {
            margin: 35px 0 40px;
            font-family: var(--ind-marker, cursive);
            font-size: clamp(4rem, 10vw, 9rem);
            line-height: .88;
            letter-spacing: -5px;
            transform: rotate(-2deg);
        }

        .ind-culture-hero h1 span {
            color: var(--culture-red);
            -webkit-text-stroke: 1px var(--culture-red);
        }

        .ind-culture-hero-bottom {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 30px;
            max-width: 800px;
            margin-top: 65px;
        }

        .ind-culture-hero-bottom p {
            max-width: 390px;
            margin: 0;
            color: #c4c0b6;
            font-size: 1.05rem;
            line-height: 1.8;
        }

        .ind-culture-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 22px;
            padding: 16px 22px;
            border: 2px solid var(--culture-red);
            background: var(--culture-red);
            color: white;
            font-family: var(--ind-display, sans-serif);
            font-size: .95rem;
            font-weight: 900;
            letter-spacing: 1px;
            text-decoration: none;
            transition: .25s ease;
        }

        .ind-culture-button:hover {
            background: transparent;
            color: white;
            transform: translateY(-4px);
            box-shadow: 5px 5px 0 var(--culture-red);
        }

        .ind-culture-stamp {
            position: absolute;
            top: 20px;
            right: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            width: 130px;
            height: 130px;
            border: 3px solid var(--culture-red);
            border-radius: 50%;
            color: var(--culture-red);
            font-family: var(--ind-marker, cursive);
            font-size: 1rem;
            line-height: 1.5;
            transform: rotate(12deg);
        }

        .ind-culture-stamp span:nth-child(2) {
            font-size: .65rem;
        }

        .ind-culture-vertical {
            position: absolute;
            top: 50%;
            right: 22px;
            color: #888;
            font-family: var(--ind-display, sans-serif);
            font-size: .65rem;
            font-weight: 800;
            letter-spacing: 3px;
            writing-mode: vertical-rl;
            transform: translateY(-50%);
        }

        /* TICKER */

        .ind-culture-ticker {
            overflow: hidden;
            padding: 15px 0;
            background: var(--culture-red);
            color: white;
            transform: rotate(-1deg) scale(1.02);
            margin-top: -20px;
        }

        .ind-culture-ticker-track {
            display: flex;
            width: max-content;
            animation: ind-culture-ticker 35s linear infinite;
        }

        .ind-culture-ticker-track span {
            flex-shrink: 0;
            padding-right: 30px;
            font-family: var(--ind-display, sans-serif);
            font-size: 1.15rem;
            font-weight: 900;
            letter-spacing: 2px;
        }

        .ind-culture-ticker-track b {
            padding: 0 15px;
            color: var(--culture-black);
        }

        @keyframes ind-culture-ticker {
            to {
                transform: translateX(-50%);
            }
        }

        /* INTRO */

        .ind-culture-intro {
            display: grid;
            grid-template-columns: 1.1fr .9fr;
            gap: 70px;
            max-width: 1200px;
            margin: auto;
            padding: 125px 35px;
        }

        .ind-culture-label {
            color: var(--culture-red);
        }

        .ind-culture-intro h2,
        .ind-culture-section-heading h2 {
            margin: 25px 0 0;
            font-family: var(--ind-display, sans-serif);
            font-size: clamp(3rem, 6vw, 5.5rem);
            font-weight: 900;
            line-height: .9;
            letter-spacing: -3px;
        }

        .ind-culture-intro h2 span,
        .ind-culture-section-heading h2 span {
            color: var(--culture-red);
        }

        .ind-culture-intro-copy {
            align-self: end;
            max-width: 470px;
            padding-bottom: 5px;
        }

        .ind-culture-intro-copy p {
            color: #555148;
            font-size: 1rem;
            line-height: 1.9;
        }

        /* SÉLECTION */

        .ind-culture-selection {
            padding: 100px 7%;
            background: var(--culture-white);
        }

        .ind-culture-section-heading {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 25px;
            max-width: 1250px;
            margin: 0 auto 55px;
        }

        .ind-culture-issue {
            padding: 9px 13px;
            border: 1px solid var(--culture-black);
            font-family: var(--ind-display, sans-serif);
            font-size: .75rem;
            font-weight: 900;
            letter-spacing: 1px;
            transform: rotate(-2deg);
        }

        .ind-culture-feature-grid {
            display: grid;
            grid-template-columns: 1.2fr 1fr 1fr;
            gap: 25px;
            max-width: 1250px;
            margin: auto;
        }

        .ind-culture-feature {
            min-width: 0;
        }

        .ind-culture-feature-art {
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: center;
            min-height: 310px;
            padding: 30px;
            overflow: hidden;
            background: var(--culture-paper);
            border: 1px solid #ccc5b5;
            box-shadow: 5px 5px 0 var(--culture-black);
            transition: .3s ease;
        }

        .ind-culture-feature:hover .ind-culture-feature-art {
            transform: translate(-4px, -4px) rotate(-1deg);
            box-shadow: 10px 10px 0 var(--culture-red);
        }

        .ind-culture-art-one {
            background: var(--culture-red);
            color: white;
        }

        .ind-culture-art-two {
            background: var(--culture-black);
            color: white;
            transform: rotate(1deg);
        }

        .ind-culture-art-three {
            background: #d5c79b;
            color: var(--culture-black);
            transform: rotate(-1deg);
        }

        .ind-culture-art-number {
            position: absolute;
            top: 15px;
            left: 18px;
            font-family: var(--ind-display, sans-serif);
            font-size: .8rem;
            font-weight: 900;
        }

        .ind-culture-art-word {
            position: relative;
            z-index: 1;
            font-family: var(--ind-marker, cursive);
            font-size: clamp(2.8rem, 5vw, 5rem);
            line-height: .9;
            transform: rotate(-5deg);
        }

        .ind-culture-art-note {
            margin-top: 20px;
            font-family: var(--ind-display, sans-serif);
            font-size: 1rem;
            font-weight: 900;
            letter-spacing: 3px;
        }

        .ind-culture-art-symbol {
            position: absolute;
            right: 10px;
            bottom: -30px;
            font-size: 10rem;
            line-height: 1;
            opacity: .2;
            transform: rotate(15deg);
        }

        .ind-culture-card-meta {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            margin: 30px 0 15px;
            color: var(--culture-red);
            font-family: var(--ind-display, sans-serif);
            font-size: .72rem;
            font-weight: 900;
            letter-spacing: 1px;
        }

        .ind-culture-card-meta span:last-child {
            color: var(--culture-grey);
        }

        .ind-culture-feature h3 {
            margin-bottom: 12px;
            font-family: var(--ind-display, sans-serif);
            font-size: 1.7rem;
            font-weight: 900;
            line-height: 1;
        }

        .ind-culture-feature p {
            color: #625e55;
            font-size: .9rem;
            line-height: 1.7;
        }

        .ind-culture-coming {
            display: inline-block;
            margin-top: 8px;
            padding: 6px 9px;
            border: 1px dashed #aaa;
            color: var(--culture-grey);
            font-family: var(--ind-display, sans-serif);
            font-size: .7rem;
            font-weight: 800;
            letter-spacing: 1px;
        }

        /* CATÉGORIES */

        .ind-culture-categories {
            padding: 120px 7%;
            background: var(--culture-paper);
        }

        .ind-culture-category-list {
            max-width: 1250px;
            margin: auto;
            border-top: 2px solid var(--culture-black);
        }

        .ind-culture-category {
            display: grid;
            grid-template-columns: 70px 1fr 250px 35px;
            align-items: center;
            gap: 20px;
            padding: 25px 10px;
            border-bottom: 2px solid var(--culture-black);
            color: var(--culture-black);
            text-decoration: none;
            transition: .25s ease;
        }

        .ind-culture-category:hover {
            padding-left: 25px;
            padding-right: 20px;
            background: var(--culture-red);
            color: white;
        }

        .ind-culture-category-number {
            font-family: var(--ind-display, sans-serif);
            font-weight: 900;
            color: var(--culture-red);
        }

        .ind-culture-category:hover .ind-culture-category-number {
            color: white;
        }

        .ind-culture-category-title {
            font-family: var(--ind-display, sans-serif);
            font-size: clamp(2rem, 4vw, 3.5rem);
            font-weight: 900;
            line-height: 1;
        }

        .ind-culture-category-description {
            color: var(--culture-grey);
            font-size: .9rem;
        }

        .ind-culture-category:hover .ind-culture-category-description {
            color: white;
        }

        .ind-culture-category i {
            font-size: 1.5rem;
        }

        /* MANIFESTE */

        .ind-culture-manifesto {
            position: relative;
            padding: 115px 8%;
            overflow: hidden;
            background: var(--culture-red);
            color: white;
        }

        .ind-culture-manifesto-inner {
            position: relative;
            z-index: 1;
            max-width: 1100px;
            margin: auto;
        }

        .ind-culture-manifesto .ind-culture-label {
            color: white;
        }

        .ind-culture-manifesto h2 {
            margin: 35px 0;
            font-family: var(--ind-marker, cursive);
            font-size: clamp(2.8rem, 7vw, 6.5rem);
            line-height: .95;
            transform: rotate(-2deg);
        }

        .ind-culture-manifesto h2 span {
            color: var(--culture-black);
        }

        .ind-culture-manifesto p {
            max-width: 470px;
            margin-bottom: 30px;
            color: rgba(255, 255, 255, .85);
            line-height: 1.8;
        }

        .ind-culture-button-light {
            border-color: white;
            background: white;
            color: var(--culture-black);
        }

        .ind-culture-button-light:hover {
            color: white;
        }

        .ind-culture-manifesto-mark {
            position: absolute;
            right: 3%;
            bottom: -110px;
            color: rgba(0, 0, 0, .1);
            font-family: var(--ind-marker, cursive);
            font-size: 25rem;
            transform: rotate(-12deg);
        }

        /* BAS DE PAGE */

        .ind-culture-bottom {
            padding: 90px 25px;
            background: var(--culture-black);
            color: white;
            text-align: center;
        }

        .ind-culture-bottom>span {
            color: #aaa;
            font-family: var(--ind-display, sans-serif);
            font-size: .8rem;
            font-weight: 800;
            letter-spacing: 3px;
        }

        .ind-culture-bottom h2 {
            margin: 20px 0 30px;
            font-family: var(--ind-marker, cursive);
            font-size: clamp(3rem, 8vw, 7rem);
        }

        .ind-culture-bottom h2 span {
            color: var(--culture-red);
        }

        .ind-culture-bottom-link {
            display: inline-flex;
            align-items: center;
            gap: 15px;
            padding-bottom: 7px;
            border-bottom: 2px solid var(--culture-red);
            color: white;
            font-family: var(--ind-display, sans-serif);
            font-weight: 900;
            letter-spacing: 1px;
            text-decoration: none;
        }

        .ind-culture-bottom-link:hover {
            color: var(--culture-red);
        }

        /* RESPONSIVE */

        @media (max-width: 900px) {
            .ind-culture-hero {
                min-height: 570px;
                padding: 90px 7%;
            }

            .ind-culture-stamp,
            .ind-culture-vertical {
                display: none;
            }

            .ind-culture-intro {
                grid-template-columns: 1fr;
                gap: 35px;
                padding: 90px 7%;
            }

            .ind-culture-feature-grid {
                grid-template-columns: 1fr 1fr;
            }

            .ind-culture-feature-main {
                grid-column: 1 / -1;
            }

            .ind-culture-feature-main .ind-culture-feature-art {
                min-height: 360px;
            }
        }

        @media (max-width: 575px) {
            .ind-culture-header {
                font-size: .62rem;
                letter-spacing: 1px;
            }

            .ind-culture-hero {
                min-height: auto;
                padding: 75px 25px;
            }

            .ind-culture-hero h1 {
                font-size: clamp(3.5rem, 16vw, 5rem);
                letter-spacing: -3px;
            }

            .ind-culture-hero-bottom {
                align-items: flex-start;
                flex-direction: column;
                margin-top: 50px;
            }

            .ind-culture-hero-bottom p {
                font-size: .95rem;
            }

            .ind-culture-selection,
            .ind-culture-categories {
                padding: 80px 22px;
            }

            .ind-culture-section-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .ind-culture-section-heading h2,
            .ind-culture-intro h2 {
                font-size: 3.3rem;
            }

            .ind-culture-feature-grid {
                grid-template-columns: 1fr;
            }

            .ind-culture-feature-main {
                grid-column: auto;
            }

            .ind-culture-feature-art {
                min-height: 280px;
            }

            .ind-culture-category {
                grid-template-columns: 30px 1fr 25px;
                gap: 10px;
                padding: 22px 5px;
            }

            .ind-culture-category-title {
                font-size: 2rem;
            }

            .ind-culture-category-description {
                display: none;
            }

            .ind-culture-manifesto {
                padding: 85px 25px;
            }

            .ind-culture-manifesto h2 {
                font-size: 3.2rem;
            }

            .ind-culture-manifesto-mark {
                font-size: 12rem;
                bottom: -50px;
            }

            .ind-culture-bottom {
                padding: 75px 20px;
            }
        }

        @media (prefers-reduced-motion: reduce) {

            .ind-culture *,
            .ind-culture *::before,
            .ind-culture *::after {
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
                scroll-behavior: auto !important;
                transition-duration: .01ms !important;
            }
        }

        /* =========================================================
   CULTURE — ARTICLES DYNAMIQUES
========================================================= */

        .ind-culture .ind-culture-article-link {
            display: block;
            color: inherit;
            text-decoration: none;
        }

        .ind-culture .ind-culture-article-image {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .5s ease;
        }

        .ind-culture .ind-culture-feature:hover .ind-culture-article-image {
            transform: scale(1.06);
        }

        .ind-culture .ind-culture-article-featured {
            position: absolute;
            top: 15px;
            right: 15px;
            z-index: 2;
            padding: 8px 11px;
            background: var(--culture-red);
            color: white;
            font-family: var(--ind-display, sans-serif);
            font-size: .68rem;
            font-weight: 900;
            letter-spacing: 1px;
        }

        .ind-culture .ind-culture-article-read {
            position: absolute;
            bottom: 15px;
            left: 15px;
            z-index: 2;
            padding: 9px 12px;
            background: var(--culture-black);
            color: white;
            font-family: var(--ind-display, sans-serif);
            font-size: .7rem;
            font-weight: 900;
            letter-spacing: 1px;
        }

        .ind-culture .ind-culture-article-cta {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin-top: 10px;
            color: var(--culture-red);
            font-family: var(--ind-display, sans-serif);
            font-size: .75rem;
            font-weight: 900;
            letter-spacing: 1px;
        }

        .ind-culture .ind-culture-feature h3 {
            transition: color .2s ease;
        }

        .ind-culture .ind-culture-feature:hover h3 {
            color: var(--culture-red);
        }

        .ind-culture .ind-culture-all-articles {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 25px;
            margin: 65px auto 0;
            padding: 25px;
            max-width: 1250px;
            border: 2px solid var(--culture-black);
        }

        .ind-culture .ind-culture-all-articles>div {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .ind-culture .ind-culture-all-articles strong {
            font-family: var(--ind-display, sans-serif);
            font-size: 1.3rem;
        }

        .ind-culture .ind-culture-empty {
            max-width: 650px;
            margin: 50px auto;
            padding: 60px 25px;
            border: 2px dashed #aaa;
            text-align: center;
        }

        .ind-culture .ind-culture-empty-symbol {
            display: block;
            margin-bottom: 15px;
            color: var(--culture-red);
            font-size: 3rem;
        }

        .ind-culture .ind-culture-empty h3 {
            font-family: var(--ind-display, sans-serif);
            font-size: 2rem;
            font-weight: 900;
        }

        .ind-culture .ind-culture-empty p {
            color: var(--culture-grey);
            line-height: 1.8;
        }

        @media (max-width: 575px) {
            .ind-culture .ind-culture-all-articles {
                align-items: flex-start;
                flex-direction: column;
                padding: 20px;
            }

            .ind-culture .ind-culture-all-articles .ind-culture-button {
                width: 100%;
            }
        }
    </style>

</x-app-layout>
