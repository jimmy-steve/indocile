<x-app-layout>

    <x-slot name="header">
        <div class="ind-artist-detail-header">
            <span>INDOCILE — PORTRAIT D'ARTISTE</span>
            <a href="{{ route('artistes.index') }}">RETOUR AU RÉPERTOIRE ↗</a>
        </div>
    </x-slot>

    <main class="ind-artist-detail">

        <section class="ind-artist-cover">

            @if ($artist->cover_image)
                <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($artist->cover_image) }}"
                    alt="{{ $artist->cover_image_alt ?: $artist->name }}">
            @endif

            <div class="ind-artist-cover-overlay">
                <span>INDOCILE / ARTISTES INDÉPENDANTS</span>
                <span>PROFIL — {{ str_pad($artist->id, 4, '0', STR_PAD_LEFT) }}</span>
            </div>

        </section>

        <section class="ind-artist-profile">

            <div class="ind-artist-profile-image">

                @if ($artist->profile_image)
                    <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($artist->profile_image) }}"
                        alt="{{ $artist->profile_image_alt ?: $artist->name }}">
                @else
                    <span>{{ mb_strtoupper(mb_substr($artist->name, 0, 1)) }}</span>
                @endif

            </div>

            <div class="ind-artist-profile-main">

                <span class="ind-artist-kicker">
                    {{ \App\Models\Artist::types()[$artist->type] ?? 'ARTISTE INDÉPENDANT' }}
                </span>

                <h1>{{ $artist->name }}</h1>

                @if ($artist->subtitle)
                    <p class="ind-artist-subtitle">{{ $artist->subtitle }}</p>
                @endif

                <div class="ind-artist-location">
                    @if ($artist->city)
                        <span><i class="bi bi-geo-alt"></i> {{ $artist->city }}</span>
                    @endif

                    @if ($artist->region)
                        <span>{{ $artist->region }}</span>
                    @endif

                    @if ($artist->country)
                        <span>{{ $artist->country }}</span>
                    @endif
                </div>

                @if ($artist->is_featured)
                    <span class="ind-artist-featured">✳ ARTISTE À LA UNE</span>
                @endif

            </div>

        </section>

        <section class="ind-artist-biography">

            <div class="ind-artist-section-label">
                01 / SON UNIVERS
            </div>

            <div class="ind-artist-biography-content">

                <h2>
                    UNE HISTOIRE.<br>
                    <span>UNE IDENTITÉ.</span>
                </h2>

                @if ($artist->biography)
                    <div class="ind-artist-biography-text">
                        {!! nl2br(e($artist->biography)) !!}
                    </div>
                @else
                    <p>La présentation de cet artiste sera bientôt disponible.</p>
                @endif

            </div>

        </section>

        @if ($artist->genresRelation->isNotEmpty() || !empty($artist->genres))

            <section class="ind-artist-genres">
                <span>02 / DISCIPLINES ET INFLUENCES</span>

                <div>
                    @foreach ($artist->genresRelation as $genre)
                        <span>{{ $genre->name }}</span>
                    @endforeach

                    @if (!$artist->genresRelation->isNotEmpty())
                        @foreach ($artist->genres as $genre)
                            <span>{{ is_array($genre) ? $genre['name'] ?? '' : $genre }}</span>
                        @endforeach
                    @endif
                </div>
            </section>

        @endif

        @if ($artist->publishedAlbums->isNotEmpty())

            <section class="ind-artist-albums">

                <span>03 / DISCOGRAPHIE</span>
                <h2>SES <em>PROJETS.</em></h2>

                <div class="ind-artist-album-grid">

                    @foreach ($artist->publishedAlbums as $album)
                        <article>
                            <h3>{{ $album->title }}</h3>

                            @if ($album->released_at ?? false)
                                <span>{{ $album->released_at->format('Y') }}</span>
                            @endif
                        </article>
                    @endforeach

                </div>

            </section>

        @endif

        <section class="ind-artist-links">

            <span>04 / RETROUVER L'ARTISTE</span>

            <div class="ind-artist-socials">

                @if ($artist->website)
                    <a href="{{ $artist->website }}" target="_blank" rel="noopener noreferrer">
                        SITE WEB <i class="bi bi-arrow-up-right"></i>
                    </a>
                @endif

                @foreach ($artist->social_links ?? [] as $platform => $url)
                    @if (is_string($url) && $url !== '')
                        <a href="{{ $url }}" target="_blank" rel="noopener noreferrer">
                            {{ mb_strtoupper(str_replace('_', ' ', $platform)) }}
                            <i class="bi bi-arrow-up-right"></i>
                        </a>
                    @endif
                @endforeach

            </div>

        </section>

        @if ($relatedArtists->isNotEmpty())

            <section class="ind-artist-related">

                <span>05 / À DÉCOUVRIR AUSSI</span>
                <h2>D'AUTRES <em>UNIVERS.</em></h2>

                <div class="ind-artist-related-grid">

                    @foreach ($relatedArtists as $related)
                        <a href="{{ route('artistes.show', $related->slug) }}">

                            @if ($related->profile_image)
                                <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($related->profile_image) }}"
                                    alt="{{ $related->profile_image_alt ?: $related->name }}">
                            @endif

                            <strong>{{ $related->name }}</strong>
                            <span>DÉCOUVRIR ↗</span>

                        </a>
                    @endforeach

                </div>

            </section>

        @endif

        <section class="ind-artist-back">
            <h2>LA CRÉATION<br><span>N'A PAS DE FRONTIÈRES.</span></h2>

            <a href="{{ route('artistes.index') }}">
                EXPLORER LES ARTISTES
                <i class="bi bi-arrow-up-right"></i>
            </a>
        </section>

    </main>

    <style>
        .ind-artist-detail {
            --artist-black: #111;
            --artist-red: #d92727;
            --artist-paper: #e8e3d5;
            background: var(--artist-paper);
            color: var(--artist-black);
            font-family: var(--ind-body, sans-serif);
        }

        .ind-artist-detail-header {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 12px 5%;
            background: var(--artist-black);
            color: white;
            font-family: var(--ind-display, sans-serif);
            font-size: .75rem;
            font-weight: 900;
            letter-spacing: 1px;
        }

        .ind-artist-detail-header a {
            color: white;
            text-decoration: none;
        }

        .ind-artist-cover {
            position: relative;
            height: 350px;
            overflow: hidden;
            background: #272727;
        }

        .ind-artist-cover img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: .7;
        }

        .ind-artist-cover-overlay {
            position: absolute;
            inset: auto 0 0;
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 25px 7%;
            background: linear-gradient(transparent, rgba(0, 0, 0, .8));
            color: white;
            font-family: var(--ind-display, sans-serif);
            font-size: .7rem;
            font-weight: 900;
            letter-spacing: 1px;
        }

        .ind-artist-profile {
            display: flex;
            align-items: flex-end;
            gap: 40px;
            max-width: 1200px;
            margin: -80px auto 0;
            padding: 0 30px;
            position: relative;
        }

        .ind-artist-profile-image {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            width: 220px;
            height: 260px;
            overflow: hidden;
            border: 8px solid var(--artist-paper);
            background: var(--artist-black);
            color: var(--artist-red);
        }

        .ind-artist-profile-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .ind-artist-profile-image span {
            font-family: var(--ind-marker, cursive);
            font-size: 8rem;
        }

        .ind-artist-profile-main {
            padding: 25px 0;
        }

        .ind-artist-kicker,
        .ind-artist-section-label,
        .ind-artist-genres>span,
        .ind-artist-albums>span,
        .ind-artist-links>span,
        .ind-artist-related>span {
            color: var(--artist-red);
            font-family: var(--ind-display, sans-serif);
            font-size: .75rem;
            font-weight: 900;
            letter-spacing: 2px;
        }

        .ind-artist-profile h1 {
            margin: 12px 0;
            font-family: var(--ind-display, sans-serif);
            font-size: clamp(3rem, 7vw, 6rem);
            font-weight: 900;
            line-height: .9;
        }

        .ind-artist-subtitle {
            color: #625d53;
            font-size: 1.1rem;
        }

        .ind-artist-location {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            color: #625d53;
            font-size: .85rem;
        }

        .ind-artist-featured {
            display: inline-block;
            margin-top: 15px;
            padding: 7px 10px;
            background: var(--artist-red);
            color: white;
            font-family: var(--ind-display, sans-serif);
            font-size: .7rem;
            font-weight: 900;
        }

        .ind-artist-biography {
            display: grid;
            grid-template-columns: .7fr 1.3fr;
            gap: 50px;
            max-width: 1150px;
            margin: auto;
            padding: 110px 30px;
        }

        .ind-artist-biography h2,
        .ind-artist-albums h2,
        .ind-artist-related h2 {
            margin: 0 0 30px;
            font-family: var(--ind-display, sans-serif);
            font-size: clamp(2.8rem, 5vw, 5rem);
            font-weight: 900;
            line-height: .9;
        }

        .ind-artist-biography h2 span,
        .ind-artist-albums h2 em,
        .ind-artist-related h2 em {
            color: var(--artist-red);
            font-style: normal;
        }

        .ind-artist-biography-text {
            color: #514d45;
            font-size: 1rem;
            line-height: 2;
            white-space: normal;
        }

        .ind-artist-genres,
        .ind-artist-links {
            padding: 65px 8%;
            background: #f5f2e9;
        }

        .ind-artist-genres>div,
        .ind-artist-socials {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 25px;
        }

        .ind-artist-genres>div span,
        .ind-artist-socials a {
            padding: 12px 17px;
            border: 1px solid var(--artist-black);
            color: var(--artist-black);
            font-family: var(--ind-display, sans-serif);
            font-size: .75rem;
            font-weight: 900;
            text-decoration: none;
        }

        .ind-artist-socials a:hover {
            background: var(--artist-red);
            border-color: var(--artist-red);
            color: white;
        }

        .ind-artist-albums,
        .ind-artist-related {
            padding: 90px 8%;
        }

        .ind-artist-album-grid,
        .ind-artist-related-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 20px;
            margin-top: 35px;
        }

        .ind-artist-album-grid article {
            padding: 30px;
            border: 2px solid var(--artist-black);
        }

        .ind-artist-album-grid h3 {
            font-family: var(--ind-display, sans-serif);
            font-size: 1.5rem;
            font-weight: 900;
        }

        .ind-artist-related {
            background: var(--artist-black);
            color: white;
        }

        .ind-artist-related-grid a {
            display: flex;
            flex-direction: column;
            gap: 12px;
            color: white;
            text-decoration: none;
        }

        .ind-artist-related-grid img {
            width: 100%;
            aspect-ratio: 4 / 5;
            object-fit: cover;
        }

        .ind-artist-related-grid strong {
            font-family: var(--ind-display, sans-serif);
            font-size: 1.3rem;
        }

        .ind-artist-related-grid span {
            color: var(--artist-red);
            font-family: var(--ind-display, sans-serif);
            font-size: .7rem;
            font-weight: 900;
        }

        .ind-artist-back {
            padding: 90px 25px;
            background: var(--artist-red);
            color: white;
            text-align: center;
        }

        .ind-artist-back h2 {
            margin: 0 0 35px;
            font-family: var(--ind-marker, cursive);
            font-size: clamp(3rem, 7vw, 6rem);
            line-height: .9;
        }

        .ind-artist-back h2 span {
            color: var(--artist-black);
        }

        .ind-artist-back a {
            display: inline-flex;
            gap: 15px;
            padding: 15px 20px;
            background: var(--artist-black);
            color: white;
            font-family: var(--ind-display, sans-serif);
            font-weight: 900;
            text-decoration: none;
        }

        @media(max-width: 700px) {
            .ind-artist-profile {
                align-items: flex-start;
                flex-direction: column;
                gap: 15px;
                margin-top: -55px;
            }

            .ind-artist-profile-image {
                width: 160px;
                height: 190px;
            }

            .ind-artist-biography {
                grid-template-columns: 1fr;
                gap: 25px;
                padding: 75px 25px;
            }

            .ind-artist-album-grid,
            .ind-artist-related-grid {
                grid-template-columns: 1fr;
            }

            .ind-artist-cover {
                height: 240px;
            }

            .ind-artist-cover-overlay {
                flex-direction: column;
            }
        }
    </style>

</x-app-layout>
