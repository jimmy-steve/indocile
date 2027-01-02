<x-app-layout>

    @php
        $coverMedia = $issue->mediaCollection('cover')->first();

        $coverUrl = $coverMedia?->url ?: ($issue->cover_image ? asset('storage/' . $issue->cover_image) : null);

        $fanzineCoverMedia = $fanzine->mediaCollection('cover')->first();

        $fanzineCoverUrl =
            $fanzineCoverMedia?->url ?: ($fanzine->cover_image ? asset('storage/' . $fanzine->cover_image) : null);
    @endphp

    <x-slot name="header">
        <div class="container">
            <a href="{{ route('fanzines.show', $fanzine->slug) }}" class="fz-reader-back">
                <i class="bi bi-arrow-left"></i>
                Retour à {{ $fanzine->name }}
            </a>
        </div>
    </x-slot>

    <main class="fz-reader-page">

        <section class="fz-reader-heading">
            <div class="container">

                <div class="fz-reader-breadcrumb">
                    <a href="{{ route('fanzines') }}">KIOSQUE</a>
                    <i class="bi bi-chevron-right"></i>
                    <a href="{{ route('fanzines.show', $fanzine->slug) }}">
                        {{ $fanzine->name }}
                    </a>
                    <i class="bi bi-chevron-right"></i>
                    <span>NUMÉRO</span>
                </div>

                <div class="row align-items-center g-5 mt-2">

                    <div class="col-md-4 col-lg-3">
                        <div class="fz-reader-cover">
                            @if ($coverUrl)
                                <img src="{{ $coverUrl }}" alt="{{ $issue->cover_image_alt ?: $issue->title }}">
                            @elseif($fanzineCoverUrl)
                                <img src="{{ $fanzineCoverUrl }}" alt="{{ $fanzine->name }}">
                            @else
                                <div class="fz-reader-cover-placeholder">
                                    {{ $fanzine->name }}
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="col-md-8 col-lg-9">
                        <div class="fz-reader-kicker">
                            PUBLICATION INDÉPENDANTE
                        </div>

                        <a href="{{ route('fanzines.show', $fanzine->slug) }}" class="fz-reader-zine-name">
                            {{ $fanzine->name }}
                        </a>

                        <h1>{{ $issue->title }}</h1>

                        <div class="fz-reader-meta">
                            @if ($issue->volume_number)
                                <span>VOLUME {{ $issue->volume_number }}</span>
                            @endif

                            @if ($issue->issue_number)
                                <span>NUMÉRO {{ $issue->issue_number }}</span>
                            @endif

                            @if ($issue->published_at)
                                <span>{{ $issue->published_at->translatedFormat('F Y') }}</span>
                            @endif

                            @if ($issue->page_count)
                                <span>{{ $issue->page_count }} PAGES</span>
                            @endif
                        </div>

                        @if ($issue->description)
                            <div class="fz-reader-description">
                                {!! nl2br(e($issue->description)) !!}
                            </div>
                        @endif

                        <div class="fz-reader-tags">
                            @if ($issue->is_free)
                                <span class="fz-reader-free">
                                    <i class="bi bi-unlock"></i>
                                    LECTURE GRATUITE
                                </span>
                            @endif

                            <span>
                                <i class="bi bi-file-earmark-pdf"></i>
                                ÉDITION NUMÉRIQUE
                            </span>
                        </div>

                        @if ($pdfUrl)
                            <div class="fz-reader-actions">
                                <a href="{{ $pdfUrl }}" target="_blank" rel="noopener noreferrer"
                                    class="fz-reader-button fz-reader-button-light">
                                    <i class="bi bi-arrows-fullscreen"></i>
                                    OUVRIR EN PLEIN ÉCRAN
                                </a>

                                <a href="{{ $pdfUrl }}" download class="fz-reader-button fz-reader-button-red">
                                    <i class="bi bi-download"></i>
                                    TÉLÉCHARGER LE PDF
                                </a>
                            </div>
                        @endif
                    </div>

                </div>
            </div>
        </section>

        <section class="fz-reader-document">
            <div class="container">

                <div class="fz-document-heading">
                    <div>
                        <span>INDOCILE / LECTURE NUMÉRIQUE</span>
                        <h2>PLONGEZ DANS LE NUMÉRO<span>.</span></h2>
                    </div>

                    @if ($pdfUrl)
                        <a href="{{ $pdfUrl }}" target="_blank" rel="noopener noreferrer">
                            OUVRIR LE PDF
                            <i class="bi bi-box-arrow-up-right"></i>
                        </a>
                    @endif
                </div>

                @if ($pdfUrl)
                    <div class="fz-pdf-frame">
                        <iframe src="{{ $pdfUrl }}#toolbar=1&navpanes=0&view=FitH"
                            title="Lecture de {{ $issue->title }}" loading="lazy">
                        </iframe>
                    </div>

                    <p class="fz-pdf-note">
                        <i class="bi bi-info-circle"></i>
                        Le lecteur PDF dépend du navigateur. Si la lecture ne
                        fonctionne pas, utilise le bouton d'ouverture ou de
                        téléchargement ci-dessus.
                    </p>
                @else
                    <div class="fz-pdf-unavailable">
                        <i class="bi bi-file-earmark-pdf"></i>
                        <h3>LE DOCUMENT N'EST PAS DISPONIBLE.</h3>
                        <p>
                            Le fichier PDF de cette édition n'a pas été trouvé.
                            Reviens plus tard pour consulter ce numéro.
                        </p>
                        <a href="{{ route('fanzines.show', $fanzine->slug) }}">
                            RETOUR AU FANZINE
                        </a>
                    </div>
                @endif

            </div>
        </section>

        @if ($issue->contributors->isNotEmpty())
            <section class="fz-reader-contributors">
                <div class="container">
                    <span class="fz-reader-kicker">DERRIÈRE CETTE ÉDITION</span>
                    <h2>LES COLLABORATEURS<span>.</span></h2>

                    <div class="row g-3">
                        @foreach ($issue->contributors as $contributor)
                            <div class="col-6 col-md-4 col-lg-3">
                                <div class="fz-contributor-card">
                                    <strong>{{ $contributor->name }}</strong>

                                    @if ($contributor->pivot?->role)
                                        <span>{{ $contributor->pivot->role }}</span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        @if ($previousIssue || $nextIssue)
            <section class="fz-reader-navigation">
                <div class="container">
                    <div class="row g-3">

                        <div class="col-6">
                            @if ($previousIssue)
                                <a class="fz-nav-issue"
                                    href="{{ route('fanzines.issues.show', [
                                        'fanzine' => $fanzine->slug,
                                        'issue' => $previousIssue->slug,
                                    ]) }}">
                                    <span>
                                        <i class="bi bi-arrow-left"></i>
                                        NUMÉRO PRÉCÉDENT
                                    </span>
                                    <strong>{{ $previousIssue->title }}</strong>
                                </a>
                            @endif
                        </div>

                        <div class="col-6">
                            @if ($nextIssue)
                                <a class="fz-nav-issue fz-nav-next"
                                    href="{{ route('fanzines.issues.show', [
                                        'fanzine' => $fanzine->slug,
                                        'issue' => $nextIssue->slug,
                                    ]) }}">
                                    <span>
                                        NUMÉRO SUIVANT
                                        <i class="bi bi-arrow-right"></i>
                                    </span>
                                    <strong>{{ $nextIssue->title }}</strong>
                                </a>
                            @endif
                        </div>

                    </div>
                </div>
            </section>
        @endif

        @if ($otherIssues->isNotEmpty())
            <section class="fz-reader-related">
                <div class="container">
                    <div class="fz-document-heading">
                        <div>
                            <span>POUR ALLER PLUS LOIN</span>
                            <h2>D'AUTRES ÉDITIONS<span>.</span></h2>
                        </div>
                    </div>

                    <div class="row g-4">
                        @foreach ($otherIssues as $other)
                            @php
                                $otherMedia = $other->mediaCollection('cover')->first();

                                $otherCover =
                                    $otherMedia?->url ?:
                                    ($other->cover_image
                                        ? asset('storage/' . $other->cover_image)
                                        : $fanzineCoverUrl);
                            @endphp

                            <div class="col-6 col-md-3">
                                <a href="{{ route('fanzines.issues.show', [
                                    'fanzine' => $fanzine->slug,
                                    'issue' => $other->slug,
                                ]) }}"
                                    class="fz-related-card">

                                    <div class="fz-related-cover">
                                        @if ($otherCover)
                                            <img src="{{ $otherCover }}" alt="{{ $other->title }}">
                                        @else
                                            <div>{{ $fanzine->name }}</div>
                                        @endif
                                    </div>

                                    <h3>{{ $other->title }}</h3>
                                    <span>CONSULTER <i class="bi bi-arrow-right"></i></span>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

    </main>

    <style>
        .fz-reader-page {
            background: #f3eddf;
            color: #171717;
        }

        .fz-reader-back {
            color: var(--ind-red);
            text-decoration: none;
            font-size: .75rem;
            font-weight: 900;
            text-transform: uppercase;
        }

        .fz-reader-heading {
            padding: 55px 0 70px;
            background: #171717;
            color: #fff9f0;
        }

        .fz-reader-breadcrumb {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
            color: #aaa196;
            font-size: .65rem;
            font-weight: 800;
            letter-spacing: .08em;
        }

        .fz-reader-breadcrumb a {
            color: #f47b45;
            text-decoration: none;
        }

        .fz-reader-cover {
            aspect-ratio: 3 / 4;
            overflow: hidden;
            background: #302c27;
            box-shadow: 12px 12px 0 #a52d2d;
        }

        .fz-reader-cover img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .fz-reader-cover-placeholder {
            display: grid;
            place-items: center;
            height: 100%;
            padding: 20px;
            background: #a52d2d;
            color: white;
            text-align: center;
            font-family: 'Anton', sans-serif;
            font-size: 2rem;
            text-transform: uppercase;
        }

        .fz-reader-kicker {
            color: #f47b45;
            font-size: .7rem;
            font-weight: 900;
            letter-spacing: .15em;
        }

        .fz-reader-zine-name {
            display: inline-block;
            margin-top: 12px;
            color: #c7bdae;
            font-size: .85rem;
            font-weight: 800;
            text-decoration: none;
            text-transform: uppercase;
        }

        .fz-reader-heading h1 {
            margin: 10px 0 20px;
            font-family: 'Anton', sans-serif;
            font-size: clamp(2.8rem, 7vw, 5.8rem);
            line-height: .98;
            text-transform: uppercase;
            overflow-wrap: anywhere;
        }

        .fz-reader-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin: 25px 0;
        }

        .fz-reader-meta span,
        .fz-reader-tags span {
            padding: 8px 11px;
            border: 1px solid #50483f;
            color: #d7cec2;
            font-size: .65rem;
            font-weight: 900;
            letter-spacing: .07em;
        }

        .fz-reader-description {
            max-width: 720px;
            color: #d7cec2;
            line-height: 1.85;
        }

        .fz-reader-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 25px;
        }

        .fz-reader-tags .fz-reader-free {
            border-color: #f47b45;
            color: #f47b45;
        }

        .fz-reader-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 30px;
        }

        .fz-reader-button {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 14px 17px;
            font-size: .68rem;
            font-weight: 900;
            letter-spacing: .06em;
            text-decoration: none;
            transition: .2s ease;
        }

        .fz-reader-button:hover {
            transform: translateY(-3px);
        }

        .fz-reader-button-light {
            background: #f3eddf;
            color: #171717;
        }

        .fz-reader-button-red {
            background: #a52d2d;
            color: white;
        }

        .fz-reader-document {
            padding: 75px 0;
        }

        .fz-document-heading {
            display: flex;
            align-items: end;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 30px;
        }

        .fz-document-heading>div>span {
            color: #a52d2d;
            font-size: .67rem;
            font-weight: 900;
            letter-spacing: .14em;
        }

        .fz-document-heading h2,
        .fz-reader-contributors h2 {
            margin: 10px 0 0;
            font-family: 'Anton', sans-serif;
            font-size: clamp(2rem, 5vw, 3.7rem);
        }

        .fz-document-heading h2 span,
        .fz-reader-contributors h2 span {
            color: #a52d2d;
        }

        .fz-document-heading>a {
            color: #a52d2d;
            font-size: .7rem;
            font-weight: 900;
            text-decoration: none;
        }

        .fz-pdf-frame {
            height: 850px;
            overflow: hidden;
            background: #272727;
            border: 8px solid #171717;
            box-shadow: 12px 12px 0 #d7cbb8;
        }

        .fz-pdf-frame iframe {
            width: 100%;
            height: 100%;
            border: 0;
            background: #fff;
        }

        .fz-pdf-note {
            margin-top: 18px;
            color: #756d61;
            font-size: .75rem;
        }

        .fz-pdf-unavailable {
            padding: 75px 25px;
            background: #e7dece;
            text-align: center;
        }

        .fz-pdf-unavailable>i {
            color: #a52d2d;
            font-size: 3rem;
        }

        .fz-pdf-unavailable h3 {
            margin-top: 20px;
            font-family: 'Anton', sans-serif;
            font-size: 2rem;
        }

        .fz-pdf-unavailable p {
            color: #71695e;
        }

        .fz-pdf-unavailable a {
            display: inline-block;
            margin-top: 15px;
            padding: 13px 18px;
            background: #a52d2d;
            color: white;
            font-size: .7rem;
            font-weight: 900;
            text-decoration: none;
        }

        .fz-reader-contributors {
            padding: 65px 0;
            background: #e8dfcf;
        }

        .fz-reader-contributors h2 {
            margin-bottom: 30px;
        }

        .fz-contributor-card {
            height: 100%;
            padding: 20px;
            background: #f8f3e9;
            border-left: 3px solid #a52d2d;
        }

        .fz-contributor-card strong,
        .fz-contributor-card span {
            display: block;
        }

        .fz-contributor-card strong {
            font-family: 'Anton', sans-serif;
            font-size: 1.2rem;
            text-transform: uppercase;
        }

        .fz-contributor-card span {
            margin-top: 5px;
            color: #807668;
            font-size: .72rem;
        }

        .fz-reader-navigation {
            padding: 35px 0;
            background: #171717;
        }

        .fz-nav-issue {
            display: block;
            height: 100%;
            padding: 22px;
            background: #26231f;
            color: white;
            text-decoration: none;
        }

        .fz-nav-issue span {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #f47b45;
            font-size: .65rem;
            font-weight: 900;
            letter-spacing: .1em;
        }

        .fz-nav-issue strong {
            display: block;
            margin-top: 12px;
            font-family: 'Anton', sans-serif;
            font-size: 1.3rem;
            text-transform: uppercase;
        }

        .fz-nav-next {
            text-align: right;
        }

        .fz-nav-next span {
            justify-content: flex-end;
        }

        .fz-reader-related {
            padding: 70px 0;
        }

        .fz-related-card {
            display: block;
            color: #171717;
            text-decoration: none;
        }

        .fz-related-cover {
            aspect-ratio: 3 / 4;
            overflow: hidden;
            background: #d9d0c1;
        }

        .fz-related-cover img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .3s ease;
        }

        .fz-related-card:hover img {
            transform: scale(1.05);
        }

        .fz-related-cover>div {
            display: grid;
            place-items: center;
            height: 100%;
            padding: 15px;
            background: #a52d2d;
            color: white;
            font-family: 'Anton', sans-serif;
            text-align: center;
        }

        .fz-related-card h3 {
            margin: 15px 0 7px;
            font-family: 'Anton', sans-serif;
            font-size: 1.25rem;
            text-transform: uppercase;
        }

        .fz-related-card>span {
            font-size: .65rem;
            font-weight: 900;
        }

        @media (max-width: 767px) {
            .fz-reader-heading {
                padding: 40px 0 55px;
            }

            .fz-reader-cover {
                max-width: 260px;
                margin: auto;
            }

            .fz-document-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .fz-pdf-frame {
                height: 650px;
                border-width: 4px;
            }

            .fz-reader-actions {
                flex-direction: column;
                align-items: stretch;
            }

            .fz-reader-button {
                justify-content: center;
            }
        }
    </style>

</x-app-layout>
