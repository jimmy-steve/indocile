<x-app-layout>

    <x-slot name="header">
        <div class="ind-art-index-header">
            <span>INDOCILE — RÉPERTOIRE</span>
            <span>TOUS LES CRÉATEURS / 004</span>
        </div>
    </x-slot>

    <main class="ind-art-index">

        <section class="ind-art-index-hero">
            <span>LE RÉPERTOIRE INDÉPENDANT / INDOCILE</span>

            <h1>
                TOUS LES<br>
                <em>ARTISTES.</em>
            </h1>

            <p>
                Des voix singulières, des univers différents et des gens
                qui créent à leur manière. Découvre celles et ceux qui
                font vivre la culture indépendante.
            </p>

            <div class="ind-art-index-count">
                {{ $artists->total() }} PROFIL(S) AU RÉPERTOIRE
            </div>
        </section>

        <section class="ind-art-index-list">

            <div class="ind-art-index-heading">
                <h2>LE RÉPERTOIRE <span>INDOCILE.</span></h2>
                <a href="{{ route('artistes') }}">RETOUR À LA PAGE ARTISTES ↗</a>
            </div>

            <div class="ind-art-index-grid">

                @forelse ($artists as $artist)
                    <article class="ind-art-index-card">

                        <a href="{{ route('artistes.show', $artist->slug) }}" class="ind-art-index-image">

                            @if ($artist->profile_image)
                                <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($artist->profile_image) }}"
                                    alt="{{ $artist->profile_image_alt ?: $artist->name }}" loading="lazy">
                            @else
                                <span class="ind-art-index-initial">
                                    {{ mb_strtoupper(mb_substr($artist->name, 0, 1)) }}
                                </span>
                            @endif

                            @if ($artist->is_featured)
                                <span class="ind-art-index-featured">À LA UNE</span>
                            @endif
                        </a>

                        <div class="ind-art-index-meta">
                            <span>{{ \App\Models\Artist::types()[$artist->type] ?? 'ARTISTE' }}</span>
                            <span>{{ $artist->city ?: 'INDÉPENDANT' }}</span>
                        </div>

                        <h3>
                            <a href="{{ route('artistes.show', $artist->slug) }}">
                                {{ $artist->name }}
                            </a>
                        </h3>

                        @if ($artist->subtitle)
                            <p>{{ $artist->subtitle }}</p>
                        @elseif ($artist->biography)
                            <p>{{ \Illuminate\Support\Str::limit(strip_tags($artist->biography), 120) }}</p>
                        @endif

                        <a href="{{ route('artistes.show', $artist->slug) }}" class="ind-art-index-link">
                            VOIR LE PROFIL <i class="bi bi-arrow-up-right"></i>
                        </a>

                    </article>

                @empty

                    <div class="ind-art-index-empty">
                        <h3>AUCUN PROFIL POUR LE MOMENT.</h3>
                        <p>Les artistes seront ajoutés au répertoire au fil des publications.</p>
                    </div>
                @endforelse

            </div>

            <div class="ind-art-index-pagination">
                {{ $artists->links() }}
            </div>

        </section>

    </main>

    <style>
        .ind-art-index {
            --art-black: #111;
            --art-red: #d92727;
            --art-paper: #e8e3d5;
            background: var(--art-paper);
            color: var(--art-black);
            font-family: var(--ind-body, sans-serif);
        }

        .ind-art-index-header {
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

        .ind-art-index-hero {
            padding: 100px 8%;
            background: var(--art-red);
            color: white;
        }

        .ind-art-index-hero>span {
            font-family: var(--ind-display, sans-serif);
            font-size: .75rem;
            font-weight: 900;
            letter-spacing: 2px;
        }

        .ind-art-index-hero h1 {
            margin: 35px 0;
            font-family: var(--ind-marker, cursive);
            font-size: clamp(4.5rem, 10vw, 9rem);
            line-height: .82;
            transform: rotate(-2deg);
        }

        .ind-art-index-hero h1 em {
            color: var(--art-black);
            font-style: normal;
        }

        .ind-art-index-hero p {
            max-width: 570px;
            line-height: 1.9;
        }

        .ind-art-index-count {
            display: inline-block;
            margin-top: 25px;
            padding: 12px 17px;
            border: 2px solid white;
            font-family: var(--ind-display, sans-serif);
            font-size: .75rem;
            font-weight: 900;
            letter-spacing: 1px;
        }

        .ind-art-index-list {
            padding: 90px 7%;
        }

        .ind-art-index-heading {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            gap: 20px;
            margin-bottom: 45px;
        }

        .ind-art-index-heading h2 {
            margin: 0;
            font-family: var(--ind-display, sans-serif);
            font-size: clamp(2rem, 5vw, 4rem);
            font-weight: 900;
            line-height: .9;
        }

        .ind-art-index-heading h2 span {
            color: var(--art-red);
        }

        .ind-art-index-heading a {
            color: var(--art-red);
            font-family: var(--ind-display, sans-serif);
            font-size: .7rem;
            font-weight: 900;
            text-decoration: none;
        }

        .ind-art-index-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 45px 25px;
        }

        .ind-art-index-card {
            min-width: 0;
        }

        .ind-art-index-image {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            aspect-ratio: 4 / 5;
            overflow: hidden;
            background: #272727;
            color: white;
            text-decoration: none;
        }

        .ind-art-index-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .5s ease;
        }

        .ind-art-index-card:hover .ind-art-index-image img {
            transform: scale(1.05);
        }

        .ind-art-index-initial {
            color: var(--art-red);
            font-family: var(--ind-marker, cursive);
            font-size: 9rem;
            transform: rotate(-10deg);
        }

        .ind-art-index-featured {
            position: absolute;
            right: 12px;
            bottom: 15px;
            padding: 7px 10px;
            background: var(--art-red);
            color: white;
            font-family: var(--ind-display, sans-serif);
            font-size: .7rem;
            font-weight: 900;
        }

        .ind-art-index-meta {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            margin-top: 20px;
            color: var(--art-red);
            font-family: var(--ind-display, sans-serif);
            font-size: .65rem;
            font-weight: 900;
            letter-spacing: 1px;
        }

        .ind-art-index-card h3 {
            margin: 15px 0 8px;
            font-family: var(--ind-display, sans-serif);
            font-size: 1.7rem;
            font-weight: 900;
            line-height: 1;
        }

        .ind-art-index-card h3 a {
            color: inherit;
            text-decoration: none;
        }

        .ind-art-index-card h3 a:hover {
            color: var(--art-red);
        }

        .ind-art-index-card p {
            color: #625d53;
            font-size: .9rem;
            line-height: 1.7;
        }

        .ind-art-index-link {
            display: inline-flex;
            gap: 10px;
            margin-top: 10px;
            color: var(--art-red);
            font-family: var(--ind-display, sans-serif);
            font-size: .75rem;
            font-weight: 900;
            text-decoration: none;
        }

        .ind-art-index-empty {
            grid-column: 1 / -1;
            padding: 60px 20px;
            border: 2px dashed #aaa;
            text-align: center;
        }

        .ind-art-index-pagination {
            margin-top: 60px;
        }

        @media(max-width: 800px) {
            .ind-art-index-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media(max-width: 575px) {
            .ind-art-index-hero {
                padding: 75px 25px;
            }

            .ind-art-index-list {
                padding: 65px 22px;
            }

            .ind-art-index-grid {
                grid-template-columns: 1fr;
            }

            .ind-art-index-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .ind-art-index-header {
                font-size: .6rem;
            }
        }
    </style>

</x-app-layout>
