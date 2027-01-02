<x-app-layout>
    <x-slot name="header">
        <div class="ind-article-header">
            <span>INDOCILE / LECTURE</span>
            <a href="{{ route('articles.index') }}">TOUTES LES PUBLICATIONS ↗</a>
        </div>
    </x-slot>

    <main class="ind-article">

        <header class="ind-article-hero">

            <div class="ind-article-kicker">
                {{ strtoupper($article->category?->name ?? 'CULTURE INDÉPENDANTE') }}
                <span>✳</span>
                {{ $article->published_at?->translatedFormat('d F Y') }}
            </div>

            <h1>{{ $article->title }}</h1>

            @if ($article->subtitle)
                <p class="ind-article-subtitle">{{ $article->subtitle }}</p>
            @endif

            <div class="ind-article-byline">
                PAR {{ $article->author?->name ?? 'INDOCILE' }}
            </div>

            @if ($article->featured_image)
                <div class="ind-article-cover">
                    <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($article->featured_image) }}"
                        alt="{{ $article->featured_image_alt ?: $article->title }}">
                </div>
            @endif

        </header>

        <section class="ind-article-content">

            @if ($article->excerpt)
                <div class="ind-article-excerpt">
                    {{ $article->excerpt }}
                </div>
            @endif

            <div class="ind-article-body">
                {!! nl2br(e($article->body)) !!}
            </div>

            @if ($article->tags->isNotEmpty())
                <div class="ind-article-tags">
                    <span>ÉTIQUETTES :</span>

                    @foreach ($article->tags as $tag)
                        <span class="ind-article-tag">
                            #{{ $tag->name }}
                        </span>
                    @endforeach
                </div>
            @endif

            <div class="ind-article-back">
                <a href="{{ route('articles.index') }}">
                    <i class="bi bi-arrow-left"></i>
                    RETOUR AUX PUBLICATIONS
                </a>
            </div>

        </section>

        @if ($relatedArticles->isNotEmpty())
            <section class="ind-article-related">
                <span>POUR CONTINUER</span>
                <h2>À LIRE <b>AUSSI.</b></h2>

                <div class="ind-article-related-grid">
                    @foreach ($relatedArticles as $related)
                        <a href="{{ route('articles.show', $related->slug) }}">
                            <small>{{ $related->category?->name ?? 'CULTURE' }}</small>
                            <h3>{{ $related->title }}</h3>
                            <span>DÉCOUVRIR ↗</span>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif

    </main>

    <style>
        /* =====================================================
           INDOCILE — LECTURE D'ARTICLE
        ===================================================== */

        .ind-article {
            --iar-black: #111;
            --iar-red: #d92727;
            --iar-paper: #e8e3d5;
            background: var(--iar-paper);
            color: var(--iar-black);
            font-family: 'DM Sans', sans-serif;
        }

        .ind-article-header {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 12px 5%;
            background: var(--iar-black);
            color: white;
            font-size: .7rem;
            font-weight: 900;
            letter-spacing: 1px;
        }

        .ind-article-header a {
            color: var(--iar-red);
            text-decoration: none;
        }

        .ind-article-hero {
            padding: 90px 8% 50px;
            background: var(--iar-black);
            color: white;
        }

        .ind-article-kicker {
            color: var(--iar-red);
            font-size: .75rem;
            font-weight: 900;
            letter-spacing: 2px;
        }

        .ind-article-kicker span {
            padding: 0 10px;
        }

        .ind-article-hero h1 {
            max-width: 1100px;
            margin: 35px 0 20px;
            font-family: 'Anton', sans-serif;
            font-size: clamp(3.5rem, 8vw, 7rem);
            line-height: .95;
        }

        .ind-article-subtitle {
            max-width: 750px;
            color: #c7c0b5;
            font-size: 1.2rem;
            line-height: 1.7;
        }

        .ind-article-byline {
            margin-top: 30px;
            color: var(--iar-red);
            font-size: .75rem;
            font-weight: 900;
            letter-spacing: 1px;
        }

        .ind-article-cover {
            max-width: 1100px;
            height: min(55vw, 520px);
            margin: 55px auto 0;
            overflow: hidden;
            border: 5px solid white;
        }

        .ind-article-cover img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .ind-article-content {
            max-width: 850px;
            margin: auto;
            padding: 75px 25px;
        }

        .ind-article-excerpt {
            margin-bottom: 40px;
            padding-left: 25px;
            border-left: 5px solid var(--iar-red);
            font-size: 1.25rem;
            font-weight: 700;
            line-height: 1.7;
        }

        .ind-article-body {
            color: #38352f;
            font-size: 1.05rem;
            line-height: 2;
            overflow-wrap: anywhere;
        }

        .ind-article-tags {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
            margin-top: 50px;
            padding-top: 25px;
            border-top: 1px solid #aaa;
            font-size: .75rem;
            font-weight: 900;
        }

        .ind-article-tag {
            padding: 7px 10px;
            background: #d8d0bf;
            color: var(--iar-black);
        }

        .ind-article-back {
            margin-top: 45px;
        }

        .ind-article-back a {
            color: var(--iar-red);
            font-size: .8rem;
            font-weight: 900;
            text-decoration: none;
        }

        .ind-article-related {
            padding: 80px 7%;
            background: var(--iar-black);
            color: white;
        }

        .ind-article-related>span {
            color: var(--iar-red);
            font-size: .75rem;
            font-weight: 900;
            letter-spacing: 2px;
        }

        .ind-article-related h2 {
            margin: 15px 0 40px;
            font-family: 'Anton', sans-serif;
            font-size: 3.5rem;
        }

        .ind-article-related h2 b {
            color: var(--iar-red);
        }

        .ind-article-related-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .ind-article-related-grid a {
            padding: 25px;
            border: 1px solid #49433c;
            color: white;
            text-decoration: none;
            transition: .2s ease;
        }

        .ind-article-related-grid a:hover {
            border-color: var(--iar-red);
            transform: translateY(-4px);
        }

        .ind-article-related-grid small,
        .ind-article-related-grid a>span {
            color: var(--iar-red);
            font-weight: 900;
            font-size: .7rem;
        }

        .ind-article-related-grid h3 {
            margin: 20px 0;
            font-family: 'Anton', sans-serif;
            font-size: 1.7rem;
        }

        @media(max-width: 700px) {
            .ind-article-hero {
                padding: 65px 22px 35px;
            }

            .ind-article-cover {
                height: 260px;
            }

            .ind-article-related-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</x-app-layout>
