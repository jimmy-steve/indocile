<x-app-layout>

    <x-slot name="header">
        <div class="sr-header">
            <span>INDOCILE / ARCHIVES / RECHERCHE</span>
            <span>EXPLORE LE WEB HORS DES RANGS.</span>
        </div>
    </x-slot>

    <style>
        .sr-page {
            --sr-black: #111;
            --sr-red: #d92727;
            --sr-paper: #e8e3d5;
            --sr-white: #f5f2e9;
            --sr-grey: #777268;
            color: var(--sr-black);
            background: var(--sr-paper);
            font-family: var(--ind-body, 'DM Sans', sans-serif);
            overflow: hidden;
        }

        .sr-page * {
            box-sizing: border-box;
        }

        .sr-topline {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 13px 5%;
            color: var(--sr-white);
            background: var(--sr-black);
            font-family: var(--ind-display, sans-serif);
            font-size: .75rem;
            font-weight: 800;
            letter-spacing: 2px;
        }

        .sr-hero {
            position: relative;
            padding: 95px 7% 85px;
            background:
                radial-gradient(circle, rgba(17, 17, 17, .12) 1px, transparent 1.5px),
                var(--sr-paper);
            background-size: 8px 8px;
            border-bottom: 2px solid var(--sr-black);
        }

        .sr-hero::after {
            content: "FIND SOMETHING";
            position: absolute;
            right: -25px;
            bottom: 20px;
            color: rgba(17, 17, 17, .055);
            font-family: var(--ind-marker, cursive);
            font-size: clamp(3rem, 10vw, 9rem);
            transform: rotate(-8deg);
            pointer-events: none;
        }

        .sr-eyebrow {
            display: inline-block;
            padding: 7px 12px;
            color: white;
            background: var(--sr-red);
            font-family: var(--ind-display, sans-serif);
            font-size: .8rem;
            font-weight: 900;
            letter-spacing: 2px;
            transform: rotate(-2deg);
        }

        .sr-title {
            position: relative;
            z-index: 1;
            max-width: 1000px;
            margin: 25px 0 15px;
            font-family: var(--ind-display, sans-serif);
            font-size: clamp(4.5rem, 12vw, 10rem);
            font-weight: 900;
            line-height: .77;
            letter-spacing: -5px;
            text-transform: uppercase;
        }

        .sr-title span {
            display: block;
            color: var(--sr-red);
            -webkit-text-stroke: 1px var(--sr-red);
        }

        .sr-description {
            position: relative;
            z-index: 1;
            max-width: 520px;
            margin: 30px 0 40px;
            font-size: 1rem;
            font-weight: 600;
            line-height: 1.7;
        }

        .sr-search-box {
            position: relative;
            z-index: 2;
            display: flex;
            max-width: 850px;
            min-height: 76px;
            padding: 7px;
            background: var(--sr-white);
            border: 2px solid var(--sr-black);
            box-shadow: 8px 8px 0 var(--sr-black);
            transform: rotate(-.5deg);
            transition: transform .25s ease, box-shadow .25s ease;
        }

        .sr-search-box:focus-within {
            transform: rotate(0);
            box-shadow: 11px 11px 0 var(--sr-red);
        }

        .sr-search-box input {
            flex: 1;
            width: 100%;
            min-width: 0;
            padding: 12px 20px;
            color: var(--sr-black);
            background: transparent;
            border: 0;
            outline: 0;
            font-family: var(--ind-display, sans-serif);
            font-size: clamp(1.2rem, 3vw, 1.8rem);
            font-weight: 800;
        }

        .sr-search-box input::placeholder {
            color: #999286;
        }

        .sr-search-box button {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            padding: 0 25px;
            color: white;
            background: var(--sr-red);
            border: 0;
            font-family: var(--ind-display, sans-serif);
            font-size: 1rem;
            font-weight: 900;
            letter-spacing: 1px;
            cursor: pointer;
            transition: color .2s, background .2s;
        }

        .sr-search-box button:hover {
            color: var(--sr-black);
            background: var(--sr-paper);
        }

        .sr-search-box button i {
            font-size: 1.25rem;
        }

        .sr-hint {
            display: block;
            margin-top: 20px;
            color: var(--sr-grey);
            font-family: var(--ind-display, sans-serif);
            font-size: .75rem;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .sr-hint strong {
            color: var(--sr-red);
        }

        .sr-ticker {
            overflow: hidden;
            padding: 15px 0;
            color: var(--sr-white);
            background: var(--sr-red);
            border-bottom: 2px solid var(--sr-black);
            white-space: nowrap;
        }

        .sr-ticker-track {
            display: inline-flex;
            gap: 35px;
            min-width: max-content;
            animation: sr-marquee 25s linear infinite;
            font-family: var(--ind-display, sans-serif);
            font-size: 1.2rem;
            font-weight: 900;
            letter-spacing: 2px;
        }

        @keyframes sr-marquee {
            to {
                transform: translateX(-50%);
            }
        }

        .sr-content {
            padding: 75px 7%;
        }

        .sr-section-heading {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 30px;
            border-bottom: 3px solid var(--sr-black);
            padding-bottom: 15px;
        }

        .sr-section-heading h2 {
            margin: 0;
            font-family: var(--ind-display, sans-serif);
            font-size: clamp(2.4rem, 5vw, 4.5rem);
            font-weight: 900;
            line-height: .9;
            text-transform: uppercase;
        }

        .sr-section-heading span {
            color: var(--sr-red);
            font-family: var(--ind-marker, cursive);
            font-size: .9rem;
            transform: rotate(-4deg);
        }

        .sr-category-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
        }

        .sr-category {
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: 190px;
            padding: 22px;
            color: var(--sr-black);
            background: var(--sr-white);
            border: 2px solid var(--sr-black);
            text-decoration: none;
            transition: transform .2s, box-shadow .2s, background .2s;
        }

        .sr-category:nth-child(2n) {
            background: #d9d2c1;
        }

        .sr-category:hover {
            color: var(--sr-black);
            background: white;
            transform: translate(-4px, -4px) rotate(-1deg);
            box-shadow: 7px 7px 0 var(--sr-red);
        }

        .sr-category-icon {
            font-size: 2rem;
        }

        .sr-category h3 {
            margin: 20px 0 5px;
            font-family: var(--ind-display, sans-serif);
            font-size: 2rem;
            font-weight: 900;
            text-transform: uppercase;
        }

        .sr-category p {
            margin: 0;
            color: #625e55;
            font-size: .85rem;
            line-height: 1.5;
        }

        .sr-category-arrow {
            position: absolute;
            top: 20px;
            right: 20px;
            color: var(--sr-red);
            font-size: 1.2rem;
        }

        .sr-results {
            padding: 75px 7%;
            color: var(--sr-white);
            background: var(--sr-black);
        }

        .sr-results .sr-section-heading {
            border-color: rgba(255, 255, 255, .3);
        }

        .sr-results .sr-section-heading h2 {
            color: var(--sr-white);
        }

        .sr-results-count {
            color: #aaa49a;
            font-size: .85rem;
        }

        .sr-result {
            display: grid;
            grid-template-columns: 75px 1fr auto;
            align-items: center;
            gap: 22px;
            padding: 25px 15px;
            color: var(--sr-white);
            border-bottom: 1px solid rgba(255, 255, 255, .2);
            text-decoration: none;
            transition: background .2s, padding .2s;
        }

        .sr-result:hover {
            padding-right: 25px;
            padding-left: 25px;
            color: white;
            background: #252525;
        }

        .sr-result-icon {
            display: grid;
            width: 65px;
            height: 65px;
            place-items: center;
            color: var(--sr-black);
            background: var(--sr-paper);
            font-size: 1.6rem;
            transform: rotate(-3deg);
        }

        .sr-result-category {
            color: #ff5959;
            font-family: var(--ind-display, sans-serif);
            font-size: .75rem;
            font-weight: 900;
            letter-spacing: 2px;
        }

        .sr-result h3 {
            margin: 5px 0;
            font-family: var(--ind-display, sans-serif);
            font-size: 1.8rem;
            font-weight: 900;
            text-transform: uppercase;
        }

        .sr-result p {
            max-width: 650px;
            margin: 0;
            color: #aaa49a;
            font-size: .9rem;
            line-height: 1.6;
        }

        .sr-result-arrow {
            color: var(--sr-red);
            font-size: 1.7rem;
        }

        .sr-empty {
            padding: 50px 20px;
            text-align: center;
            border: 1px dashed rgba(255, 255, 255, .35);
        }

        .sr-empty i {
            display: block;
            margin-bottom: 15px;
            color: var(--sr-red);
            font-size: 3rem;
        }

        .sr-empty h3 {
            font-family: var(--ind-display, sans-serif);
            font-size: 2.5rem;
            font-weight: 900;
            text-transform: uppercase;
        }

        .sr-empty p {
            color: #aaa49a;
        }

        .sr-empty a {
            display: inline-block;
            margin-top: 15px;
            padding: 12px 18px;
            color: white;
            background: var(--sr-red);
            font-family: var(--ind-display, sans-serif);
            font-weight: 900;
            text-decoration: none;
        }

        .sr-bottom {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            padding: 35px 7%;
            color: var(--sr-black);
            background: var(--sr-paper);
        }

        .sr-bottom strong {
            font-family: var(--ind-marker, cursive);
            font-size: 1.2rem;
            transform: rotate(-3deg);
        }

        .sr-bottom a {
            color: var(--sr-red);
            font-family: var(--ind-display, sans-serif);
            font-weight: 900;
            text-decoration: none;
            text-transform: uppercase;
        }

        @media (max-width: 767.98px) {
            .sr-hero {
                padding: 65px 6%;
            }

            .sr-title {
                letter-spacing: -2px;
            }

            .sr-search-box {
                min-height: 65px;
            }

            .sr-search-box input {
                padding: 10px;
            }

            .sr-search-box button {
                padding: 0 16px;
            }

            .sr-category-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .sr-result {
                grid-template-columns: 55px 1fr auto;
                gap: 12px;
            }

            .sr-result-icon {
                width: 50px;
                height: 50px;
            }

            .sr-result h3 {
                font-size: 1.4rem;
            }

            .sr-content,
            .sr-results {
                padding: 55px 6%;
            }
        }

        @media (max-width: 480px) {
            .sr-topline {
                font-size: .62rem;
            }

            .sr-category-grid {
                grid-template-columns: 1fr;
            }

            .sr-category {
                min-height: 155px;
            }

            .sr-search-box button span {
                display: none;
            }

            .sr-search-box button {
                padding: 0 18px;
            }

            .sr-result {
                grid-template-columns: 45px 1fr;
            }

            .sr-result-icon {
                width: 42px;
                height: 42px;
                font-size: 1.2rem;
            }

            .sr-result-arrow {
                display: none;
            }

            .sr-bottom {
                align-items: flex-start;
                flex-direction: column;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .sr-ticker-track {
                animation: none;
            }

            .sr-category,
            .sr-result,
            .sr-search-box {
                transition: none;
            }
        }
    </style>

    <main class="sr-page">

        <div class="sr-topline">
            <span>INDOCILE — MOTEUR DE DÉCOUVERTE</span>
            <span>NO ALGORITHM. JUST CURIOSITY.</span>
        </div>

        <section class="sr-hero">

            <span class="sr-eyebrow">ARCHIVES / CULTURE / LIBERTÉ</span>

            <h1 class="sr-title">
                CHERCHE.
                <span>FOUILLE.</span>
                DÉCOUVRE.
            </h1>

            <p class="sr-description">
                Pas besoin de suivre la foule.
                Trouve des idées, des artistes, de la musique et des publications
                qui sortent des sentiers battus.
            </p>

            <form action="{{ route('search') }}" method="GET" class="sr-search-box">

                <label for="srSearchInput" class="visually-hidden">
                    Que recherchez-vous ?
                </label>

                <input id="srSearchInput" type="search" name="q" value="{{ $query }}"
                    placeholder="QU'EST-CE QU'ON CHERCHE ?" autocomplete="off" autofocus>

                <button type="submit">
                    <i class="bi bi-search"></i>
                    <span>GO !</span>
                </button>

            </form>

            <span class="sr-hint">
                <strong>CONSEIL :</strong>
                essaie « punk », « artistes », « fanzines » ou « culture ».
            </span>

        </section>

        <div class="sr-ticker">
            <div class="sr-ticker-track">
                <span>✳ CHERCHE AUTREMENT</span>
                <span>✳ DÉCOUVRE L'INDÉPENDANT</span>
                <span>✳ SORS DU CADRE</span>
                <span>✳ LE WEB EST À NOUS</span>
                <span>✳ CHERCHE AUTREMENT</span>
                <span>✳ DÉCOUVRE L'INDÉPENDANT</span>
                <span>✳ SORS DU CADRE</span>
                <span>✳ LE WEB EST À NOUS</span>
            </div>
        </div>

        @if ($hasSearched)

            <section class="sr-results">

                <div class="sr-section-heading">
                    <h2>LES TROUVAILLES</h2>
                    <span>Résultats de recherche</span>
                </div>

                <p class="sr-results-count mb-4">
                    {{ $results->count() }}
                    résultat(s) pour
                    <strong class="text-white">« {{ $query }} »</strong>
                </p>

                @forelse ($results as $result)
                    <a href="{{ $result['url'] }}" class="sr-result">

                        <div class="sr-result-icon">
                            <i class="bi {{ $result['icon'] }}"></i>
                        </div>

                        <div>
                            <span class="sr-result-category">
                                {{ $result['category'] }}
                            </span>

                            <h3>{{ $result['title'] }}</h3>

                            <p>{{ $result['description'] }}</p>
                        </div>

                        <i class="bi bi-arrow-up-right sr-result-arrow"></i>

                    </a>

                @empty

                    <div class="sr-empty">
                        <i class="bi bi-binoculars"></i>

                        <h3>Rien dans les archives.</h3>

                        <p>
                            On n'a rien trouvé avec ces mots.
                            Essaie autrement. Les bonnes découvertes prennent parfois du temps.
                        </p>

                        <a href="{{ route('search') }}">
                            RECOMMENCER LA RECHERCHE
                        </a>
                    </div>
                @endforelse

            </section>
        @else
            <section class="sr-content">

                <div class="sr-section-heading">
                    <h2>COMMENCE À FOUILLER.</h2>
                    <span>Pas de mauvaise piste.</span>
                </div>

                <div class="sr-category-grid">

                    <a href="{{ route('culture') }}" class="sr-category">
                        <i class="bi bi-megaphone sr-category-icon"></i>
                        <i class="bi bi-arrow-up-right sr-category-arrow"></i>
                        <div>
                            <h3>Culture</h3>
                            <p>Des idées qui dérangent. Des voix qui existent.</p>
                        </div>
                    </a>

                    <a href="{{ route('musique') }}" class="sr-category">
                        <i class="bi bi-vinyl sr-category-icon"></i>
                        <i class="bi bi-arrow-up-right sr-category-arrow"></i>
                        <div>
                            <h3>Musique</h3>
                            <p>Du son indépendant. Du bruit. De la liberté.</p>
                        </div>
                    </a>

                    <a href="{{ route('artistes') }}" class="sr-category">
                        <i class="bi bi-brush sr-category-icon"></i>
                        <i class="bi bi-arrow-up-right sr-category-arrow"></i>
                        <div>
                            <h3>Artistes</h3>
                            <p>Des gens qui créent sans attendre la permission.</p>
                        </div>
                    </a>

                    <a href="{{ route('fanzines') }}" class="sr-category">
                        <i class="bi bi-journal-richtext sr-category-icon"></i>
                        <i class="bi bi-arrow-up-right sr-category-arrow"></i>
                        <div>
                            <h3>Fanzines</h3>
                            <p>Du papier, des idées et du contenu sans filtre.</p>
                        </div>
                    </a>

                    <a href="{{ route('repertoire') }}" class="sr-category">
                        <i class="bi bi-collection sr-category-icon"></i>
                        <i class="bi bi-arrow-up-right sr-category-arrow"></i>
                        <div>
                            <h3>Répertoire</h3>
                            <p>Des projets et des ressources à découvrir.</p>
                        </div>
                    </a>

                    <a href="{{ route('communaute') }}" class="sr-category">
                        <i class="bi bi-people sr-category-icon"></i>
                        <i class="bi bi-arrow-up-right sr-category-arrow"></i>
                        <div>
                            <h3>Communauté</h3>
                            <p>Des esprits libres. Des conversations vivantes.</p>
                        </div>
                    </a>

                </div>

            </section>

        @endif

        <footer class="sr-bottom">
            <strong>RESTE INDOCILE.</strong>

            <a href="{{ route('home') }}">
                Retour à l'accueil
                <i class="bi bi-arrow-up-right"></i>
            </a>
        </footer>

    </main>

</x-app-layout>
