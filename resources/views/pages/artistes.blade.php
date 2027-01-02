<x-app-layout>

    <x-slot name="header">
        <div class="ind-art-header">
            <span>INDOCILE — ARTISTES</span>
            <span>NOUS SOMMES CEUX QUI CRÉENT / 003</span>
        </div>
    </x-slot>

    <main class="ind-artistes">

        {{-- HERO --}}
        <section class="ind-art-hero">

            <div class="ind-art-hero-top">
                <span>ARTISTES INDÉPENDANTS</span>
                <span>QUÉBEC / AILLEURS / PARTOUT</span>
            </div>

            <div class="ind-art-hero-main">
                <div class="ind-art-hero-title">
                    <span class="ind-art-overline">PAS BESOIN D'ÊTRE CONNU.</span>
                    <h1>
                        FAIS<br>
                        <span>DU</span><br>
                        BRUIT.
                    </h1>
                    <p>
                        Les artistes n'attendent pas qu'on leur donne une place.
                        Ils la prennent. Voici ceux et celles qui créent sans suivre le mode d'emploi.
                    </p>

                    <a href="#portraits" class="ind-art-hero-link">
                        RENCONTRER LES ARTISTES
                        <i class="bi bi-arrow-down-right"></i>
                    </a>
                </div>

                <div class="ind-art-poster">
                    <div class="ind-art-poster-tape"></div>
                    <span class="ind-art-poster-top">INDOCILE PRESENTS</span>

                    <div class="ind-art-poster-face">
                        <span class="ind-art-face-eyes">● &nbsp;&nbsp;&nbsp; ●</span>
                        <span class="ind-art-face-mouth">✕</span>
                        <span class="ind-art-face-star">✳</span>
                    </div>

                    <div class="ind-art-poster-word">CREATE<br>OR DIE.</div>

                    <span class="ind-art-poster-bottom">NO PERMISSION / NO LIMITS / NO RULES</span>
                </div>
            </div>

            <div class="ind-art-hero-footer">
                <span>01 — IDENTITÉ</span>
                <span>02 — EXPRESSION</span>
                <span>03 — LIBERTÉ</span>
                <span>✳</span>
            </div>

        </section>

        {{-- BANDEAU --}}
        <div class="ind-art-ticker">
            <div class="ind-art-ticker-track">
                @foreach (range(1, 4) as $i)
                    <span>
                        CRÉE <b>✳</b> DÉRANGE <b>✳</b>
                        EXPÉRIMENTE <b>✳</b> EXISTE <b>✳</b>
                    </span>
                @endforeach
            </div>
        </div>

        {{-- INTRO --}}
        <section class="ind-art-intro">
            <div class="ind-art-intro-number">001<br>—<br>IND.</div>

            <div class="ind-art-intro-title">
                <span class="ind-art-label">ON DONNE LA PAROLE AUX CRÉATEURS</span>
                <h2>
                    PAS DES<br>
                    <span>INFLUENCEURS.</span><br>
                    DES CRÉATEURS.
                </h2>
            </div>

            <div class="ind-art-intro-copy">
                <p>
                    Musiciens, photographes, illustrateurs, auteurs,
                    tatoueurs, artisans, artistes visuels.
                </p>
                <p>
                    Peu importe le nombre d'abonnés. Ce qui compte,
                    c'est ce que tu crées, ce que tu défends et ce que
                    tu laisses derrière toi.
                </p>
            </div>
        </section>

        {{-- PORTRAITS / ARTISTES PUBLIÉS --}}
        <section class="ind-art-portraits" id="portraits">

            <div class="ind-art-section-head">
                <div>
                    <span class="ind-art-label">02 / VISAGES ET PERSONNALITÉS</span>
                    <h2>LES GENS<br><span>DERRIÈRE L'ART.</span></h2>
                </div>

                <a href="{{ route('artistes.index') }}" class="ind-art-counter">
                    VOIR TOUS LES ARTISTES
                    <i class="bi bi-arrow-up-right"></i>
                </a>
            </div>

            @if ($featuredArtists->isNotEmpty())

                <div class="ind-art-grid">

                    @foreach ($featuredArtists as $artist)
                        <article class="ind-art-card {{ $loop->first ? 'ind-art-card-large' : '' }}">

                            <a href="{{ route('artistes.show', $artist->slug) }}" class="ind-art-profile-link">

                                <div class="ind-art-photo ind-art-dynamic-photo">

                                    @if ($artist->profile_image)
                                        <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($artist->profile_image) }}"
                                            alt="{{ $artist->profile_image_alt ?: $artist->name }}" loading="lazy">
                                    @else
                                        <span class="ind-art-photo-mark">
                                            {{ mb_strtoupper(mb_substr($artist->name, 0, 1)) }}.
                                        </span>

                                        <span class="ind-art-photo-caption">
                                            {{ mb_strtoupper($artist->type ?? 'ARTISTE') }}
                                        </span>

                                        <div class="ind-art-photo-shape"></div>
                                    @endif

                                    <span class="ind-art-photo-number">
                                        {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                                    </span>

                                    @if ($artist->is_featured)
                                        <span class="ind-art-featured-stamp">
                                            À LA UNE
                                        </span>
                                    @endif

                                </div>

                            </a>

                            <div class="ind-art-card-info">

                                <div class="ind-art-card-meta">
                                    <span>
                                        {{ mb_strtoupper(\App\Models\Artist::types()[$artist->type] ?? 'ARTISTE') }}
                                    </span>

                                    <span>
                                        {{ $artist->city ?: 'INDÉPENDANT' }}
                                    </span>
                                </div>

                                <h3>
                                    <a href="{{ route('artistes.show', $artist->slug) }}">
                                        {{ $artist->name }}
                                    </a>
                                </h3>

                                @if ($artist->subtitle)
                                    <p>{{ $artist->subtitle }}</p>
                                @elseif ($artist->biography)
                                    <p>{{ \Illuminate\Support\Str::limit(strip_tags($artist->biography), 150) }}</p>
                                @else
                                    <p>Découvre l'univers et la démarche de cet artiste indépendant.</p>
                                @endif

                                <a href="{{ route('artistes.show', $artist->slug) }}" class="ind-art-profile-button">
                                    DÉCOUVRIR SON UNIVERS
                                    <i class="bi bi-arrow-up-right"></i>
                                </a>

                            </div>

                        </article>
                    @endforeach

                </div>
            @else
                <div class="ind-art-empty">
                    <span>✳</span>
                    <h3>LES PREMIERS CRÉATEURS ARRIVENT.</h3>
                    <p>
                        Les profils des artistes indépendants seront affichés ici
                        dès leur publication.
                    </p>
                </div>

            @endif

            <div class="ind-art-gallery-footer">
                <span>{{ $artistsCount }} ARTISTE(S) PUBLIÉ(S)</span>

                <a href="{{ route('artistes.index') }}">
                    EXPLORER LE RÉPERTOIRE
                    <i class="bi bi-arrow-up-right"></i>
                </a>
            </div>

        </section>

        {{-- DISCIPLINES --}}
        <section class="ind-art-disciplines">
            <div class="ind-art-discipline-heading">
                <span class="ind-art-label">03 / AUCUNE CASE OBLIGATOIRE</span>
                <h2>TOUTES LES<br><span>FORMES D'EXPRESSION.</span></h2>
            </div>

            <div class="ind-art-discipline-list">
                <a href="{{ route('musique') }}">
                    <span>01</span>
                    <strong>MUSIQUE</strong>
                    <small>GROUPES / SOLO / PRODUCTEURS</small>
                    <i class="bi bi-arrow-up-right"></i>
                </a>

                <div>
                    <span>02</span>
                    <strong>ART VISUEL</strong>
                    <small>ILLUSTRATION / PEINTURE / PHOTO</small>
                    <i class="bi bi-arrow-up-right"></i>
                </div>

                <div>
                    <span>03</span>
                    <strong>ÉCRITURE</strong>
                    <small>TEXTES / POÉSIE / LITTÉRATURE</small>
                    <i class="bi bi-arrow-up-right"></i>
                </div>

                <div>
                    <span>04</span>
                    <strong>ARTISANAT</strong>
                    <small>DIY / OBJETS / CRÉATION</small>
                    <i class="bi bi-arrow-up-right"></i>
                </div>

                <div>
                    <span>05</span>
                    <strong>AUTRES FORMES</strong>
                    <small>TOUT CE QUI NE RENTRE PAS DANS LES CASES</small>
                    <i class="bi bi-arrow-up-right"></i>
                </div>
            </div>
        </section>

        {{-- MANIFESTE --}}
        <section class="ind-art-manifesto">
            <div class="ind-art-manifesto-bg">ART</div>

            <div class="ind-art-manifesto-content">
                <span>04 / ON LE RÉPÈTE</span>
                <h2>
                    TON ART.<br>
                    TES RÈGLES.<br>
                    <span>TON MONDE.</span>
                </h2>
                <p>
                    Tu n'as pas besoin d'une permission pour créer.
                    Tu as seulement besoin de commencer.
                </p>
            </div>

            <div class="ind-art-manifesto-stamp">STAY<br>WEIRD<br>✳</div>
        </section>

        {{-- PARTICIPER --}}
        <section class="ind-art-submit">
            <div class="ind-art-submit-left">
                <span class="ind-art-label">05 / TU ES ARTISTE ?</span>
                <h2>
                    ON VEUT<br>
                    <span>TE VOIR.</span>
                </h2>
            </div>

            <div class="ind-art-submit-right">
                <p>
                    Présente ton travail. Raconte ton histoire.
                    Fais découvrir ton univers.
                </p>
                <p>
                    INDOCILE est un espace pour les créateurs
                    indépendants. Pas besoin d'être célèbre.
                </p>

                <a href="{{ route('communaute') }}" class="ind-art-submit-button">
                    FAIRE PARTIE DU MOUVEMENT
                    <i class="bi bi-arrow-up-right"></i>
                </a>
            </div>
        </section>

        {{-- FIN --}}
        <section class="ind-art-end">
            <span>INDOCILE — ARTISTES INDÉPENDANTS</span>
            <h2>CREATE<br><span>WITHOUT PERMISSION.</span></h2>
            <a href="{{ route('home') }}">
                RETOUR À L'ACCUEIL
                <i class="bi bi-arrow-up-right"></i>
            </a>
        </section>

    </main>

    <style>
        /* =========================================
           INDOCILE — ARTISTES
           Underground / Collage / Poster wall
        ========================================= */

        .ind-artistes {
            --art-black: #111;
            --art-red: #d92727;
            --art-paper: #e8e3d5;
            --art-white: #f5f2e9;
            --art-grey: #777268;
            background: var(--art-paper);
            color: var(--art-black);
            font-family: var(--ind-body, 'DM Sans', sans-serif);
            overflow: hidden;
        }

        .ind-art-header {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 12px 5%;
            background: var(--art-black);
            color: white;
            font-family: var(--ind-display, sans-serif);
            font-size: .75rem;
            font-weight: 900;
            letter-spacing: 2px;
        }

        .ind-art-hero {
            position: relative;
            padding: 30px 7% 25px;
            overflow: hidden;
            background: var(--art-paper);
        }

        .ind-art-hero-top,
        .ind-art-hero-footer {
            display: flex;
            justify-content: space-between;
            gap: 20px;
            font-family: var(--ind-display, sans-serif);
            font-size: .7rem;
            font-weight: 900;
            letter-spacing: 2px;
        }

        .ind-art-hero-top {
            padding-bottom: 15px;
            border-bottom: 2px solid var(--art-black);
        }

        .ind-art-hero-main {
            display: grid;
            grid-template-columns: 1.05fr .95fr;
            align-items: center;
            gap: 50px;
            max-width: 1250px;
            min-height: 650px;
            margin: auto;
        }

        .ind-art-overline,
        .ind-art-label {
            color: var(--art-red);
            font-family: var(--ind-display, sans-serif);
            font-size: .8rem;
            font-weight: 900;
            letter-spacing: 2px;
        }

        .ind-art-hero-title h1 {
            margin: 30px 0;
            font-family: var(--ind-marker, cursive);
            font-size: clamp(5rem, 11vw, 10rem);
            line-height: .75;
            letter-spacing: -7px;
            transform: rotate(-3deg);
        }

        .ind-art-hero-title h1 span {
            color: var(--art-red);
        }

        .ind-art-hero-title p {
            max-width: 430px;
            margin-bottom: 30px;
            color: #555148;
            font-size: 1rem;
            line-height: 1.8;
        }

        .ind-art-hero-link {
            display: inline-flex;
            align-items: center;
            gap: 20px;
            padding: 15px 20px;
            background: var(--art-black);
            color: white;
            font-family: var(--ind-display, sans-serif);
            font-size: .9rem;
            font-weight: 900;
            letter-spacing: 1px;
            text-decoration: none;
            transition: .25s ease;
        }

        .ind-art-hero-link:hover {
            background: var(--art-red);
            color: white;
            transform: translateY(-4px);
        }

        /* AFFICHE */

        .ind-art-poster {
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: 510px;
            padding: 25px;
            overflow: hidden;
            background: var(--art-red);
            color: white;
            border: 2px solid var(--art-black);
            box-shadow: 12px 12px 0 var(--art-black);
            transform: rotate(3deg);
            transition: .4s ease;
        }

        .ind-art-poster:hover {
            transform: rotate(0deg) translateY(-7px);
            box-shadow: 17px 17px 0 var(--art-black);
        }

        .ind-art-poster::before {
            content: "";
            position: absolute;
            top: 30%;
            left: -15%;
            width: 130%;
            height: 35%;
            background: var(--art-black);
            transform: rotate(-12deg);
        }

        .ind-art-poster-tape {
            position: absolute;
            top: -8px;
            left: 42%;
            z-index: 5;
            width: 95px;
            height: 25px;
            background: #d4c8a8;
            opacity: .9;
            transform: rotate(5deg);
        }

        .ind-art-poster-top,
        .ind-art-poster-bottom {
            position: relative;
            z-index: 2;
            font-family: var(--ind-display, sans-serif);
            font-size: .7rem;
            font-weight: 900;
            letter-spacing: 2px;
        }

        .ind-art-poster-face {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            width: 230px;
            height: 230px;
            margin: auto;
            border: 8px solid var(--art-paper);
            border-radius: 50%;
            background: #252525;
            color: var(--art-paper);
            transform: rotate(-10deg);
        }

        .ind-art-face-eyes {
            font-size: 2rem;
            letter-spacing: 5px;
        }

        .ind-art-face-mouth {
            margin-top: 15px;
            font-size: 3rem;
            font-weight: 900;
        }

        .ind-art-face-star {
            position: absolute;
            right: -35px;
            bottom: -25px;
            color: var(--art-red);
            font-size: 5rem;
        }

        .ind-art-poster-word {
            position: relative;
            z-index: 2;
            font-family: var(--ind-marker, cursive);
            font-size: clamp(3rem, 6vw, 5.5rem);
            line-height: .8;
            text-align: right;
            text-shadow: 4px 4px 0 var(--art-black);
            transform: rotate(-5deg);
        }

        .ind-art-hero-footer {
            padding-top: 18px;
            border-top: 2px solid var(--art-black);
        }

        .ind-art-hero-footer span:last-child {
            color: var(--art-red);
            font-size: 1.4rem;
        }

        /* TICKER */

        .ind-art-ticker {
            overflow: hidden;
            padding: 17px 0;
            background: var(--art-black);
            color: white;
        }

        .ind-art-ticker-track {
            display: flex;
            width: max-content;
            animation: ind-art-scroll 30s linear infinite;
        }

        .ind-art-ticker-track span {
            flex-shrink: 0;
            padding-right: 30px;
            font-family: var(--ind-display, sans-serif);
            font-size: 1.1rem;
            font-weight: 900;
            letter-spacing: 2px;
        }

        .ind-art-ticker-track b {
            padding: 0 15px;
            color: var(--art-red);
        }

        @keyframes ind-art-scroll {
            to {
                transform: translateX(-50%);
            }
        }

        /* INTRO */

        .ind-art-intro {
            display: grid;
            grid-template-columns: 100px 1.1fr .9fr;
            gap: 40px;
            align-items: end;
            max-width: 1250px;
            margin: auto;
            padding: 120px 35px;
        }

        .ind-art-intro-number {
            align-self: start;
            color: var(--art-red);
            font-family: var(--ind-marker, cursive);
            font-size: 1.6rem;
            line-height: 1.2;
            transform: rotate(-8deg);
        }

        .ind-art-intro-title h2 {
            margin: 25px 0 0;
            font-family: var(--ind-display, sans-serif);
            font-size: clamp(3rem, 6vw, 5.8rem);
            font-weight: 900;
            line-height: .86;
            letter-spacing: -3px;
        }

        .ind-art-intro-title h2 span {
            color: var(--art-red);
        }

        .ind-art-intro-copy p {
            color: #5c574f;
            font-size: .95rem;
            line-height: 1.9;
        }

        /* PORTRAITS */

        .ind-art-portraits {
            padding: 110px 7%;
            background: var(--art-black);
            color: white;
        }

        .ind-art-section-head {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            gap: 20px;
            max-width: 1250px;
            margin: 0 auto 55px;
        }

        .ind-art-section-head h2 {
            margin: 25px 0 0;
            font-family: var(--ind-display, sans-serif);
            font-size: clamp(3.5rem, 6vw, 6rem);
            font-weight: 900;
            line-height: .85;
            letter-spacing: -3px;
        }

        .ind-art-section-head h2 span {
            color: var(--art-red);
        }

        .ind-art-counter {
            padding: 9px 13px;
            border: 1px solid #777;
            color: #aaa;
            font-family: var(--ind-display, sans-serif);
            font-size: .7rem;
            font-weight: 900;
            letter-spacing: 2px;
            transform: rotate(-2deg);
        }

        .ind-art-grid {
            display: grid;
            grid-template-columns: 1.2fr 1fr 1fr;
            gap: 25px;
            max-width: 1250px;
            margin: auto;
        }

        .ind-art-card {
            min-width: 0;
        }

        .ind-art-photo {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 390px;
            overflow: hidden;
            border: 1px solid #555;
            isolation: isolate;
            transition: .4s ease;
        }

        .ind-art-photo::before {
            content: "";
            position: absolute;
            z-index: -1;
            inset: 0;
            background: repeating-linear-gradient(0deg,
                    transparent,
                    transparent 3px,
                    rgba(255, 255, 255, .15) 3px,
                    rgba(255, 255, 255, .15) 4px);
            mix-blend-mode: overlay;
        }

        .ind-art-card:hover .ind-art-photo {
            transform: translateY(-7px) rotate(-1deg);
            border-color: var(--art-red);
        }

        .ind-art-photo-one {
            background:
                radial-gradient(ellipse at 50% 40%, #888 0 10%, transparent 11%),
                radial-gradient(ellipse at 50% 55%, #555 0 22%, transparent 23%),
                linear-gradient(135deg, #3c3c3c, #171717 60%, #777);
        }

        .ind-art-photo-two {
            background:
                radial-gradient(ellipse at 55% 35%, #aaa 0 9%, transparent 10%),
                radial-gradient(ellipse at 55% 55%, #555 0 23%, transparent 24%),
                linear-gradient(45deg, #262626, #666 50%, #171717);
        }

        .ind-art-photo-three {
            background:
                radial-gradient(ellipse at 45% 40%, #999 0 10%, transparent 11%),
                radial-gradient(ellipse at 45% 60%, #444 0 25%, transparent 26%),
                linear-gradient(135deg, #777, #252525 65%, #444);
        }

        .ind-art-photo::after {
            content: "";
            position: absolute;
            z-index: -1;
            top: 10%;
            left: 10%;
            width: 80%;
            height: 80%;
            border: 2px solid rgba(255, 255, 255, .15);
            transform: rotate(12deg);
        }

        .ind-art-photo-mark {
            position: absolute;
            top: 15px;
            left: 20px;
            color: rgba(255, 255, 255, .8);
            font-family: var(--ind-marker, cursive);
            font-size: 3rem;
            transform: rotate(-10deg);
        }

        .ind-art-photo-number {
            position: absolute;
            top: 20px;
            right: 20px;
            color: var(--art-red);
            font-family: var(--ind-display, sans-serif);
            font-size: 1rem;
            font-weight: 900;
        }

        .ind-art-photo-caption {
            position: absolute;
            right: 15px;
            bottom: 20px;
            padding: 7px 10px;
            background: var(--art-red);
            color: white;
            font-family: var(--ind-display, sans-serif);
            font-size: .7rem;
            font-weight: 900;
            letter-spacing: 2px;
            transform: rotate(-3deg);
        }

        .ind-art-photo-shape {
            width: 55%;
            height: 65%;
            border: 3px solid rgba(255, 255, 255, .25);
            border-radius: 50% 50% 10% 10%;
            transform: rotate(8deg);
            opacity: .6;
        }

        .ind-art-card-info {
            padding-top: 25px;
        }

        .ind-art-card-meta {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            color: var(--art-red);
            font-family: var(--ind-display, sans-serif);
            font-size: .7rem;
            font-weight: 900;
            letter-spacing: 1px;
        }

        .ind-art-card-meta span:last-child {
            color: #777;
        }

        .ind-art-card h3 {
            margin: 18px 0 12px;
            font-family: var(--ind-display, sans-serif);
            font-size: 1.7rem;
            font-weight: 900;
            line-height: 1;
        }

        .ind-art-card p {
            color: #aaa69d;
            font-size: .9rem;
            line-height: 1.8;
        }

        .ind-art-coming {
            display: inline-block;
            margin-top: 8px;
            padding: 6px 9px;
            border: 1px dashed #777;
            color: #aaa;
            font-family: var(--ind-display, sans-serif);
            font-size: .7rem;
            font-weight: 900;
            letter-spacing: 1px;
        }

        /* DISCIPLINES */

        .ind-art-disciplines {
            display: grid;
            grid-template-columns: .8fr 1.2fr;
            gap: 70px;
            padding: 120px 8%;
            background: var(--art-paper);
        }

        .ind-art-discipline-heading h2 {
            margin: 30px 0;
            font-family: var(--ind-display, sans-serif);
            font-size: clamp(3rem, 5vw, 5.5rem);
            font-weight: 900;
            line-height: .9;
        }

        .ind-art-discipline-heading h2 span {
            color: var(--art-red);
        }

        .ind-art-discipline-list {
            border-top: 2px solid var(--art-black);
        }

        .ind-art-discipline-list>* {
            display: grid;
            grid-template-columns: 40px 1fr 200px 25px;
            align-items: center;
            gap: 15px;
            padding: 21px 10px;
            border-bottom: 2px solid var(--art-black);
            color: var(--art-black);
            text-decoration: none;
            transition: .25s ease;
        }

        .ind-art-discipline-list>a:hover {
            padding-left: 22px;
            background: var(--art-red);
            color: white;
        }

        .ind-art-discipline-list>*>span {
            color: var(--art-red);
            font-family: var(--ind-display, sans-serif);
            font-weight: 900;
        }

        .ind-art-discipline-list>a:hover>span {
            color: white;
        }

        .ind-art-discipline-list strong {
            font-family: var(--ind-display, sans-serif);
            font-size: 1.5rem;
            font-weight: 900;
        }

        .ind-art-discipline-list small {
            color: var(--art-grey);
            font-size: .65rem;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .ind-art-discipline-list>a:hover small {
            color: white;
        }

        .ind-art-discipline-list i {
            font-size: 1.2rem;
        }

        /* MANIFESTE */

        .ind-art-manifesto {
            position: relative;
            padding: 120px 8%;
            overflow: hidden;
            background: var(--art-red);
            color: white;
            isolation: isolate;
        }

        .ind-art-manifesto-content {
            position: relative;
            z-index: 1;
            max-width: 1100px;
            margin: auto;
        }

        .ind-art-manifesto-content>span {
            font-family: var(--ind-display, sans-serif);
            font-size: .8rem;
            font-weight: 900;
            letter-spacing: 2px;
        }

        .ind-art-manifesto h2 {
            margin: 35px 0;
            font-family: var(--ind-marker, cursive);
            font-size: clamp(4rem, 9vw, 8rem);
            line-height: .88;
            transform: rotate(-2deg);
        }

        .ind-art-manifesto h2 span {
            color: var(--art-black);
        }

        .ind-art-manifesto p {
            max-width: 500px;
            color: rgba(255, 255, 255, .9);
            font-size: 1rem;
            line-height: 1.8;
        }

        .ind-art-manifesto-bg {
            position: absolute;
            z-index: -1;
            right: -4%;
            bottom: -25%;
            color: rgba(0, 0, 0, .1);
            font-family: var(--ind-marker, cursive);
            font-size: 28rem;
            transform: rotate(-10deg);
        }

        .ind-art-manifesto-stamp {
            position: absolute;
            top: 20%;
            right: 9%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            width: 125px;
            height: 125px;
            border: 3px solid white;
            border-radius: 50%;
            font-family: var(--ind-marker, cursive);
            font-size: 1.2rem;
            line-height: 1.1;
            text-align: center;
            transform: rotate(12deg);
        }

        /* PARTICIPER */

        .ind-art-submit {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 70px;
            align-items: center;
            padding: 110px 9%;
            background: var(--art-white);
        }

        .ind-art-submit h2 {
            margin: 25px 0;
            font-family: var(--ind-marker, cursive);
            font-size: clamp(4rem, 8vw, 7rem);
            line-height: .85;
        }

        .ind-art-submit h2 span {
            color: var(--art-red);
        }

        .ind-art-submit-right p {
            color: #625d53;
            font-size: .95rem;
            line-height: 1.9;
        }

        .ind-art-submit-button {
            display: inline-flex;
            align-items: center;
            gap: 20px;
            margin-top: 15px;
            padding: 16px 20px;
            background: var(--art-black);
            color: white;
            font-family: var(--ind-display, sans-serif);
            font-size: .85rem;
            font-weight: 900;
            letter-spacing: 1px;
            text-decoration: none;
            transition: .25s ease;
        }

        .ind-art-submit-button:hover {
            background: var(--art-red);
            color: white;
            transform: translateY(-4px);
        }

        /* END */

        .ind-art-end {
            padding: 80px 20px;
            background: var(--art-black);
            color: white;
            text-align: center;
        }

        .ind-art-end>span {
            color: #999;
            font-family: var(--ind-display, sans-serif);
            font-size: .75rem;
            font-weight: 900;
            letter-spacing: 3px;
        }

        .ind-art-end h2 {
            margin: 25px 0 35px;
            font-family: var(--ind-marker, cursive);
            font-size: clamp(3rem, 8vw, 7rem);
            line-height: .9;
        }

        .ind-art-end h2 span {
            color: var(--art-red);
        }

        .ind-art-end a {
            display: inline-flex;
            gap: 15px;
            padding-bottom: 8px;
            border-bottom: 2px solid var(--art-red);
            color: white;
            font-family: var(--ind-display, sans-serif);
            font-weight: 900;
            text-decoration: none;
        }

        .ind-art-end a:hover {
            color: var(--art-red);
        }

        /* RESPONSIVE */

        @media (max-width: 900px) {
            .ind-art-hero-main {
                grid-template-columns: 1fr 1fr;
                gap: 30px;
            }

            .ind-art-poster {
                min-height: 420px;
            }

            .ind-art-intro {
                grid-template-columns: 65px 1fr;
            }

            .ind-art-intro-copy {
                grid-column: 2;
            }

            .ind-art-grid {
                grid-template-columns: 1fr 1fr;
            }

            .ind-art-card:first-child {
                grid-column: 1 / -1;
            }

            .ind-art-disciplines {
                grid-template-columns: 1fr;
                gap: 30px;
            }

            .ind-art-submit {
                gap: 35px;
            }

            .ind-art-manifesto-stamp {
                display: none;
            }
        }

        @media (max-width: 575px) {
            .ind-art-header {
                font-size: .6rem;
                letter-spacing: 1px;
            }

            .ind-art-hero {
                padding: 25px 20px;
            }

            .ind-art-hero-top {
                font-size: .58rem;
                letter-spacing: 1px;
            }

            .ind-art-hero-main {
                grid-template-columns: 1fr;
                padding: 70px 0;
            }

            .ind-art-hero-title h1 {
                font-size: 6rem;
            }

            .ind-art-poster {
                min-height: 420px;
                margin: 0 10px;
            }

            .ind-art-hero-footer {
                flex-wrap: wrap;
                font-size: .58rem;
            }

            .ind-art-intro {
                grid-template-columns: 1fr;
                gap: 25px;
                padding: 85px 25px;
            }

            .ind-art-intro-number {
                display: none;
            }

            .ind-art-intro-copy {
                grid-column: auto;
            }

            .ind-art-portraits {
                padding: 85px 22px;
            }

            .ind-art-section-head {
                align-items: flex-start;
                flex-direction: column;
            }

            .ind-art-section-head h2 {
                font-size: 3.4rem;
            }

            .ind-art-grid {
                grid-template-columns: 1fr;
            }

            .ind-art-card:first-child {
                grid-column: auto;
            }

            .ind-art-photo {
                min-height: 350px;
            }

            .ind-art-disciplines {
                padding: 85px 22px;
            }

            .ind-art-discipline-heading h2 {
                font-size: 3.3rem;
            }

            .ind-art-discipline-list>* {
                grid-template-columns: 25px 1fr 25px;
                gap: 10px;
            }

            .ind-art-discipline-list strong {
                font-size: 1.2rem;
            }

            .ind-art-discipline-list small {
                display: none;
            }

            .ind-art-manifesto {
                padding: 90px 25px;
            }

            .ind-art-manifesto h2 {
                font-size: 3.6rem;
            }

            .ind-art-manifesto-bg {
                font-size: 13rem;
            }

            .ind-art-submit {
                grid-template-columns: 1fr;
                gap: 20px;
                padding: 85px 25px;
            }

            .ind-art-submit h2 {
                font-size: 4.5rem;
            }
        }

        @media (prefers-reduced-motion: reduce) {

            .ind-artistes *,
            .ind-artistes *::before,
            .ind-artistes *::after {
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: .01ms !important;
            }
        }

        /* =========================================
   ARTISTES DYNAMIQUES
========================================= */

        .ind-art-profile-link {
            display: block;
            color: inherit;
            text-decoration: none;
        }

        .ind-art-dynamic-photo {
            position: relative;
        }

        .ind-art-dynamic-photo img {
            position: absolute;
            inset: 0;
            z-index: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .5s ease;
        }

        .ind-art-dynamic-photo>span,
        .ind-art-dynamic-photo>.ind-art-photo-shape {
            z-index: 1;
        }

        .ind-art-card:hover .ind-art-dynamic-photo img {
            transform: scale(1.05);
        }

        .ind-art-featured-stamp {
            position: absolute;
            right: 15px;
            bottom: 55px;
            padding: 8px 12px;
            background: var(--art-red);
            color: white;
            font-family: var(--ind-display, sans-serif);
            font-size: .7rem;
            font-weight: 900;
            letter-spacing: 1px;
            transform: rotate(-5deg);
        }

        .ind-art-card h3 a {
            color: inherit;
            text-decoration: none;
        }

        .ind-art-card h3 a:hover {
            color: var(--art-red);
        }

        .ind-art-profile-button {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            margin-top: 12px;
            color: var(--art-red);
            font-family: var(--ind-display, sans-serif);
            font-size: .75rem;
            font-weight: 900;
            letter-spacing: 1px;
            text-decoration: none;
        }

        .ind-art-profile-button:hover {
            color: white;
        }

        .ind-art-empty {
            max-width: 1250px;
            margin: auto;
            padding: 65px 25px;
            border: 2px dashed #777;
            text-align: center;
        }

        .ind-art-empty>span {
            color: var(--art-red);
            font-size: 3rem;
        }

        .ind-art-empty h3 {
            margin: 15px 0;
            font-family: var(--ind-display, sans-serif);
            font-size: 2rem;
            font-weight: 900;
        }

        .ind-art-empty p {
            color: #aaa69d;
        }

        .ind-art-gallery-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            max-width: 1250px;
            margin: 55px auto 0;
            padding-top: 20px;
            border-top: 1px solid #555;
            font-family: var(--ind-display, sans-serif);
            font-size: .75rem;
            font-weight: 900;
            letter-spacing: 1px;
        }

        .ind-art-gallery-footer a {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            color: var(--art-red);
            text-decoration: none;
        }

        .ind-art-gallery-footer a:hover {
            color: white;
        }

        @media (max-width: 575px) {
            .ind-art-gallery-footer {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>

</x-app-layout>
