<x-app-layout>

    <x-slot name="header">
        <div class="cm-topbar">
            <div class="cm-topbar-brand">
                <span class="cm-status-dot"></span>
                INDOCILE / RÉSEAU INDÉPENDANT
            </div>
            <span>LE QUARTIER EST OUVERT.</span>
        </div>
    </x-slot>

    <main class="cm-page">

        {{-- HERO --}}
        <section class="cm-hero">
            <div class="cm-hero-inner">
                <div>
                    <span class="cm-kicker">UN ENDROIT POUR LES GENS QUI FONT LES CHOSES AUTREMENT.</span>
                    <h1>
                        PAS DE<br>
                        <span>FOLLOWERS.</span><br>
                        DES <em>ALLIÉS.</em>
                    </h1>
                    <p>
                        Des idées, des échanges, des découvertes et des gens.
                        Le Web redevient un endroit où l'on se rencontre.
                    </p>
                    <div class="cm-hero-actions">
                        <a href="#quartier" class="cm-button cm-button-red">
                            ENTRER DANS LE QUARTIER <i class="bi bi-arrow-down-right"></i>
                        </a>
                        @auth
                            <a href="{{ route('dashboard') }}" class="cm-hero-link">MON ESPACE ↗</a>
                        @else
                            <a href="{{ route('register') }}" class="cm-hero-link">CRÉER UN COMPTE ↗</a>
                        @endauth
                    </div>
                </div>

                <div class="cm-hero-poster">
                    <span class="cm-poster-top">NO ALGORITHM / JUST PEOPLE</span>
                    <div class="cm-poster-graphic">
                        <span>WE</span>
                        <span>ARE</span>
                        <strong>NOT</strong>
                        <span>ALONE.</span>
                    </div>
                    <span class="cm-poster-bottom">BUILT BY PEOPLE. NOT PLATFORMS.</span>
                    <span class="cm-poster-stamp">COMMUNITY<br>FIRST</span>
                </div>
            </div>
        </section>

        {{-- STATUS BAR --}}
        <div class="cm-statusbar">
            <span><i class="bi bi-broadcast"></i> RÉSEAU INDÉPENDANT</span>
            <span><i class="bi bi-chat-square-text"></i> CONVERSATIONS OUVERTES</span>
            <span><i class="bi bi-heart"></i> RESPECT MUTUEL</span>
            <span><i class="bi bi-lightning-charge"></i> AUCUNE COURSE AUX CLICS</span>
        </div>

        {{-- COMMUNITY LAYOUT --}}
        <section class="cm-workspace" id="quartier">

            {{-- LEFT SIDEBAR --}}
            <aside class="cm-sidebar cm-sidebar-left">

                <div class="cm-sidebar-brand">
                    <span class="cm-sidebar-icon">✳</span>
                    <div>
                        <strong>LE QUARTIER</strong>
                        <small>INDOCILE NETWORK</small>
                    </div>
                </div>

                <div class="cm-nav-group">
                    <span class="cm-nav-label">NAVIGATION</span>

                    <a href="#fil" class="cm-nav-item active">
                        <i class="bi bi-grid"></i>
                        <span>Vue générale</span>
                        <b>01</b>
                    </a>

                    <a href="#discussions" class="cm-nav-item">
                        <i class="bi bi-chat-left-text"></i>
                        <span>Discussions</span>
                        <b>02</b>
                    </a>

                    <a href="{{ route('fanzines') }}" class="cm-nav-item">
                        <i class="bi bi-journal-richtext"></i>
                        <span>Publications</span>
                        <b>03</b>
                    </a>

                    <a href="{{ route('artistes') }}" class="cm-nav-item">
                        <i class="bi bi-palette"></i>
                        <span>Créateurs</span>
                        <b>04</b>
                    </a>

                    <a href="{{ route('repertoire') }}" class="cm-nav-item">
                        <i class="bi bi-compass"></i>
                        <span>Découvertes</span>
                        <b>05</b>
                    </a>
                </div>

                <div class="cm-nav-group">
                    <span class="cm-nav-label">ESPACES</span>

                    @forelse ($rooms as $room)
                        <a href="{{ route('communaute.rooms.show', $room->slug) }}" class="cm-room-link">

                            <span class="cm-room-color" style="background: {{ $room->color }};"></span>

                            {{ $room->name }}

                            <small class="ms-auto text-muted">
                                {{ $room->published_posts_count }}
                            </small>
                        </a>
                    @empty
                        <p class="small text-muted px-2">
                            Aucun salon pour le moment.
                        </p>
                    @endforelse
                </div>

                <div class="cm-sidebar-note">
                    <span>RÈGLE Nº 001</span>
                    <p>Sois libre. Reste humain. Respecte les autres.</p>
                </div>

                @auth
                    <a href="{{ route('dashboard') }}" class="cm-sidebar-cta">
                        MON ESPACE <i class="bi bi-arrow-up-right"></i>
                    </a>
                @else
                    <a href="{{ route('register') }}" class="cm-sidebar-cta">
                        NOUS REJOINDRE <i class="bi bi-arrow-up-right"></i>
                    </a>
                @endauth

            </aside>

            {{-- MAIN FEED --}}
            <div class="cm-main" id="fil">

                <div class="cm-feed-heading">
                    <div>
                        <span class="cm-kicker-dark">
                            {{ $currentRoom ? 'SALON / ' . mb_strtoupper($currentRoom->name) : "LE TABLEAU D'AFFICHAGE" }}
                        </span>

                        <h2>
                            {{ $currentRoom ? $currentRoom->name : 'CE QUI SE PASSE' }}<span>.</span>
                        </h2>
                    </div>

                    <span class="cm-feed-date">
                        {{ $currentRoom ? 'ESPACE / PUBLIC' : 'RÉSEAU / PUBLIC' }}
                    </span>
                </div>

                <div class="cm-welcome-card">
                    <div class="cm-welcome-top">
                        <span>
                            {{ $currentRoom ? 'SALON COMMUNAUTAIRE' : 'MESSAGE DU QUARTIER' }}
                        </span>

                        <span>
                            {{ $currentRoom ? 'ESPACE / ' . strtoupper($currentRoom->slug) : 'INDOCILE / 001' }}
                        </span>
                    </div>

                    <h3>
                        @if ($currentRoom)
                            Bienvenue dans {{ $currentRoom->name }}.
                        @else
                            Bienvenue chez les indociles.
                        @endif
                    </h3>

                    <p>
                        @if ($currentRoom && $currentRoom->description)
                            {{ $currentRoom->description }}
                        @else
                            Ici, on partage ce qu'on aime, ce qu'on découvre,
                            ce qu'on construit et ce qui nous fait réfléchir.
                            Pas besoin de jouer un rôle. Viens comme tu es.
                        @endif
                    </p>

                    <div class="cm-welcome-bottom">
                        <span>
                            <i class="bi bi-broadcast"></i>
                            ESPACE OUVERT
                        </span>

                        @if ($currentRoom)
                            <a href="{{ route('communaute') }}">RETOUR AU QUARTIER ↗</a>
                        @else
                            <a href="#salons">DÉCOUVRIR LES ESPACES ↗</a>
                        @endif
                    </div>
                </div>

                {{-- FEATURED DISCUSSION --}}
                <div class="cm-section-heading" id="discussions">
                    <h3>
                        DISCUSSIONS <span>OUVERTES</span>
                    </h3>

                    <span>
                        {{ $posts->total() }} PUBLICATION(S)
                    </span>
                </div>

                @forelse ($posts as $post)
                    <article class="cm-post">

                        <div class="cm-post-avatar cm-avatar-red">
                            {{ mb_strtoupper(mb_substr($post->user?->name ?? 'I', 0, 2)) }}
                        </div>

                        <div class="cm-post-content">

                            <div class="cm-post-meta">
                                <strong>
                                    {{ $post->user?->name ?? 'Membre indocile' }}
                                </strong>

                                <span>
                                    @if ($post->is_pinned)
                                        <i class="bi bi-pin-angle-fill"></i> ÉPINGLÉE
                                    @else
                                        {{ $post->created_at->diffForHumans() }}
                                    @endif
                                </span>
                            </div>

                            @if ($post->room)
                                <div class="small text-muted mt-2">
                                    <i class="bi bi-hash"></i>
                                    {{ $post->room->name }}
                                </div>
                            @endif

                            <h4>
                                <a href="{{ route('communaute.posts.show', $post) }}"
                                    class="text-decoration-none text-dark">
                                    {{ $post->title ?: 'Nouvelle discussion' }}
                                </a>
                            </h4>

                            <p>
                                {{ \Illuminate\Support\Str::limit(strip_tags($post->body), 240) }}
                            </p>

                            @if ($post->image_path)
                                <div class="my-3">
                                    <img src="{{ asset('storage/' . $post->image_path) }}"
                                        alt="Image publiée par {{ $post->user?->name ?? 'un membre' }}"
                                        class="img-fluid" style="max-height: 350px; width: 100%; object-fit: cover;"
                                        loading="lazy">
                                </div>
                            @endif

                            @if ($post->link_url)
                                <a href="{{ $post->link_url }}" target="_blank" rel="noopener noreferrer"
                                    class="small text-danger">
                                    <i class="bi bi-link-45deg"></i>
                                    CONSULTER LE LIEN PARTAGÉ ↗
                                </a>
                            @endif

                            <div class="cm-post-actions">

                                <span>
                                    <i class="bi bi-chat"></i>
                                    {{ $post->published_comments_count }} commentaire(s)
                                </span>

                                <span>
                                    <i class="bi bi-heart"></i>
                                    {{ $post->reactions_count }} réaction(s)
                                </span>

                                <a href="{{ route('communaute.posts.show', $post) }}">
                                    OUVRIR LA DISCUSSION ↗
                                </a>

                            </div>

                        </div>

                    </article>

                @empty

                    <div class="cm-welcome-card">
                        <h3>Le tableau est encore vide.</h3>

                        <p>
                            Personne n'a encore lancé la discussion ici.
                            C'est peut-être le bon moment pour commencer.
                        </p>
                    </div>
                @endforelse

                <x-ind-pagination :paginator="$posts" label="Publications" />

                <div class="cm-feed-end">
                    <span>FIN DU TABLEAU D'AFFICHAGE</span>
                    <span>À TOI DE FAIRE DU BRUIT.</span>
                </div>

            </div>

            {{-- RIGHT SIDEBAR --}}
            <aside class="cm-sidebar cm-sidebar-right">

                <div class="cm-right-widget">
                    <div class="cm-widget-heading">
                        <span>LE QUARTIER</span>
                        <i class="bi bi-broadcast"></i>
                    </div>

                    <div class="cm-community-stat">
                        <strong>{{ number_format($stats['members'], 0, ',', ' ') }}</strong>
                        <span>MEMBRES INSCRITS</span>
                    </div>

                    <div class="cm-community-stat">
                        <strong>{{ number_format($stats['posts'], 0, ',', ' ') }}</strong>
                        <span>PUBLICATIONS PARTAGÉES</span>
                    </div>

                    <div class="cm-community-stat">
                        <strong>{{ number_format($stats['comments'], 0, ',', ' ') }}</strong>
                        <span>COMMENTAIRES PUBLIÉS</span>
                    </div>

                    <p class="cm-widget-footnote">
                        Pas de course aux chiffres. La qualité des échanges avant tout.
                    </p>
                </div>

                <div class="cm-right-widget" id="salons">
                    <div class="cm-widget-heading">
                        <span>LES ESPACES</span>
                        <i class="bi bi-hash"></i>
                    </div>

                    @forelse ($rooms as $room)
                        <a href="{{ route('communaute.rooms.show', $room->slug) }}" class="cm-topic-link">

                            <span class="cm-topic-dot" style="background: {{ $room->color }};"></span>

                            <span>
                                <strong>#{{ $room->slug }}</strong>

                                <small>
                                    {{ $room->published_posts_count }} publication(s)
                                </small>
                            </span>
                        </a>
                    @empty
                        <p class="small text-muted">
                            Aucun espace disponible.
                        </p>
                    @endforelse

                </div>

                <div class="cm-right-widget cm-quote-widget">
                    <span class="cm-quote-mark">“</span>
                    <p>La meilleure communauté est celle où chacun a quelque chose à apporter.</p>
                    <span class="cm-quote-author">— ESPRIT INDOCILE</span>
                </div>

                <div class="cm-right-widget cm-join-widget">
                    <span class="cm-widget-heading">TU FAIS PARTIE DU DÉCOR ?</span>
                    <h3>ALORS<br>ENTRE.</h3>
                    <p>La porte est ouverte. La place aussi.</p>

                    @auth
                        <a href="{{ route('dashboard') }}" class="cm-button cm-button-red">
                            MON ESPACE ↗
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="cm-button cm-button-red">
                            CRÉER UN COMPTE ↗
                        </a>
                    @endauth
                </div>

            </aside>

        </section>

        {{-- BOTTOM CALL TO ACTION --}}
        <section class="cm-bottom-cta">
            <span>INDOCILE / RÉSEAU HUMAIN</span>
            <h2>ON EST<br><span>PLUS FORTS</span><br>ENSEMBLE.</h2>
            <p>Un espace indépendant. Des gens réels. Des idées qui circulent.</p>

            @auth
                <a href="{{ route('dashboard') }}" class="cm-button cm-button-red">
                    RETOUR À MON ESPACE <i class="bi bi-arrow-up-right"></i>
                </a>
            @else
                <a href="{{ route('register') }}" class="cm-button cm-button-red">
                    REJOINDRE INDOCILE <i class="bi bi-arrow-up-right"></i>
                </a>
            @endauth
        </section>

        <footer class="cm-footer">
            <span>INDOCILE — LE WEB HORS DES RANGS.</span>
            <span>MOINS DE PLATEFORME. PLUS DE COMMUNAUTÉ.</span>
        </footer>

    </main>

    <style>
        .cm-page {
            --cm-black: #111;
            --cm-red: #d92727;
            --cm-paper: #e8e3d5;
            --cm-white: #f5f2e9;
            --cm-muted: #88847c;
            color: var(--cm-black);
            background: #e5e1d6;
            font-family: 'DM Sans', sans-serif;
            overflow: hidden;
        }

        .cm-topbar {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 12px 5%;
            color: white;
            background: #080808;
            border-bottom: 2px solid var(--cm-red);
            font-family: 'Barlow Condensed', sans-serif;
            font-size: .75rem;
            font-weight: 900;
            letter-spacing: 2px;
        }

        .cm-topbar-brand {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .cm-status-dot {
            width: 8px;
            height: 8px;
            background: #61d98c;
            border-radius: 50%;
            box-shadow: 0 0 0 4px #61d98c25;
        }

        .cm-hero {
            padding: 70px 7%;
            color: white;
            background:
                radial-gradient(circle at 75% 30%, #333 0, transparent 40%),
                #111;
        }

        .cm-hero-inner {
            display: grid;
            grid-template-columns: 1fr .8fr;
            align-items: center;
            gap: 60px;
            max-width: 1400px;
            margin: auto;
        }

        .cm-kicker,
        .cm-kicker-dark {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: .8rem;
            font-weight: 900;
            letter-spacing: 2px;
        }

        .cm-kicker {
            color: var(--cm-red);
        }

        .cm-hero h1 {
            margin: 25px 0;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: clamp(4.5rem, 9vw, 9rem);
            font-weight: 900;
            line-height: .75;
            letter-spacing: -5px;
        }

        .cm-hero h1 span {
            color: transparent;
            -webkit-text-stroke: 2px white;
        }

        .cm-hero h1 em {
            color: var(--cm-red);
            font-style: normal;
        }

        .cm-hero p {
            max-width: 480px;
            color: #bbb;
            line-height: 1.8;
        }

        .cm-hero-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 25px;
            margin-top: 30px;
        }

        .cm-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 18px;
            padding: 14px 18px;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: .85rem;
            font-weight: 900;
            letter-spacing: 1px;
            text-decoration: none;
            transition: .25s ease;
        }

        .cm-button-red {
            color: white;
            background: var(--cm-red);
            box-shadow: 5px 5px 0 white;
        }

        .cm-button-red:hover {
            color: white;
            transform: translate(-3px, -3px);
            box-shadow: 8px 8px 0 white;
        }

        .cm-hero-link {
            color: white;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: .85rem;
            font-weight: 900;
            text-decoration: none;
            border-bottom: 2px solid var(--cm-red);
            padding-bottom: 5px;
        }

        .cm-hero-poster {
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: 460px;
            padding: 25px;
            overflow: hidden;
            color: #111;
            background:
                repeating-linear-gradient(0deg, transparent 0 3px, #1111110b 3px 4px),
                var(--cm-paper);
            border: 2px solid #111;
            box-shadow: 10px 10px 0 var(--cm-red);
            transform: rotate(2deg);
        }

        .cm-poster-top,
        .cm-poster-bottom {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: .7rem;
            font-weight: 900;
            letter-spacing: 1.5px;
        }

        .cm-poster-graphic {
            display: flex;
            flex-direction: column;
            font-family: 'Permanent Marker', cursive;
            font-size: clamp(3.5rem, 6vw, 6rem);
            line-height: .76;
            transform: rotate(-7deg);
        }

        .cm-poster-graphic strong {
            color: var(--cm-red);
            font-size: 1.15em;
            text-shadow: 4px 4px 0 #111;
        }

        .cm-poster-stamp {
            position: absolute;
            right: 20px;
            bottom: 80px;
            padding: 12px;
            color: var(--cm-red);
            border: 4px solid var(--cm-red);
            border-radius: 50%;
            font-family: 'Permanent Marker', cursive;
            font-size: .85rem;
            line-height: .95;
            text-align: center;
            transform: rotate(12deg);
        }

        .cm-statusbar {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-around;
            gap: 15px;
            padding: 15px 5%;
            color: white;
            background: var(--cm-red);
            font-family: 'Barlow Condensed', sans-serif;
            font-size: .75rem;
            font-weight: 900;
            letter-spacing: 1px;
        }

        .cm-workspace {
            display: grid;
            grid-template-columns: 225px minmax(0, 1fr) 265px;
            align-items: start;
            gap: 22px;
            max-width: 1550px;
            margin: auto;
            padding: 55px 3%;
        }

        .cm-sidebar {
            min-width: 0;
            background: var(--cm-paper);
            border: 1px solid #c9c3b5;
        }

        .cm-sidebar-left {
            position: sticky;
            top: 20px;
            padding: 20px 15px;
        }

        .cm-sidebar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding-bottom: 20px;
            border-bottom: 2px solid #111;
        }

        .cm-sidebar-icon {
            display: grid;
            place-items: center;
            width: 42px;
            height: 42px;
            color: white;
            background: var(--cm-red);
            font-size: 1.6rem;
        }

        .cm-sidebar-brand strong,
        .cm-sidebar-brand small {
            display: block;
        }

        .cm-sidebar-brand strong {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 1.25rem;
            font-weight: 900;
        }

        .cm-sidebar-brand small {
            color: #777;
            font-family: monospace;
            font-size: .6rem;
        }

        .cm-nav-group {
            margin-top: 25px;
        }

        .cm-nav-label {
            display: block;
            margin-bottom: 10px;
            color: #888;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: .7rem;
            font-weight: 900;
            letter-spacing: 2px;
        }

        .cm-nav-item {
            display: grid;
            grid-template-columns: 22px 1fr auto;
            align-items: center;
            gap: 8px;
            padding: 10px 8px;
            color: #333;
            font-size: .8rem;
            text-decoration: none;
            transition: .2s ease;
        }

        .cm-nav-item:hover,
        .cm-nav-item.active {
            color: white;
            background: #111;
        }

        .cm-nav-item b {
            color: #999;
            font-family: monospace;
            font-size: .65rem;
        }

        .cm-room-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px;
            color: #444;
            font-size: .78rem;
            text-decoration: none;
        }

        .cm-room-link:hover {
            color: var(--cm-red);
        }

        .cm-room-color,
        .cm-topic-dot {
            flex: 0 0 auto;
            width: 9px;
            height: 9px;
            border-radius: 50%;
        }

        .cm-room-color.red,
        .cm-topic-dot.red {
            background: #d92727;
        }

        .cm-room-color.yellow,
        .cm-topic-dot.yellow {
            background: #e0ad28;
        }

        .cm-room-color.blue,
        .cm-topic-dot.blue {
            background: #4382bb;
        }

        .cm-room-color.green,
        .cm-topic-dot.green {
            background: #4c9a63;
        }

        .cm-sidebar-note {
            margin-top: 25px;
            padding: 14px;
            color: white;
            background: #222;
        }

        .cm-sidebar-note span {
            color: var(--cm-red);
            font-family: 'Barlow Condensed', sans-serif;
            font-size: .7rem;
            font-weight: 900;
            letter-spacing: 1px;
        }

        .cm-sidebar-note p {
            margin: 8px 0 0;
            font-size: .75rem;
            line-height: 1.6;
        }

        .cm-sidebar-cta {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
            padding: 12px;
            color: white;
            background: var(--cm-red);
            font-family: 'Barlow Condensed', sans-serif;
            font-size: .8rem;
            font-weight: 900;
            text-decoration: none;
        }

        .cm-main {
            min-width: 0;
        }

        .cm-feed-heading {
            display: flex;
            justify-content: space-between;
            align-items: end;
            gap: 15px;
            margin-bottom: 25px;
        }

        .cm-kicker-dark {
            color: var(--cm-red);
        }

        .cm-feed-heading h2 {
            margin: 8px 0 0;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: clamp(2.2rem, 4vw, 3.8rem);
            font-weight: 900;
            line-height: .9;
        }

        .cm-feed-heading h2 span {
            color: var(--cm-red);
        }

        .cm-feed-date {
            color: #888;
            font-family: monospace;
            font-size: .65rem;
        }

        .cm-welcome-card {
            padding: 25px;
            color: white;
            background: #111;
            border-left: 5px solid var(--cm-red);
        }

        .cm-welcome-top,
        .cm-welcome-bottom {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: .7rem;
            font-weight: 900;
            letter-spacing: 1px;
        }

        .cm-welcome-top {
            color: #aaa;
        }

        .cm-welcome-card h3 {
            margin: 25px 0 10px;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 2.2rem;
            font-weight: 900;
        }

        .cm-welcome-card p {
            color: #bbb;
            font-size: .85rem;
            line-height: 1.8;
        }

        .cm-welcome-bottom {
            flex-wrap: wrap;
            margin-top: 25px;
            padding-top: 15px;
            border-top: 1px solid #444;
        }

        .cm-welcome-bottom a {
            color: white;
            text-decoration: none;
        }

        .cm-section-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 35px 0 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #111;
        }

        .cm-section-heading h3 {
            margin: 0;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 1.3rem;
            font-weight: 900;
        }

        .cm-section-heading h3 span {
            color: var(--cm-red);
        }

        .cm-section-heading>span {
            color: #888;
            font-family: monospace;
            font-size: .65rem;
        }

        .cm-post {
            display: grid;
            grid-template-columns: 45px minmax(0, 1fr);
            gap: 15px;
            margin-bottom: 14px;
            padding: 20px;
            background: #f5f2e9;
            border: 1px solid #d4cfc2;
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .cm-post:hover {
            transform: translateY(-3px);
            box-shadow: 5px 5px 0 #111;
        }

        .cm-post-avatar {
            display: grid;
            place-items: center;
            width: 42px;
            height: 42px;
            color: white;
            font-family: 'Permanent Marker', cursive;
            font-size: 1rem;
        }

        .cm-avatar-red {
            background: var(--cm-red);
        }

        .cm-avatar-yellow {
            color: #111;
            background: #e0ad28;
        }

        .cm-avatar-blue {
            background: #4382bb;
            font-size: .7rem;
        }

        .cm-post-meta {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            color: #777;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: .7rem;
            letter-spacing: 1px;
        }

        .cm-post-meta span {
            color: var(--cm-red);
            font-weight: 900;
        }

        .cm-post-content h4 {
            margin: 12px 0 8px;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 1.7rem;
            font-weight: 900;
            line-height: 1;
        }

        .cm-post-content p {
            color: #666;
            font-size: .83rem;
            line-height: 1.8;
        }

        .cm-post-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 7px;
        }

        .cm-post-tags span {
            padding: 5px 8px;
            color: #555;
            background: #e5e1d6;
            font-family: monospace;
            font-size: .65rem;
        }

        .cm-post-actions {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 18px;
            padding-top: 12px;
            border-top: 1px solid #ddd7c9;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: .75rem;
            font-weight: 900;
        }

        .cm-post-actions span {
            color: #777;
        }

        .cm-post-actions a {
            color: #111;
            text-decoration: none;
        }

        .cm-post-actions a:hover {
            color: var(--cm-red);
        }

        .cm-feed-end {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            padding: 20px 5px;
            color: #777;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: .7rem;
            font-weight: 900;
            letter-spacing: 1px;
        }

        .cm-sidebar-right {
            display: flex;
            flex-direction: column;
            gap: 15px;
            padding: 12px;
            background: transparent;
            border: 0;
        }

        .cm-right-widget {
            padding: 18px;
            background: var(--cm-paper);
            border: 1px solid #c9c3b5;
        }

        .cm-widget-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: .8rem;
            font-weight: 900;
            letter-spacing: 1px;
        }

        .cm-widget-heading i {
            color: var(--cm-red);
        }

        .cm-community-stat {
            display: flex;
            flex-direction: column;
            margin-top: 20px;
            padding-top: 15px;
            border-top: 1px solid #c9c3b5;
        }

        .cm-community-stat strong {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 2.8rem;
            font-weight: 900;
            line-height: 1;
        }

        .cm-community-stat span {
            margin-top: 5px;
            color: #777;
            font-size: .65rem;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .cm-widget-footnote {
            margin: 20px 0 0;
            color: #777;
            font-size: .7rem;
            line-height: 1.7;
        }

        .cm-topic-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 13px 0;
            color: #111;
            border-bottom: 1px solid #ccc5b7;
            text-decoration: none;
        }

        .cm-topic-link:last-child {
            border: 0;
        }

        .cm-topic-link strong,
        .cm-topic-link small {
            display: block;
        }

        .cm-topic-link strong {
            font-size: .8rem;
        }

        .cm-topic-link small {
            margin-top: 3px;
            color: #888;
            font-size: .65rem;
        }

        .cm-topic-link:hover strong {
            color: var(--cm-red);
        }

        .cm-quote-widget {
            position: relative;
            color: white;
            background: #222;
            border: 0;
        }

        .cm-quote-mark {
            color: var(--cm-red);
            font-family: Georgia, serif;
            font-size: 4rem;
            line-height: .8;
        }

        .cm-quote-widget p {
            margin: 10px 0 20px;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 1.45rem;
            font-weight: 700;
            line-height: 1.1;
        }

        .cm-quote-author {
            color: #aaa;
            font-family: monospace;
            font-size: .6rem;
        }

        .cm-join-widget {
            color: white;
            background: var(--cm-red);
            border: 0;
        }

        .cm-join-widget h3 {
            margin: 25px 0 10px;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 3rem;
            font-weight: 900;
            line-height: .8;
        }

        .cm-join-widget p {
            font-size: .8rem;
            line-height: 1.6;
        }

        .cm-join-widget .cm-button {
            margin-top: 12px;
            color: white;
            background: #111;
            box-shadow: 4px 4px 0 white;
        }

        .cm-bottom-cta {
            padding: 100px 7%;
            color: white;
            background: #111;
            text-align: center;
        }

        .cm-bottom-cta>span {
            color: var(--cm-red);
            font-family: 'Barlow Condensed', sans-serif;
            font-size: .8rem;
            font-weight: 900;
            letter-spacing: 3px;
        }

        .cm-bottom-cta h2 {
            margin: 30px 0;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: clamp(4rem, 9vw, 8rem);
            font-weight: 900;
            line-height: .78;
        }

        .cm-bottom-cta h2 span {
            color: var(--cm-red);
        }

        .cm-bottom-cta p {
            margin-bottom: 30px;
            color: #aaa;
        }

        .cm-footer {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 20px 6%;
            color: #aaa;
            background: #050505;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: .75rem;
            font-weight: 900;
            letter-spacing: 1px;
        }

        @media (max-width: 1199.98px) {
            .cm-workspace {
                grid-template-columns: 200px minmax(0, 1fr);
            }

            .cm-sidebar-right {
                grid-column: 1 / -1;
                display: grid;
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 767.98px) {
            .cm-hero-inner {
                grid-template-columns: 1fr;
            }

            .cm-hero-poster {
                max-width: 430px;
                width: 100%;
                margin: 20px auto;
            }

            .cm-workspace {
                grid-template-columns: 1fr;
                padding: 30px 5%;
            }

            .cm-sidebar-left {
                position: static;
            }

            .cm-sidebar-right {
                grid-template-columns: 1fr 1fr;
            }

            .cm-sidebar-left .cm-nav-group {
                display: inline-block;
                vertical-align: top;
                width: 48%;
            }
        }

        @media (max-width: 575.98px) {
            .cm-topbar {
                flex-direction: column;
            }

            .cm-hero {
                padding: 55px 6%;
            }

            .cm-hero h1 {
                font-size: 4.5rem;
                letter-spacing: -3px;
            }

            .cm-hero-poster {
                min-height: 390px;
            }

            .cm-statusbar {
                justify-content: flex-start;
            }

            .cm-sidebar-left .cm-nav-group {
                width: 100%;
            }

            .cm-sidebar-right {
                grid-template-columns: 1fr;
            }

            .cm-post {
                grid-template-columns: 35px minmax(0, 1fr);
                padding: 14px;
                gap: 10px;
            }

            .cm-post-avatar {
                width: 34px;
                height: 34px;
            }

            .cm-post-content h4 {
                font-size: 1.45rem;
            }

            .cm-feed-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .cm-feed-end,
            .cm-footer {
                flex-direction: column;
            }

            .cm-bottom-cta {
                padding: 80px 6%;
            }
        }

        @media (prefers-reduced-motion: reduce) {

            .cm-page *,
            .cm-page *::before,
            .cm-page *::after {
                animation: none !important;
                transition: none !important;
                scroll-behavior: auto !important;
            }
        }
    </style>

</x-app-layout>
