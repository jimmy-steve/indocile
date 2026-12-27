<x-app-layout>

    <x-slot name="header">
        <div class="ind-music-header">
            <span>INDOCILE / MUSIQUE</span>
            <span>LE BRUIT NOUS APPARTIENT — 002</span>
        </div>
    </x-slot>

    <main class="ind-music">

        {{-- HERO --}}
        <section class="ind-music-hero">
            <div class="ind-music-hero-bg">SOUND</div>

            <div class="ind-music-hero-content">
                <span class="ind-music-kicker">
                    <span></span> INDÉPENDANT / ALTERNATIF / SANS FRONTIÈRES
                </span>

                <h1>
                    MONTE<br>
                    <span>LE</span> SON.
                </h1>

                <p>
                    Des riffs qui cognent. Des textes qui restent.
                    Des artistes qui font leur propre chemin.
                </p>

                <div class="ind-music-actions">
                    <a href="#decouvertes" class="ind-music-btn">
                        FAIRE DES DÉCOUVERTES
                        <i class="bi bi-arrow-down-right"></i>
                    </a>

                    <a href="#univers" class="ind-music-link">
                        EXPLORER LES SCÈNES
                        <i class="bi bi-arrow-up-right"></i>
                    </a>
                </div>
            </div>

            <div class="ind-music-hero-side">
                <span>VOLUME 002</span>
                <span>NO LABEL REQUIRED</span>
                <span>✳</span>
            </div>

            <div class="ind-music-bottom-line">
                <span>DIY IS NOT DEAD.</span>
                <span>TURN IT UP.</span>
                <span>INDOCILE — 2026</span>
            </div>
        </section>

        {{-- TICKER --}}
        <div class="ind-music-ticker">
            <div class="ind-music-ticker-track">
                @foreach (range(1, 4) as $i)
                    <span>
                        NOISE <b>✳</b> PUNK <b>✳</b> INDÉ <b>✳</b>
                        UNDERGROUND <b>✳</b> ROCK <b>✳</b> DIY <b>✳</b>
                    </span>
                @endforeach
            </div>
        </div>

        {{-- INTRO --}}
        <section class="ind-music-intro">
            <div>
                <span class="ind-music-label">01 / PAS DE PLAYLIST PRÉFABRIQUÉE</span>
                <h2>
                    LA MUSIQUE<br>
                    DOIT <span>VIVRE.</span>
                </h2>
            </div>

            <div class="ind-music-intro-copy">
                <p>
                    On ne cherche pas le prochain hit fabriqué en série.
                    On cherche le morceau qui te prend par surprise.
                </p>
                <p>
                    Des groupes émergents, des albums oubliés, des scènes
                    locales et des artistes qui créent sans attendre
                    l'approbation de l'industrie.
                </p>
            </div>
        </section>

        {{-- SÉLECTION --}}
        <section class="ind-music-discoveries" id="decouvertes">
            <div class="ind-music-section-head">
                <div>
                    <span class="ind-music-label">02 / DANS NOS ÉCOUTEURS</span>
                    <h2>LES <span>DÉCOUVERTES.</span></h2>
                </div>
                <span class="ind-music-issue">SÉLECTION INDOCILE / 001</span>
            </div>

            <div class="ind-music-grid">

                <article class="ind-music-card ind-music-card-featured">
                    <div class="ind-music-cover ind-music-cover-one">
                        <span class="ind-music-cover-top">INDOCILE RECORDS</span>
                        <span class="ind-music-cover-title">LOUD<br>ENOUGH.</span>
                        <span class="ind-music-cover-symbol">✳</span>
                        <span class="ind-music-cover-bottom">PLAY IT YOUR WAY — 001</span>
                    </div>

                    <div class="ind-music-card-info">
                        <div class="ind-music-meta">
                            <span>À DÉCOUVRIR</span>
                            <span>ALBUM / À VENIR</span>
                        </div>
                        <h3>LE SON QUI REFUSE DE SE TAIRE.</h3>
                        <p>
                            Des découvertes musicales qui méritent
                            une place dans tes écouteurs.
                        </p>
                        <span class="ind-music-placeholder">CONTENU À VENIR</span>
                    </div>
                </article>

                <article class="ind-music-card">
                    <div class="ind-music-cover ind-music-cover-two">
                        <span class="ind-music-cover-top">SIDE B</span>
                        <span class="ind-music-cover-title">NO<br>RULES.</span>
                        <span class="ind-music-cover-symbol">↗</span>
                        <span class="ind-music-cover-bottom">INDEPENDENT SOUND</span>
                    </div>

                    <div class="ind-music-card-info">
                        <div class="ind-music-meta">
                            <span>CHRONIQUE</span>
                            <span>CRITIQUE</span>
                        </div>
                        <h3>ÉCOUTER AUTREMENT.</h3>
                        <p>
                            Des albums, des histoires et des opinions
                            sans filtre.
                        </p>
                        <span class="ind-music-placeholder">CONTENU À VENIR</span>
                    </div>
                </article>

                <article class="ind-music-card">
                    <div class="ind-music-cover ind-music-cover-three">
                        <span class="ind-music-cover-top">LIVE / DIY</span>
                        <span class="ind-music-cover-title">FEEL<br>THE<br>NOISE.</span>
                        <span class="ind-music-cover-symbol">✳</span>
                        <span class="ind-music-cover-bottom">NO STAGE TOO SMALL</span>
                    </div>

                    <div class="ind-music-card-info">
                        <div class="ind-music-meta">
                            <span>SCÈNE LOCALE</span>
                            <span>LIVE</span>
                        </div>
                        <h3>LES SALLES QUI FONT DU BRUIT.</h3>
                        <p>
                            Des concerts, des lieux et des scènes
                            à découvrir.
                        </p>
                        <span class="ind-music-placeholder">CONTENU À VENIR</span>
                    </div>
                </article>

            </div>
        </section>

        {{-- UNIVERS MUSICAUX --}}
        <section class="ind-music-univers" id="univers">
            <div class="ind-music-section-head">
                <div>
                    <span class="ind-music-label">03 / LES TERRITOIRES DU SON</span>
                    <h2>CHOISIS TON <span>BRUIT.</span></h2>
                </div>
            </div>

            <div class="ind-music-genre-grid">
                <div class="ind-music-genre genre-red">
                    <span>01</span>
                    <h3>PUNK<br>ROCK</h3>
                    <small>ÉNERGIE / ATTITUDE</small>
                    <i class="bi bi-lightning-charge-fill"></i>
                </div>

                <div class="ind-music-genre genre-paper">
                    <span>02</span>
                    <h3>ALTERNATIF</h3>
                    <small>HORS DU CADRE</small>
                    <i class="bi bi-vinyl-fill"></i>
                </div>

                <div class="ind-music-genre genre-dark">
                    <span>03</span>
                    <h3>UNDERGROUND</h3>
                    <small>SOUS LE RADAR</small>
                    <i class="bi bi-soundwave"></i>
                </div>

                <div class="ind-music-genre genre-grey">
                    <span>04</span>
                    <h3>INDÉ</h3>
                    <small>LIBRE ET AUTONOME</small>
                    <i class="bi bi-music-note-beamed"></i>
                </div>
            </div>
        </section>

        {{-- SCÈNE --}}
        <section class="ind-music-scene">
            <div class="ind-music-scene-visual">
                <div class="ind-music-scene-circle">LIVE<br>LOUD<br>FREE</div>
                <span class="ind-music-scene-note">SUPPORT YOUR LOCAL SCENE.</span>
            </div>

            <div class="ind-music-scene-copy">
                <span class="ind-music-label">04 / LA SCÈNE APPARTIENT À TOUT LE MONDE</span>
                <h2>
                    PAS BESOIN<br>
                    D'UN <span>CONTRAT.</span>
                </h2>

                <p>
                    Un garage, une petite salle, un sous-sol ou une scène
                    improvisée. La musique existe partout où quelqu'un
                    décide de jouer.
                </p>

                <a href="{{ route('artistes') }}" class="ind-music-btn">
                    RENCONTRER LES ARTISTES
                    <i class="bi bi-arrow-up-right"></i>
                </a>
            </div>
        </section>

        {{-- CTA ARTISTES --}}
        <section class="ind-music-submit">
            <span class="ind-music-label">05 / TU FAIS DE LA MUSIQUE ?</span>
            <h2>FAIS-TOI<br><span>ENTENDRE.</span></h2>
            <p>
                Tu joues dans un groupe ? Tu produis ? Tu organises des concerts ?
                INDOCILE veut découvrir ce que tu fais.
            </p>

            <a href="{{ route('communaute') }}" class="ind-music-btn ind-music-btn-light">
                PARTICIPER À INDOCILE
                <i class="bi bi-arrow-up-right"></i>
            </a>
        </section>

        {{-- FOOTER --}}
        <section class="ind-music-footer">
            <span>INDOCILE / MUSIQUE</span>
            <h2>TURN IT <span>UP.</span></h2>
            <a href="{{ route('home') }}">
                RETOUR À L'ACCUEIL
                <i class="bi bi-arrow-up-right"></i>
            </a>
        </section>

    </main>

    <style>
        /* ==========================================
           INDOCILE — PAGE MUSIQUE
        ========================================== */

        .ind-music {
            --music-black: #101010;
            --music-red: #d92727;
            --music-paper: #e8e3d5;
            --music-white: #f5f2e9;
            --music-grey: #858078;
            background: var(--music-black);
            color: var(--music-white);
            font-family: var(--ind-body, 'DM Sans', sans-serif);
            overflow: hidden;
        }

        .ind-music-header {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 12px 5%;
            background: var(--music-red);
            color: white;
            font-family: var(--ind-display, sans-serif);
            font-size: .75rem;
            font-weight: 900;
            letter-spacing: 2px;
        }

        /* HERO */

        .ind-music-hero {
            position: relative;
            display: flex;
            align-items: center;
            min-height: 690px;
            padding: 100px 9% 110px;
            overflow: hidden;
            isolation: isolate;
            background:
                radial-gradient(ellipse at 80% 50%, #34302e 0, transparent 42%),
                #101010;
        }

        .ind-music-hero::before {
            content: "";
            position: absolute;
            z-index: -1;
            inset: 0;
            opacity: .15;
            background-image: repeating-linear-gradient(0deg,
                    transparent,
                    transparent 3px,
                    #fff 3px,
                    #fff 4px);
        }

        .ind-music-hero-bg {
            position: absolute;
            z-index: -1;
            right: -5%;
            bottom: -14%;
            color: rgba(255, 255, 255, .035);
            font-family: var(--ind-marker, cursive);
            font-size: clamp(15rem, 34vw, 35rem);
            line-height: .8;
            transform: rotate(-12deg);
            pointer-events: none;
        }

        .ind-music-hero-content {
            position: relative;
            z-index: 1;
            max-width: 850px;
        }

        .ind-music-kicker,
        .ind-music-label {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            color: var(--music-red);
            font-family: var(--ind-display, sans-serif);
            font-size: .8rem;
            font-weight: 900;
            letter-spacing: 2px;
        }

        .ind-music-kicker span {
            width: 9px;
            height: 9px;
            border-radius: 50%;
            background: var(--music-red);
            box-shadow: 0 0 0 5px rgba(217, 39, 39, .2);
        }

        .ind-music-hero h1 {
            margin: 35px 0 25px;
            font-family: var(--ind-marker, cursive);
            font-size: clamp(5rem, 12vw, 11rem);
            line-height: .78;
            letter-spacing: -7px;
            transform: rotate(-3deg);
        }

        .ind-music-hero h1 span {
            color: var(--music-red);
        }

        .ind-music-hero-content>p {
            max-width: 500px;
            margin: 40px 0 30px;
            color: #c1bdb5;
            font-size: 1.05rem;
            line-height: 1.8;
        }

        .ind-music-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 25px;
        }

        .ind-music-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 20px;
            padding: 16px 21px;
            border: 2px solid var(--music-red);
            background: var(--music-red);
            color: white;
            font-family: var(--ind-display, sans-serif);
            font-size: .9rem;
            font-weight: 900;
            letter-spacing: 1px;
            text-decoration: none;
            transition: .25s ease;
        }

        .ind-music-btn:hover {
            background: transparent;
            color: white;
            transform: translateY(-4px);
            box-shadow: 5px 5px 0 var(--music-red);
        }

        .ind-music-link {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            color: white;
            font-family: var(--ind-display, sans-serif);
            font-size: .85rem;
            font-weight: 900;
            letter-spacing: 1px;
            text-decoration: none;
        }

        .ind-music-link:hover {
            color: var(--music-red);
        }

        .ind-music-hero-side {
            position: absolute;
            top: 50%;
            right: 4%;
            display: flex;
            flex-direction: column;
            gap: 22px;
            color: #8e8980;
            font-family: var(--ind-display, sans-serif);
            font-size: .7rem;
            font-weight: 900;
            letter-spacing: 2px;
            writing-mode: vertical-rl;
            transform: translateY(-50%);
        }

        .ind-music-hero-side span:last-child {
            color: var(--music-red);
            font-size: 2rem;
        }

        .ind-music-bottom-line {
            position: absolute;
            right: 8%;
            bottom: 25px;
            left: 8%;
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding-top: 14px;
            border-top: 1px solid #45413d;
            color: #8e8980;
            font-family: var(--ind-display, sans-serif);
            font-size: .7rem;
            font-weight: 800;
            letter-spacing: 2px;
        }

        /* TICKER */

        .ind-music-ticker {
            overflow: hidden;
            padding: 17px 0;
            background: var(--music-red);
            color: white;
        }

        .ind-music-ticker-track {
            display: flex;
            width: max-content;
            animation: ind-music-scroll 32s linear infinite;
        }

        .ind-music-ticker-track span {
            flex-shrink: 0;
            padding-right: 30px;
            font-family: var(--ind-display, sans-serif);
            font-size: 1.1rem;
            font-weight: 900;
            letter-spacing: 2px;
        }

        .ind-music-ticker-track b {
            padding: 0 15px;
            color: var(--music-black);
        }

        @keyframes ind-music-scroll {
            to {
                transform: translateX(-50%);
            }
        }

        /* INTRO */

        .ind-music-intro {
            display: grid;
            grid-template-columns: 1.1fr .9fr;
            gap: 70px;
            padding: 120px 9%;
            background: var(--music-paper);
            color: var(--music-black);
        }

        .ind-music-intro h2,
        .ind-music-section-head h2 {
            margin: 25px 0 0;
            font-family: var(--ind-display, sans-serif);
            font-size: clamp(3.2rem, 6vw, 6rem);
            font-weight: 900;
            line-height: .88;
            letter-spacing: -3px;
        }

        .ind-music-intro h2 span,
        .ind-music-section-head h2 span {
            color: var(--music-red);
        }

        .ind-music-intro-copy {
            align-self: end;
            max-width: 480px;
        }

        .ind-music-intro-copy p {
            color: #565149;
            font-size: 1rem;
            line-height: 1.9;
        }

        /* DÉCOUVERTES */

        .ind-music-discoveries {
            padding: 115px 7%;
            background: var(--music-white);
            color: var(--music-black);
        }

        .ind-music-section-head {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 25px;
            max-width: 1250px;
            margin: 0 auto 55px;
        }

        .ind-music-issue {
            padding: 8px 12px;
            border: 1px solid var(--music-black);
            color: var(--music-black);
            font-family: var(--ind-display, sans-serif);
            font-size: .72rem;
            font-weight: 900;
            letter-spacing: 1px;
            transform: rotate(-2deg);
        }

        .ind-music-grid {
            display: grid;
            grid-template-columns: 1.2fr 1fr 1fr;
            gap: 25px;
            max-width: 1250px;
            margin: auto;
        }

        .ind-music-card {
            min-width: 0;
        }

        .ind-music-cover {
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: center;
            min-height: 350px;
            padding: 28px;
            overflow: hidden;
            box-shadow: 7px 7px 0 var(--music-black);
            transition: .3s ease;
        }

        .ind-music-card:hover .ind-music-cover {
            transform: translate(-4px, -5px) rotate(-1deg);
            box-shadow: 12px 12px 0 var(--music-red);
        }

        .ind-music-cover-one {
            background: var(--music-red);
            color: white;
        }

        .ind-music-cover-two {
            background: #d4c8a8;
            color: var(--music-black);
            transform: rotate(1deg);
        }

        .ind-music-cover-three {
            background: var(--music-black);
            color: white;
            transform: rotate(-1deg);
        }

        .ind-music-cover-top {
            position: absolute;
            top: 18px;
            left: 20px;
            font-family: var(--ind-display, sans-serif);
            font-size: .7rem;
            font-weight: 900;
            letter-spacing: 2px;
        }

        .ind-music-cover-title {
            position: relative;
            z-index: 1;
            font-family: var(--ind-marker, cursive);
            font-size: clamp(3rem, 5vw, 5rem);
            line-height: .85;
            transform: rotate(-5deg);
        }

        .ind-music-cover-symbol {
            position: absolute;
            right: 5px;
            bottom: -40px;
            font-size: 12rem;
            opacity: .17;
        }

        .ind-music-cover-bottom {
            position: absolute;
            bottom: 20px;
            left: 20px;
            font-family: var(--ind-display, sans-serif);
            font-size: .7rem;
            font-weight: 900;
            letter-spacing: 2px;
        }

        .ind-music-card-info {
            padding-top: 25px;
        }

        .ind-music-meta {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            color: var(--music-red);
            font-family: var(--ind-display, sans-serif);
            font-size: .7rem;
            font-weight: 900;
            letter-spacing: 1px;
        }

        .ind-music-meta span:last-child {
            color: var(--music-grey);
        }

        .ind-music-card h3 {
            margin: 17px 0 12px;
            font-family: var(--ind-display, sans-serif);
            font-size: 1.65rem;
            font-weight: 900;
            line-height: 1;
        }

        .ind-music-card p {
            color: #666157;
            font-size: .9rem;
            line-height: 1.7;
        }

        .ind-music-placeholder {
            display: inline-block;
            margin-top: 8px;
            padding: 6px 9px;
            border: 1px dashed #aaa;
            color: var(--music-grey);
            font-family: var(--ind-display, sans-serif);
            font-size: .7rem;
            font-weight: 900;
            letter-spacing: 1px;
        }

        /* GENRES */

        .ind-music-univers {
            padding: 115px 7%;
            background: var(--music-black);
        }

        .ind-music-univers .ind-music-section-head {
            max-width: 1250px;
        }

        .ind-music-genre-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            max-width: 1250px;
            margin: auto;
        }

        .ind-music-genre {
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: 290px;
            padding: 25px;
            overflow: hidden;
            transition: .3s ease;
        }

        .ind-music-genre:hover {
            transform: translateY(-8px) rotate(-1deg);
        }

        .ind-music-genre>span {
            font-family: var(--ind-display, sans-serif);
            font-size: .8rem;
            font-weight: 900;
        }

        .ind-music-genre h3 {
            position: relative;
            z-index: 1;
            margin: 30px 0;
            font-family: var(--ind-display, sans-serif);
            font-size: clamp(2rem, 3vw, 3.5rem);
            font-weight: 900;
            line-height: .9;
        }

        .ind-music-genre small {
            position: relative;
            z-index: 1;
            font-family: var(--ind-display, sans-serif);
            font-size: .65rem;
            font-weight: 900;
            letter-spacing: 2px;
        }

        .ind-music-genre i {
            position: absolute;
            right: 10px;
            bottom: 35px;
            font-size: 6rem;
            opacity: .15;
        }

        .genre-red {
            background: var(--music-red);
            color: white;
        }

        .genre-paper {
            background: var(--music-paper);
            color: var(--music-black);
        }

        .genre-dark {
            background: #34312e;
            color: white;
            border: 1px solid #555;
        }

        .genre-grey {
            background: #858078;
            color: var(--music-black);
        }

        /* SCÈNE */

        .ind-music-scene {
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: var(--music-paper);
            color: var(--music-black);
        }

        .ind-music-scene-visual {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 520px;
            overflow: hidden;
            background:
                radial-gradient(circle, #48423b 1px, transparent 1.5px),
                #d1c8b5;
            background-size: 9px 9px;
        }

        .ind-music-scene-circle {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 300px;
            height: 300px;
            border: 12px solid var(--music-red);
            border-radius: 50%;
            background: var(--music-black);
            color: white;
            font-family: var(--ind-marker, cursive);
            font-size: 3.2rem;
            line-height: .9;
            text-align: center;
            transform: rotate(-12deg);
            box-shadow: 15px 15px 0 rgba(0, 0, 0, .15);
        }

        .ind-music-scene-note {
            position: absolute;
            right: 20px;
            bottom: 25px;
            padding: 9px 13px;
            background: var(--music-red);
            color: white;
            font-family: var(--ind-display, sans-serif);
            font-size: .8rem;
            font-weight: 900;
            letter-spacing: 2px;
            transform: rotate(-3deg);
        }

        .ind-music-scene-copy {
            align-self: center;
            padding: 90px 10%;
        }

        .ind-music-scene-copy h2 {
            margin: 30px 0;
            font-family: var(--ind-display, sans-serif);
            font-size: clamp(3rem, 5vw, 5rem);
            font-weight: 900;
            line-height: .9;
        }

        .ind-music-scene-copy h2 span {
            color: var(--music-red);
        }

        .ind-music-scene-copy p {
            max-width: 470px;
            margin-bottom: 30px;
            color: #625d53;
            line-height: 1.9;
        }

        /* CTA */

        .ind-music-submit {
            padding: 110px 25px;
            background: var(--music-red);
            color: white;
            text-align: center;
        }

        .ind-music-submit .ind-music-label {
            color: white;
        }

        .ind-music-submit h2 {
            margin: 30px 0 25px;
            font-family: var(--ind-marker, cursive);
            font-size: clamp(4rem, 9vw, 8rem);
            line-height: .85;
            transform: rotate(-2deg);
        }

        .ind-music-submit h2 span {
            color: var(--music-black);
        }

        .ind-music-submit p {
            max-width: 560px;
            margin: 0 auto 30px;
            color: rgba(255, 255, 255, .9);
            line-height: 1.8;
        }

        .ind-music-btn-light {
            border-color: white;
            background: white;
            color: var(--music-black);
        }

        .ind-music-btn-light:hover {
            color: white;
        }

        /* FOOTER */

        .ind-music-footer {
            padding: 80px 25px;
            background: var(--music-black);
            text-align: center;
        }

        .ind-music-footer>span {
            color: #999;
            font-family: var(--ind-display, sans-serif);
            font-size: .8rem;
            font-weight: 900;
            letter-spacing: 3px;
        }

        .ind-music-footer h2 {
            margin: 20px 0 30px;
            font-family: var(--ind-marker, cursive);
            font-size: clamp(3.5rem, 9vw, 7rem);
        }

        .ind-music-footer h2 span {
            color: var(--music-red);
        }

        .ind-music-footer a {
            display: inline-flex;
            gap: 15px;
            padding-bottom: 8px;
            border-bottom: 2px solid var(--music-red);
            color: white;
            font-family: var(--ind-display, sans-serif);
            font-weight: 900;
            letter-spacing: 1px;
            text-decoration: none;
        }

        .ind-music-footer a:hover {
            color: var(--music-red);
        }

        /* RESPONSIVE */

        @media (max-width: 900px) {
            .ind-music-hero {
                min-height: 600px;
            }

            .ind-music-hero-side {
                display: none;
            }

            .ind-music-intro {
                grid-template-columns: 1fr;
                gap: 35px;
                padding: 90px 7%;
            }

            .ind-music-grid {
                grid-template-columns: 1fr 1fr;
            }

            .ind-music-card:first-child {
                grid-column: 1 / -1;
            }

            .ind-music-genre-grid {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 575px) {
            .ind-music-header {
                font-size: .62rem;
                letter-spacing: 1px;
            }

            .ind-music-hero {
                min-height: 620px;
                padding: 80px 25px 100px;
            }

            .ind-music-hero h1 {
                font-size: clamp(4.5rem, 19vw, 6rem);
                letter-spacing: -4px;
            }

            .ind-music-hero-content>p {
                font-size: .95rem;
            }

            .ind-music-bottom-line {
                right: 25px;
                left: 25px;
                font-size: .55rem;
                letter-spacing: 1px;
            }

            .ind-music-bottom-line span:last-child {
                display: none;
            }

            .ind-music-actions {
                align-items: flex-start;
                flex-direction: column;
            }

            .ind-music-discoveries,
            .ind-music-univers {
                padding: 85px 22px;
            }

            .ind-music-section-head {
                align-items: flex-start;
                flex-direction: column;
            }

            .ind-music-section-head h2,
            .ind-music-intro h2 {
                font-size: 3.4rem;
            }

            .ind-music-grid {
                grid-template-columns: 1fr;
            }

            .ind-music-card:first-child {
                grid-column: auto;
            }

            .ind-music-cover {
                min-height: 320px;
            }

            .ind-music-genre-grid {
                grid-template-columns: 1fr 1fr;
                gap: 10px;
            }

            .ind-music-genre {
                min-height: 220px;
                padding: 17px;
            }

            .ind-music-genre h3 {
                font-size: 2rem;
            }

            .ind-music-genre i {
                font-size: 4rem;
            }

            .ind-music-scene {
                grid-template-columns: 1fr;
            }

            .ind-music-scene-visual {
                min-height: 370px;
            }

            .ind-music-scene-circle {
                width: 230px;
                height: 230px;
                font-size: 2.5rem;
            }

            .ind-music-scene-copy {
                padding: 75px 25px;
            }

            .ind-music-scene-copy h2 {
                font-size: 3.4rem;
            }

            .ind-music-submit {
                padding: 85px 25px;
            }

            .ind-music-submit h2 {
                font-size: 4rem;
            }
        }

        @media (prefers-reduced-motion: reduce) {

            .ind-music *,
            .ind-music *::before,
            .ind-music *::after {
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: .01ms !important;
            }
        }
    </style>

</x-app-layout>
