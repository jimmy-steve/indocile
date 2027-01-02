<x-app-layout>
    <x-slot name="header">
        <div class="ind-articles-header">
            <span>INDOCILE / PUBLICATIONS</span>
            <span>ARCHIVES CULTURELLES — {{ $totalArticles }} ARTICLES</span>
        </div>
    </x-slot>

    <main class="ind-articles">

        <section class="ind-articles-hero">
            <span class="ind-articles-kicker">LE MAGAZINE INDÉPENDANT</span>

            <h1>
                LES MOTS<br>
                <span>HORS DES RANGS.</span>
            </h1>

            <p>
                Chroniques, découvertes, réflexions et créations.
                Des publications indépendantes qui donnent la parole
                aux idées qui méritent d'être entendues.
            </p>

            <div class="ind-articles-counter">
                {{ $totalArticles }} PUBLICATION(S) DISPONIBLE(S)
            </div>
        </section>

        <section class="ind-articles-list">

            <div class="ind-articles-list-heading">
                <div>
                    <span>01 / LE MAGAZINE</span>
                    <h2>TOUTES LES <b>PUBLICATIONS.</b></h2>
                </div>
                <a href="{{ route('culture') }}">RETOUR À CULTURE ↗</a>
            </div>

            @forelse($articles as $article)
                <article class="ind-articles-item">

                    <a href="{{ route('articles.show', $article->slug) }}" class="ind-articles-item-image">

                        @if ($article->featured_image)
                            <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($article->featured_image) }}"
                                alt="{{ $article->featured_image_alt ?: $article->title }}" loading="lazy">
                        @else
                            <span>IND.</span>
                        @endif

                        @if ($article->is_featured)
                            <b class="ind-articles-featured">À LA UNE</b>
                        @endif
                    </a>

                    <div class="ind-articles-item-content">

                        <div class="ind-articles-meta">
                            <span>{{ $article->category?->name ?? 'CULTURE' }}</span>
                            <span>{{ $article->published_at?->translatedFormat('d F Y') }}</span>
                        </div>

                        <h3>
                            <a href="{{ route('articles.show', $article->slug) }}">
                                {{ $article->title }}
                            </a>
                        </h3>

                        @if ($article->subtitle)
                            <h4>{{ $article->subtitle }}</h4>
                        @endif

                        <p>
                            {{ $article->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($article->body), 220) }}
                        </p>

                        <div class="ind-articles-item-footer">
                            <span>
                                PAR {{ $article->author?->name ?? 'INDOCILE' }}
                            </span>

                            <a href="{{ route('articles.show', $article->slug) }}">
                                LIRE L'ARTICLE
                                <i class="bi bi-arrow-up-right"></i>
                            </a>
                        </div>

                    </div>
                </article>

            @empty

                <div class="ind-articles-empty">
                    <span>✳</span>
                    <h3>AUCUNE PUBLICATION POUR LE MOMENT.</h3>
                    <p>Les prochaines histoires sont en préparation.</p>
                </div>
            @endforelse

            @if ($articles->hasPages())
                <div class="ind-articles-pagination">
                    {{ $articles->links() }}
                </div>
            @endif

        </section>

    </main>

    <style>
        /* =====================================================
           INDOCILE — LISTE PUBLIQUE DES ARTICLES
        ===================================================== */

        .ind-articles {
            --ia-black: #111;
            --ia-red: #d92727;
            --ia-paper: #e8e3d5;
            --ia-white: #f5f2e9;
            background: var(--ia-paper);
            color: var(--ia-black);
            font-family: 'DM Sans', sans-serif;
        }

        .ind-articles-header {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 12px 5%;
            background: var(--ia-black);
            color: white;
            font-size: .7rem;
            font-weight: 900;
            letter-spacing: 2px;
        }

        .ind-articles-hero {
            padding: 100px 8%;
            background: var(--ia-black);
            color: white;
        }

        .ind-articles-kicker,
        .ind-articles-list-heading>div>span {
            color: var(--ia-red);
            font-size: .75rem;
            font-weight: 900;
            letter-spacing: 2px;
        }

        .ind-articles-hero h1 {
            margin: 30px 0;
            font-family: 'Anton', sans-serif;
            font-size: clamp(4rem, 10vw, 8rem);
            line-height: .9;
        }

        .ind-articles-hero h1 span {
            color: var(--ia-red);
        }

        .ind-articles-hero p {
            max-width: 600px;
            color: #c4c0b6;
            line-height: 1.9;
        }

        .ind-articles-counter {
            display: inline-block;
            margin-top: 30px;
            padding: 10px 15px;
            border: 1px solid var(--ia-red);
            color: white;
            font-size: .7rem;
            font-weight: 900;
            letter-spacing: 1px;
        }

        .ind-articles-list {
            max-width: 1250px;
            margin: auto;
            padding: 90px 30px;
        }

        .ind-articles-list-heading {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            gap: 20px;
            margin-bottom: 50px;
        }

        .ind-articles-list-heading h2 {
            margin-top: 15px;
            font-family: 'Anton', sans-serif;
            font-size: clamp(2.5rem, 5vw, 4rem);
            line-height: 1;
        }

        .ind-articles-list-heading h2 b {
            color: var(--ia-red);
        }

        .ind-articles-list-heading>a {
            color: var(--ia-red);
            font-size: .75rem;
            font-weight: 900;
            text-decoration: none;
        }

        .ind-articles-item {
            display: grid;
            grid-template-columns: 320px 1fr;
            gap: 35px;
            padding: 30px 0;
            border-top: 2px solid var(--ia-black);
        }

        .ind-articles-item-image {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 240px;
            overflow: hidden;
            background: #222;
            color: var(--ia-red);
            font-family: 'Anton', sans-serif;
            font-size: 5rem;
            text-decoration: none;
        }

        .ind-articles-item-image img {
            position: absolute;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .4s ease;
        }

        .ind-articles-item-image:hover img {
            transform: scale(1.05);
        }

        .ind-articles-featured {
            position: absolute;
            top: 12px;
            left: 12px;
            padding: 7px 10px;
            background: var(--ia-red);
            color: white;
            font-size: .65rem;
        }

        .ind-articles-meta {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 10px;
            color: var(--ia-red);
            font-size: .7rem;
            font-weight: 900;
            letter-spacing: 1px;
        }

        .ind-articles-item-content h3 {
            margin: 18px 0 10px;
            font-family: 'Anton', sans-serif;
            font-size: clamp(1.8rem, 3vw, 2.8rem);
            line-height: 1;
        }

        .ind-articles-item-content h3 a {
            color: var(--ia-black);
            text-decoration: none;
        }

        .ind-articles-item-content h3 a:hover {
            color: var(--ia-red);
        }

        .ind-articles-item-content h4 {
            color: #655f55;
            font-size: 1rem;
        }

        .ind-articles-item-content p {
            color: #655f55;
            line-height: 1.8;
        }

        .ind-articles-item-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-top: 25px;
            font-size: .7rem;
            font-weight: 900;
        }

        .ind-articles-item-footer a {
            color: var(--ia-red);
            text-decoration: none;
        }

        .ind-articles-empty {
            padding: 65px 20px;
            text-align: center;
            border: 2px dashed #aaa;
        }

        .ind-articles-empty span {
            color: var(--ia-red);
            font-size: 3rem;
        }

        .ind-articles-empty h3 {
            margin-top: 15px;
            font-family: 'Anton', sans-serif;
        }

        .ind-articles-pagination {
            margin-top: 40px;
        }

        @media(max-width: 700px) {
            .ind-articles-hero {
                padding: 75px 25px;
            }

            .ind-articles-list {
                padding: 65px 20px;
            }

            .ind-articles-item {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .ind-articles-item-image {
                min-height: 220px;
            }

            .ind-articles-list-heading {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>

</x-app-layout>
