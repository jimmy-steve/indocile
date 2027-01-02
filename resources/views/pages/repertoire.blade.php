<x-app-layout>

    <x-slot name="header">
        <div class="rp-topbar">
            <span>INDOCILE / INDEX INDÉPENDANT</span>
            <span>RÉPERTOIRE PUBLIC — ÉDITION 001</span>
        </div>
    </x-slot>

    <main class="rp-page">

        {{-- HERO --}}
        <section class="rp-hero">
            <div class="rp-grid-bg"></div>

            <div class="rp-hero-top">
                <span>BASE DE DONNÉES NON CONFORME</span>
                <span>INDEX / 001—999</span>
            </div>

            <div class="rp-hero-content">
                <div>
                    <span class="rp-eyebrow">LES BONNES ADRESSES SONT FAITES POUR CIRCULER.</span>

                    <h1>
                        TROUVE<br>
                        <span>TON</span><br>
                        MONDE<span class="rp-red">.</span>
                    </h1>

                    <p>
                        Des lieux, des collectifs, des labels, des médias,
                        des créateurs et des ressources qui font les choses autrement.
                    </p>

                    <a href="#index" class="rp-button">
                        EXPLORER L'INDEX <i class="bi bi-arrow-down-right"></i>
                    </a>
                </div>

                <div class="rp-radar">
                    <div class="rp-radar-ring rp-ring-one"></div>
                    <div class="rp-radar-ring rp-ring-two"></div>
                    <div class="rp-radar-ring rp-ring-three"></div>
                    <div class="rp-radar-cross"></div>
                    <div class="rp-radar-center">IND<br>✳<br>001</div>
                    <span class="rp-radar-label rp-label-one">CULTURE</span>
                    <span class="rp-radar-label rp-label-two">DIY</span>
                    <span class="rp-radar-label rp-label-three">MUSIQUE</span>
                    <span class="rp-radar-label rp-label-four">LIBERTÉ</span>
                    <span class="rp-radar-coordinate">45°30' N / 73°34' W</span>
                </div>
            </div>

            <div class="rp-hero-bottom">
                <span>NE SUIS PAS LA CARTE.</span>
                <span>DÉCOUVRE CE QU'ELLE NE MONTRE PAS.</span>
            </div>
        </section>

        {{-- INDEX STRIP --}}
        <section class="rp-index-strip">
            <span>INDEX INDÉPENDANT</span>

            <span>{{ $entriesCount }} FICHES PUBLIÉES</span>

            <span>{{ $categoriesCount }} CATÉGORIES ACTIVES</span>

            <span>INDEX OUVERT / 24—7</span>
        </section>

        {{-- INTRO --}}
        <section class="rp-intro" id="index">
            <div class="rp-section-tag">01 / POURQUOI CE RÉPERTOIRE</div>

            <div class="rp-intro-grid">
                <h2>
                    LE WEB EST<br>
                    IMMENSE.<br>
                    <span>FAUT SAVOIR<br>OÙ REGARDER.</span>
                </h2>

                <div class="rp-intro-copy">
                    <span class="rp-hand-note">Perds-toi intelligemment.</span>
                    <p>
                        Les bonnes découvertes ne sont pas toujours en première page.
                        Certaines se cachent dans les petites salles, les projets
                        indépendants, les ateliers et les communautés.
                    </p>
                    <p>
                        On rassemble ici des pistes pour aller plus loin.
                        Un index ouvert, appelé à grandir avec sa communauté.
                    </p>
                </div>
            </div>
        </section>

        {{-- CATEGORIES --}}
        {{-- <section class="rp-categories">
            <div class="rp-section-tag">02 / CLASSIFICATION</div>

            <div class="rp-category-heading">
                <h2>CHOISIS<br>TA <span>PORTE.</span></h2>
                <span class="rp-category-aside">UNIVERS / CATÉGORIES / ENTRÉES</span>
            </div>

            <div class="rp-category-grid">

                <a href="{{ route('culture') }}" class="rp-category rp-cat-red">
                    <span class="rp-cat-number">01</span>
                    <i class="bi bi-lightning-charge"></i>
                    <strong>CULTURE</strong>
                    <small>Idées, mouvements, découvertes</small>
                    <span class="rp-cat-enter">ENTRER ↗</span>
                </a>

                <a href="{{ route('musique') }}" class="rp-category rp-cat-paper">
                    <span class="rp-cat-number">02</span>
                    <i class="bi bi-volume-up"></i>
                    <strong>MUSIQUE</strong>
                    <small>Labels, groupes, scènes et sons</small>
                    <span class="rp-cat-enter">ENTRER ↗</span>
                </a>

                <a href="{{ route('artistes') }}" class="rp-category rp-cat-dark">
                    <span class="rp-cat-number">03</span>
                    <i class="bi bi-brush"></i>
                    <strong>CRÉATION</strong>
                    <small>Artistes, ateliers et collectifs</small>
                    <span class="rp-cat-enter">ENTRER ↗</span>
                </a>

                <a href="{{ route('fanzines') }}" class="rp-category rp-cat-outline">
                    <span class="rp-cat-number">04</span>
                    <i class="bi bi-journal-richtext"></i>
                    <strong>PUBLICATIONS</strong>
                    <small>Fanzines, revues et médias</small>
                    <span class="rp-cat-enter">ENTRER ↗</span>
                </a>

            </div>
        </section> --}}
        {{-- CATEGORIES --}}
        <section class="rp-categories">

            <div class="rp-section-tag">02 / CLASSIFICATION</div>

            <div class="rp-category-heading">
                <h2>CHOISIS<br>TA <span>PORTE.</span></h2>

                <span class="rp-category-aside">
                    {{ $categoriesCount }} UNIVERS / CATÉGORIES
                </span>
            </div>

            <div class="rp-category-grid">

                @forelse ($categories as $index => $category)
                    <a href="{{ route('repertoire', ['category' => $category->slug]) }}"
                        class="rp-category {{ ['rp-cat-red', 'rp-cat-paper', 'rp-cat-dark', 'rp-cat-outline'][$index % 4] }}">

                        <span class="rp-cat-number">
                            {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                        </span>

                        <i class="bi {{ $category->icon ?: 'bi-folder2-open' }}"></i>

                        <strong>{{ $category->name }}</strong>

                        <small>
                            {{ $category->published_entries_count }}
                            {{ $category->published_entries_count > 1 ? 'fiches' : 'fiche' }}
                        </small>

                        <span class="rp-cat-enter">EXPLORER ↗</span>

                    </a>

                @empty

                    <div class="rp-empty-state">
                        <i class="bi bi-folder-x"></i>
                        <h3>AUCUNE CATÉGORIE DISPONIBLE</h3>
                        <p>Les catégories du répertoire seront bientôt publiées.</p>
                    </div>
                @endforelse

            </div>

        </section>

        {{-- INDEX VISUEL --}}
        {{-- <section class="rp-directory">
            <div class="rp-directory-heading">
                <div>
                    <div class="rp-section-tag">03 / L'INDEX</div>
                    <h2>LES PISTES<br><span>À SUIVRE.</span></h2>
                </div>

                <div class="rp-index-stamp">
                    INDEX<br>OUVERT<br>24/7
                </div>
            </div>

            <div class="rp-directory-list">

                <article class="rp-entry">
                    <div class="rp-entry-id">001</div>
                    <div class="rp-entry-icon"><i class="bi bi-music-note-beamed"></i></div>
                    <div class="rp-entry-main">
                        <span>SCÈNE / MUSIQUE</span>
                        <h3>Les scènes indépendantes</h3>
                        <p>Des espaces pour découvrir les artistes et les sons hors circuit.</p>
                    </div>
                    <div class="rp-entry-status">À EXPLORER</div>
                    <a href="{{ route('musique') }}" aria-label="Explorer la musique"><i
                            class="bi bi-arrow-up-right"></i></a>
                </article>

                <article class="rp-entry">
                    <div class="rp-entry-id">002</div>
                    <div class="rp-entry-icon"><i class="bi bi-people"></i></div>
                    <div class="rp-entry-main">
                        <span>RÉSEAU / COMMUNAUTÉ</span>
                        <h3>Les collectifs créatifs</h3>
                        <p>Des gens qui se regroupent pour faire avancer leurs idées.</p>
                    </div>
                    <div class="rp-entry-status">À EXPLORER</div>
                    <a href="{{ route('communaute') }}" aria-label="Explorer la communauté"><i
                            class="bi bi-arrow-up-right"></i></a>
                </article>

                <article class="rp-entry">
                    <div class="rp-entry-id">003</div>
                    <div class="rp-entry-icon"><i class="bi bi-journal-text"></i></div>
                    <div class="rp-entry-main">
                        <span>ÉDITION / DIY</span>
                        <h3>Les publications indépendantes</h3>
                        <p>Des pages fabriquées avec conviction, pas avec un budget publicitaire.</p>
                    </div>
                    <div class="rp-entry-status">À EXPLORER</div>
                    <a href="{{ route('fanzines') }}" aria-label="Explorer les fanzines"><i
                            class="bi bi-arrow-up-right"></i></a>
                </article>

                <article class="rp-entry">
                    <div class="rp-entry-id">004</div>
                    <div class="rp-entry-icon"><i class="bi bi-palette"></i></div>
                    <div class="rp-entry-main">
                        <span>ART / CRÉATION</span>
                        <h3>Les artistes indépendants</h3>
                        <p>Des univers personnels et des démarches qui sortent du cadre.</p>
                    </div>
                    <div class="rp-entry-status">À EXPLORER</div>
                    <a href="{{ route('artistes') }}" aria-label="Explorer les artistes"><i
                            class="bi bi-arrow-up-right"></i></a>
                </article>

            </div>

            <p class="rp-disclaimer">
                NOTE : ces entrées sont des portes éditoriales de démonstration.
                Les fiches réelles pourront être ajoutées et vérifiées dans l'administration.
            </p>
        </section> --}}
        {{-- INDEX VISUEL --}}
        <section class="rp-directory" id="fiches">

            <div class="rp-directory-heading">

                <div>
                    <div class="rp-section-tag">03 / L'INDEX</div>
                    <h2>LES PISTES<br><span>À SUIVRE.</span></h2>
                </div>

                <div class="rp-index-stamp">
                    INDEX<br>OUVERT<br>24/7
                </div>

            </div>

            {{-- RECHERCHE ET FILTRES --}}
            <form action="{{ route('repertoire') }}" method="GET" class="rp-filter-form">

                <div class="rp-search-field">
                    <i class="bi bi-search"></i>

                    <input type="search" name="q" value="{{ $search }}"
                        placeholder="RECHERCHER UN LIEU, UN COLLECTIF, UN PROJET...">
                </div>

                <div class="rp-filter-select">

                    <select name="category" aria-label="Filtrer par catégorie">
                        <option value="">TOUTES LES CATÉGORIES</option>

                        @foreach ($categories as $category)
                            <option value="{{ $category->slug }}" @selected($categorySlug === $category->slug)>
                                {{ $category->name }}
                            </option>
                        @endforeach

                    </select>

                </div>

                <button type="submit" class="rp-filter-button">
                    FILTRER <i class="bi bi-arrow-right"></i>
                </button>

                @if ($search || $categorySlug)
                    <a href="{{ route('repertoire') }}" class="rp-filter-reset">
                        EFFACER LES FILTRES
                    </a>
                @endif

            </form>

            {{-- RÉSULTATS --}}
            <div class="rp-results-heading">
                <span>
                    {{ $entries->total() }}
                    {{ $entries->total() > 1 ? 'RÉSULTATS' : 'RÉSULTAT' }}
                </span>

                <span>FICHES PUBLIQUES / INDOCILE</span>
            </div>

            <div class="rp-directory-list">

                @forelse ($entries as $index => $entry)
                    <article class="rp-entry">

                        <div class="rp-entry-id">
                            {{ str_pad(($entries->firstItem() ?? 1) + $index, 3, '0', STR_PAD_LEFT) }}
                        </div>

                        <div class="rp-entry-icon">

                            @if ($entry->logo)
                                <img src="{{ Storage::url($entry->logo) }}" alt="{{ $entry->name }}" loading="lazy">
                            @else
                                <i class="bi bi-building"></i>
                            @endif

                        </div>

                        <div class="rp-entry-main">

                            <span>
                                {{ $entry->categories->pluck('name')->join(' / ') ?: 'ENTRÉE INDÉPENDANTE' }}
                            </span>

                            <h3>{{ $entry->name }}</h3>

                            @if ($entry->subtitle)
                                <p>{{ $entry->subtitle }}</p>
                            @elseif ($entry->city)
                                <p>{{ $entry->city }}{{ $entry->region ? ', ' . $entry->region : '' }}</p>
                            @else
                                <p>{{ Str::limit(strip_tags($entry->description), 140) }}</p>
                            @endif

                        </div>

                        @if ($entry->is_featured)
                            <div class="rp-entry-status rp-entry-featured">
                                <i class="bi bi-star-fill"></i> À DÉCOUVRIR
                            </div>
                        @else
                            <div class="rp-entry-status">
                                INDEXÉE
                            </div>
                        @endif

                        @if ($entry->website)
                            <a href="{{ $entry->website }}" target="_blank" rel="noopener noreferrer"
                                aria-label="Visiter le site de {{ $entry->name }}">
                                <i class="bi bi-arrow-up-right"></i>
                            </a>
                        @else
                            <span class="rp-entry-no-link" aria-label="Aucun site Web renseigné">
                                <i class="bi bi-arrow-right"></i>
                            </span>
                        @endif

                    </article>

                @empty

                    <div class="rp-empty-state">
                        <i class="bi bi-search"></i>

                        <h3>AUCUNE PISTE TROUVÉE.</h3>

                        <p>
                            Aucune fiche ne correspond à ta recherche.
                            Essaie un autre terme ou explore une autre catégorie.
                        </p>

                        <a href="{{ route('repertoire') }}" class="rp-button rp-button-dark">
                            VOIR TOUT LE RÉPERTOIRE
                            <i class="bi bi-arrow-up-right"></i>
                        </a>
                    </div>
                @endforelse

            </div>

            {{-- PAGINATION --}}
            @if ($entries->hasPages())
                <div class="rp-pagination">
                    {{ $entries->links() }}
                </div>
            @endif

        </section>

        {{-- MANIFESTE --}}
        <section class="rp-manifesto">
            <div class="rp-manifesto-symbol">↗</div>
            <span>04 / LA PHILOSOPHIE</span>
            <h2>
                LE MEILLEUR<br>
                DU WEB N'EST<br>
                PAS TOUJOURS<br>
                <span>VISIBLE.</span>
            </h2>
            <p>
                On veut remettre les découvertes au centre.
                Pas les clics. Pas les tendances. Les découvertes.
            </p>
        </section>

        {{-- PROPOSER UNE ENTRÉE --}}
        <section class="rp-submit">
            <div class="rp-submit-copy">
                <span class="rp-section-tag">05 / LE RÉPERTOIRE EST OUVERT</span>
                <h2>CONNAIS<br>UNE <span>PÉPITE ?</span></h2>
                <p>
                    Un lieu, un projet, un média, un collectif ou une ressource
                    qui mérite d'être connu ? Fais circuler la découverte.
                </p>
                <a href="{{ route('communaute') }}" class="rp-button rp-button-dark">
                    PROPOSER UNE DÉCOUVERTE
                    <i class="bi bi-arrow-up-right"></i>
                </a>
            </div>

            <div class="rp-submit-art">
                <span class="rp-submit-big">SPREAD<br>THE<br>WORD.</span>
                <span class="rp-submit-small">PAS DE FRONTIÈRES. PAS DE FILTRES.</span>
                <span class="rp-submit-star">✳</span>
            </div>
        </section>

        {{-- FOOTER --}}
        <footer class="rp-footer">
            <span>INDOCILE / INDEX INDÉPENDANT</span>
            <span>LA CURIOSITÉ EST UNE FORME DE RÉSISTANCE.</span>
        </footer>

    </main>

    <style>
        .rp-page {
            --rp-black: #101010;
            --rp-red: #e02b2b;
            --rp-paper: #e8e3d5;
            --rp-white: #f5f2e9;
            color: var(--rp-white);
            background: var(--rp-black);
            font-family: 'DM Sans', sans-serif;
            overflow: hidden;
        }

        .rp-topbar {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 12px 5%;
            color: #fff;
            background: #080808;
            border-bottom: 2px solid var(--rp-red);
            font-family: 'Barlow Condensed', sans-serif;
            font-size: .75rem;
            font-weight: 900;
            letter-spacing: 2px;
        }

        .rp-hero {
            position: relative;
            isolation: isolate;
            padding: 25px 7% 20px;
            overflow: hidden;
            background: #111;
        }

        .rp-grid-bg {
            position: absolute;
            z-index: -1;
            inset: 0;
            opacity: .16;
            background-image:
                linear-gradient(#777 1px, transparent 1px),
                linear-gradient(90deg, #777 1px, transparent 1px);
            background-size: 55px 55px;
        }

        .rp-hero-top,
        .rp-hero-bottom {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: .75rem;
            font-weight: 900;
            letter-spacing: 2px;
        }

        .rp-hero-top {
            padding-bottom: 18px;
            border-bottom: 1px solid #444;
        }

        .rp-hero-content {
            display: grid;
            grid-template-columns: 1.2fr .8fr;
            align-items: center;
            gap: 50px;
            max-width: 1400px;
            margin: 75px auto;
        }

        .rp-eyebrow,
        .rp-section-tag {
            color: var(--rp-red);
            font-family: 'Barlow Condensed', sans-serif;
            font-size: .8rem;
            font-weight: 900;
            letter-spacing: 3px;
        }

        .rp-hero h1 {
            margin: 25px 0;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: clamp(5rem, 11vw, 11rem);
            font-weight: 900;
            line-height: .73;
            letter-spacing: -7px;
        }

        .rp-hero h1 span {
            color: transparent;
            -webkit-text-stroke: 2px #fff;
        }

        .rp-red {
            color: var(--rp-red);
        }

        .rp-hero-content p {
            max-width: 460px;
            margin: 30px 0;
            color: #aaa;
            line-height: 1.9;
        }

        .rp-button {
            display: inline-flex;
            align-items: center;
            gap: 25px;
            padding: 16px 20px;
            color: #111;
            background: var(--rp-red);
            font-family: 'Barlow Condensed', sans-serif;
            font-weight: 900;
            letter-spacing: 1.5px;
            text-decoration: none;
            box-shadow: 5px 5px 0 white;
            transition: .25s ease;
        }

        .rp-button:hover {
            color: #111;
            transform: translate(-4px, -4px);
            box-shadow: 9px 9px 0 white;
        }

        .rp-radar {
            position: relative;
            width: min(100%, 440px);
            aspect-ratio: 1;
            margin: auto;
            border: 1px solid #555;
            border-radius: 50%;
            background:
                radial-gradient(circle at center, #e02b2b20 0 2%, transparent 2.5%),
                repeating-radial-gradient(circle at center, transparent 0 49px, #ffffff25 50px 51px);
        }

        .rp-radar-ring {
            position: absolute;
            inset: 12%;
            border: 1px dashed #777;
            border-radius: 50%;
        }

        .rp-ring-two {
            inset: 25%;
        }

        .rp-ring-three {
            inset: 38%;
            border-style: solid;
            border-color: #e02b2b;
        }

        .rp-radar-cross {
            position: absolute;
            inset: 0;
            border-radius: 50%;
            background:
                linear-gradient(90deg, transparent 49.8%, #777 50%, transparent 50.2%),
                linear-gradient(0deg, transparent 49.8%, #777 50%, transparent 50.2%);
            opacity: .5;
        }

        .rp-radar-center {
            position: absolute;
            top: 50%;
            left: 50%;
            display: grid;
            place-content: center;
            width: 90px;
            height: 90px;
            color: white;
            background: var(--rp-red);
            border: 4px solid #111;
            border-radius: 50%;
            font-family: 'Barlow Condensed', sans-serif;
            font-weight: 900;
            line-height: 1;
            text-align: center;
            transform: translate(-50%, -50%);
            box-shadow: 0 0 0 5px #e02b2b55;
        }

        .rp-radar-label {
            position: absolute;
            padding: 5px 8px;
            color: #111;
            background: var(--rp-paper);
            font-family: 'Barlow Condensed', sans-serif;
            font-size: .75rem;
            font-weight: 900;
        }

        .rp-label-one {
            top: 15%;
            left: 10%;
            transform: rotate(-8deg);
        }

        .rp-label-two {
            top: 30%;
            right: 5%;
            transform: rotate(8deg);
        }

        .rp-label-three {
            bottom: 20%;
            left: 3%;
            transform: rotate(5deg);
        }

        .rp-label-four {
            right: 12%;
            bottom: 12%;
            transform: rotate(-8deg);
        }

        .rp-radar-coordinate {
            position: absolute;
            right: 0;
            bottom: -28px;
            color: #777;
            font-family: monospace;
            font-size: .65rem;
        }

        .rp-hero-bottom {
            padding-top: 18px;
            border-top: 1px solid #444;
        }

        .rp-index-strip {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-around;
            gap: 15px;
            padding: 17px 5%;
            color: #111;
            background: var(--rp-red);
            font-family: 'Barlow Condensed', sans-serif;
            font-size: .8rem;
            font-weight: 900;
            letter-spacing: 1px;
        }

        .rp-intro,
        .rp-categories,
        .rp-directory {
            padding: 110px 7%;
        }

        .rp-intro-grid {
            display: grid;
            grid-template-columns: 1fr .65fr;
            align-items: end;
            gap: 70px;
            margin-top: 40px;
        }

        .rp-intro h2,
        .rp-category-heading h2,
        .rp-directory-heading h2 {
            margin: 0;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: clamp(4rem, 8vw, 8rem);
            font-weight: 900;
            line-height: .77;
            letter-spacing: -4px;
        }

        .rp-intro h2 span,
        .rp-category-heading h2 span,
        .rp-directory-heading h2 span {
            color: var(--rp-red);
        }

        .rp-intro-copy {
            max-width: 450px;
            color: #bbb;
            line-height: 1.9;
        }

        .rp-hand-note {
            display: inline-block;
            margin-bottom: 20px;
            color: var(--rp-red);
            font-family: 'Rock Salt', cursive;
            font-size: .8rem;
            transform: rotate(-4deg);
        }

        .rp-category-heading,
        .rp-directory-heading {
            display: flex;
            justify-content: space-between;
            align-items: end;
            gap: 30px;
            margin: 35px 0 55px;
        }

        .rp-category-aside {
            color: #888;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: .75rem;
            font-weight: 900;
            letter-spacing: 2px;
        }

        .rp-category-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
        }

        .rp-category {
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: 300px;
            padding: 25px;
            color: #111;
            text-decoration: none;
            border: 1px solid transparent;
            transition: transform .3s ease, box-shadow .3s ease;
        }

        .rp-category:hover {
            color: #111;
            transform: translateY(-9px) rotate(-1deg);
            box-shadow: 8px 8px 0 var(--rp-red);
        }

        .rp-cat-red {
            background: var(--rp-red);
        }

        .rp-cat-paper {
            background: var(--rp-paper);
        }

        .rp-cat-dark {
            color: white;
            background: #292929;
        }

        .rp-cat-dark:hover {
            color: white;
        }

        .rp-cat-outline {
            color: white;
            border: 1px solid #666;
            background: transparent;
        }

        .rp-cat-number {
            font-family: monospace;
            font-size: .75rem;
            font-weight: 900;
        }

        .rp-category>i {
            font-size: 2.5rem;
        }

        .rp-category strong {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 2rem;
            font-weight: 900;
            line-height: 1;
        }

        .rp-category small {
            font-size: .75rem;
            opacity: .75;
        }

        .rp-cat-enter {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: .75rem;
            font-weight: 900;
            letter-spacing: 1px;
        }

        .rp-directory {
            color: #111;
            background: var(--rp-paper);
        }

        .rp-directory .rp-section-tag {
            color: var(--rp-red);
        }

        .rp-index-stamp {
            padding: 15px;
            color: var(--rp-red);
            border: 4px solid var(--rp-red);
            font-family: 'Permanent Marker', cursive;
            font-size: 1rem;
            line-height: 1;
            text-align: center;
            transform: rotate(9deg);
        }

        .rp-directory-list {
            border-top: 2px solid #111;
        }

        .rp-entry {
            display: grid;
            grid-template-columns: 60px 65px 1fr auto 35px;
            align-items: center;
            gap: 20px;
            padding: 25px 5px;
            border-bottom: 1px solid #aaa;
            transition: padding .25s ease, background .25s ease;
        }

        .rp-entry:hover {
            padding-right: 15px;
            padding-left: 15px;
            background: #ffffff80;
        }

        .rp-entry-id {
            color: #999;
            font-family: monospace;
            font-size: .9rem;
        }

        .rp-entry-icon {
            display: grid;
            place-items: center;
            width: 55px;
            height: 55px;
            color: white;
            background: #111;
            font-size: 1.4rem;
        }

        .rp-entry-main>span {
            color: var(--rp-red);
            font-family: 'Barlow Condensed', sans-serif;
            font-size: .7rem;
            font-weight: 900;
            letter-spacing: 1.5px;
        }

        .rp-entry-main h3 {
            margin: 5px 0;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 1.8rem;
            font-weight: 900;
        }

        .rp-entry-main p {
            margin: 0;
            color: #777;
            font-size: .85rem;
        }

        .rp-entry-status {
            padding: 6px 9px;
            color: #111;
            border: 1px solid #999;
            font-family: monospace;
            font-size: .65rem;
        }

        .rp-entry>a {
            color: #111;
            font-size: 1.5rem;
        }

        .rp-disclaimer {
            margin: 25px 0 0;
            color: #777;
            font-size: .75rem;
            font-style: italic;
        }

        .rp-manifesto {
            position: relative;
            padding: 130px 7%;
            overflow: hidden;
            color: white;
            background: var(--rp-red);
        }

        .rp-manifesto>span {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: .8rem;
            font-weight: 900;
            letter-spacing: 3px;
        }

        .rp-manifesto h2 {
            position: relative;
            z-index: 2;
            margin: 35px 0;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: clamp(4rem, 9vw, 9rem);
            font-weight: 900;
            line-height: .76;
            letter-spacing: -5px;
        }

        .rp-manifesto h2 span {
            color: #111;
        }

        .rp-manifesto p {
            position: relative;
            z-index: 2;
            max-width: 500px;
            font-size: 1rem;
            line-height: 1.8;
        }

        .rp-manifesto-symbol {
            position: absolute;
            top: -80px;
            right: -20px;
            color: #111;
            font-size: 30rem;
            opacity: .12;
            transform: rotate(-20deg);
        }

        .rp-submit {
            display: grid;
            grid-template-columns: 1fr .8fr;
            align-items: center;
            gap: 50px;
            padding: 110px 7%;
            color: #111;
            background: var(--rp-paper);
        }

        .rp-submit h2 {
            margin: 25px 0;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: clamp(3.5rem, 7vw, 7rem);
            font-weight: 900;
            line-height: .8;
        }

        .rp-submit h2 span {
            color: var(--rp-red);
        }

        .rp-submit-copy p {
            max-width: 450px;
            margin-bottom: 30px;
            color: #666;
            line-height: 1.8;
        }

        .rp-button-dark {
            color: white;
            background: #111;
            box-shadow: 5px 5px 0 var(--rp-red);
        }

        .rp-button-dark:hover {
            color: white;
            box-shadow: 9px 9px 0 var(--rp-red);
        }

        .rp-submit-art {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 360px;
            overflow: hidden;
            color: white;
            background: #111;
            transform: rotate(2deg);
            box-shadow: 9px 9px 0 var(--rp-red);
        }

        .rp-submit-big {
            position: relative;
            z-index: 2;
            font-family: 'Permanent Marker', cursive;
            font-size: clamp(3rem, 6vw, 5.5rem);
            line-height: .85;
            text-align: center;
            transform: rotate(-7deg);
        }

        .rp-submit-small {
            position: absolute;
            bottom: 20px;
            left: 20px;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: .7rem;
            font-weight: 900;
            letter-spacing: 1px;
        }

        .rp-submit-star {
            position: absolute;
            top: -35px;
            right: -25px;
            color: var(--rp-red);
            font-size: 10rem;
            animation: rp-spin 35s linear infinite;
        }

        .rp-footer {
            display: flex;
            justify-content: space-between;
            gap: 20px;
            padding: 20px 6%;
            color: #aaa;
            background: #080808;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: .75rem;
            font-weight: 900;
            letter-spacing: 1px;
        }

        @keyframes rp-spin {
            to {
                transform: rotate(340deg);
            }
        }

        @media (max-width: 991.98px) {

            .rp-hero-content,
            .rp-intro-grid,
            .rp-submit {
                grid-template-columns: 1fr;
            }

            .rp-radar {
                max-width: 380px;
            }

            .rp-category-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 575.98px) {

            .rp-topbar,
            .rp-hero-top,
            .rp-hero-bottom,
            .rp-footer {
                flex-direction: column;
            }

            .rp-hero-content {
                margin: 55px auto;
            }

            .rp-hero h1 {
                font-size: 5rem;
                letter-spacing: -4px;
            }

            .rp-intro,
            .rp-categories,
            .rp-directory {
                padding: 75px 6%;
            }

            .rp-intro-grid {
                gap: 30px;
            }

            .rp-category-heading,
            .rp-directory-heading {
                align-items: flex-start;
            }

            .rp-category-grid {
                grid-template-columns: 1fr 1fr;
            }

            .rp-category {
                min-height: 230px;
                padding: 16px;
            }

            .rp-category strong {
                font-size: 1.5rem;
            }

            .rp-entry {
                grid-template-columns: 35px 45px 1fr 25px;
                gap: 10px;
            }

            .rp-entry-icon {
                width: 40px;
                height: 40px;
            }

            .rp-entry-status {
                display: none;
            }

            .rp-entry-main h3 {
                font-size: 1.35rem;
            }

            .rp-entry-main p {
                font-size: .75rem;
            }

            .rp-manifesto {
                padding: 90px 6%;
            }

            .rp-submit {
                padding: 75px 6%;
            }

            .rp-submit-art {
                min-height: 280px;
            }
        }

        @media (prefers-reduced-motion: reduce) {

            .rp-page *,
            .rp-page *::before,
            .rp-page *::after {
                animation: none !important;
                transition: none !important;
                scroll-behavior: auto !important;
            }
        }
    </style>

</x-app-layout>
