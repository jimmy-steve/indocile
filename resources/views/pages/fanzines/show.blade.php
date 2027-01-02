<x-app-layout>

    @php
        $coverMedia = $fanzine->mediaCollection('cover')->first();

        $coverUrl = $coverMedia?->url ?: ($fanzine->cover_image ? asset('storage/' . $fanzine->cover_image) : null);
    @endphp

    <x-slot name="header">
        <div class="container">
            <a href="{{ route('fanzines') }}" class="fz-back-link">
                <i class="bi bi-arrow-left"></i>
                Retour au kiosque
            </a>
        </div>
    </x-slot>

    <main class="fz-show-page">

        <section class="fz-show-hero">
            <div class="container">
                <div class="row align-items-center g-5">

                    <div class="col-lg-5">
                        <div class="fz-show-cover">
                            @if ($coverUrl)
                                <img src="{{ $coverUrl }}" alt="{{ $fanzine->cover_image_alt ?: $fanzine->name }}">
                            @else
                                <div class="fz-show-cover-placeholder">
                                    <span>INDOCILE</span>
                                    <strong>{{ $fanzine->name }}</strong>
                                </div>
                            @endif

                            @if ($fanzine->is_featured)
                                <span class="fz-featured-label">
                                    À LA UNE
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="col-lg-7">
                        <div class="fz-show-intro">

                            <div class="fz-eyebrow">
                                <span></span>
                                PUBLICATION INDÉPENDANTE
                            </div>

                            <h1>{{ $fanzine->name }}</h1>

                            @if ($fanzine->subtitle)
                                <p class="fz-show-subtitle">
                                    {{ $fanzine->subtitle }}
                                </p>
                            @endif

                            <div class="fz-show-meta">
                                @if ($fanzine->publisher)
                                    <span>
                                        <i class="bi bi-printer"></i>
                                        {{ $fanzine->publisher }}
                                    </span>
                                @endif

                                @if ($fanzine->country)
                                    <span>
                                        <i class="bi bi-geo-alt"></i>
                                        {{ $fanzine->country }}
                                    </span>
                                @endif

                                @if ($fanzine->language)
                                    <span>
                                        <i class="bi bi-translate"></i>
                                        {{ $fanzine->language }}
                                    </span>
                                @endif
                            </div>

                            @if ($fanzine->description)
                                <div class="fz-show-description">
                                    {!! nl2br(e($fanzine->description)) !!}
                                </div>
                            @endif

                            <div class="fz-show-actions">
                                @if ($fanzine->website)
                                    <a href="{{ $fanzine->website }}" target="_blank" rel="noopener noreferrer"
                                        class="fz-button fz-button-light">
                                        SITE OFFICIEL
                                        <i class="bi bi-arrow-up-right"></i>
                                    </a>
                                @endif

                                <a href="#numeros" class="fz-button fz-button-red">
                                    EXPLORER LES NUMÉROS
                                    <i class="bi bi-arrow-down"></i>
                                </a>
                            </div>

                            <div class="fz-show-count">
                                <strong>{{ $fanzine->published_issues_count }}</strong>
                                <span>NUMÉRO(S) DISPONIBLE(S)</span>
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </section>

        <section class="fz-show-issues" id="numeros">
            <div class="container">

                <div class="fz-section-heading">
                    <div>
                        <span class="fz-eyebrow">LE KIOSQUE</span>
                        <h2>TOUS LES NUMÉROS<span>.</span></h2>
                    </div>

                    <span class="fz-section-count">
                        {{ $fanzine->publishedIssues->count() }} ÉDITIONS
                    </span>
                </div>

                @if ($fanzine->publishedIssues->isNotEmpty())

                    <div class="row g-4">

                        @foreach ($fanzine->publishedIssues as $issue)
                            @php
                                $issueMedia = $issue->mediaCollection('cover')->first();

                                $issueCover =
                                    $issueMedia?->url ?:
                                    ($issue->cover_image
                                        ? asset('storage/' . $issue->cover_image)
                                        : $coverUrl);
                            @endphp

                            <div class="col-6 col-md-4 col-xl-3">
                                <a href="{{ route('fanzines.issues.show', [
                                    'fanzine' => $fanzine->slug,
                                    'issue' => $issue->slug,
                                ]) }}"
                                    class="fz-issue-card">

                                    <div class="fz-issue-card-cover">
                                        @if ($issueCover)
                                            <img src="{{ $issueCover }}"
                                                alt="{{ $issue->cover_image_alt ?: $issue->title }}">
                                        @else
                                            <div class="fz-issue-placeholder">
                                                {{ $fanzine->name }}
                                            </div>
                                        @endif

                                        @if ($issue->is_free)
                                            <span class="fz-free-label">GRATUIT</span>
                                        @endif

                                        <span class="fz-issue-open">
                                            <i class="bi bi-arrow-up-right"></i>
                                        </span>
                                    </div>

                                    <div class="fz-issue-card-info">
                                        <span>
                                            @if ($issue->volume_number)
                                                VOL. {{ $issue->volume_number }}
                                            @endif

                                            @if ($issue->issue_number)
                                                / NO {{ $issue->issue_number }}
                                            @endif
                                        </span>

                                        <h3>{{ $issue->title }}</h3>

                                        @if ($issue->published_at)
                                            <small>
                                                {{ $issue->published_at->format('d.m.Y') }}
                                            </small>
                                        @endif

                                        <span class="fz-read-link">
                                            CONSULTER LE NUMÉRO
                                            <i class="bi bi-arrow-right"></i>
                                        </span>
                                    </div>

                                </a>
                            </div>
                        @endforeach

                    </div>
                @else
                    <div class="fz-empty-state">
                        <i class="bi bi-journal-x"></i>
                        <h3>LES NUMÉROS ARRIVENT.</h3>
                        <p>Aucune édition n'est actuellement disponible.</p>
                    </div>
                @endif

            </div>
        </section>

        <section class="fz-show-footer">
            <div class="container">
                <p>LES PUBLICATIONS INDÉPENDANTES ONT LEUR PLACE.</p>
                <a href="{{ route('fanzines') }}">
                    RETOURNER AU KIOSQUE
                    <i class="bi bi-arrow-up-right"></i>
                </a>
            </div>
        </section>

    </main>

    <style>
        .fz-show-page {
            background: #f3eddf;
            color: #171717;
        }

        .fz-back-link {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            color: var(--ind-red);
            text-decoration: none;
            font-size: .78rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .08em;
        }

        .fz-show-hero {
            padding: 75px 0 95px;
            background: #171717;
            color: #fff9f0;
        }

        .fz-show-cover {
            position: relative;
            max-width: 430px;
            margin: auto;
            aspect-ratio: 3 / 4;
            background: #302c27;
            box-shadow: 18px 18px 0 #a52d2d;
            transform: rotate(-2deg);
        }

        .fz-show-cover img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .fz-show-cover-placeholder,
        .fz-issue-placeholder {
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 25px;
            text-align: center;
            background: #a52d2d;
            color: white;
            font-family: 'Anton', sans-serif;
            text-transform: uppercase;
        }

        .fz-show-cover-placeholder span {
            font-size: 1rem;
            letter-spacing: .2em;
        }

        .fz-show-cover-placeholder strong {
            font-size: clamp(2rem, 5vw, 4rem);
            line-height: .95;
        }

        .fz-featured-label,
        .fz-free-label {
            position: absolute;
            top: 15px;
            left: 15px;
            background: #e9c46a;
            color: #171717;
            padding: 8px 12px;
            font-size: .65rem;
            font-weight: 900;
            letter-spacing: .1em;
        }

        .fz-eyebrow {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #f47b45;
            font-size: .7rem;
            font-weight: 900;
            letter-spacing: .16em;
        }

        .fz-eyebrow span {
            width: 25px;
            height: 3px;
            background: #f47b45;
        }

        .fz-show-intro h1 {
            margin: 20px 0 10px;
            font-family: 'Anton', sans-serif;
            font-size: clamp(3.5rem, 8vw, 7rem);
            line-height: .92;
            text-transform: uppercase;
            overflow-wrap: anywhere;
        }

        .fz-show-subtitle {
            color: #f47b45;
            font-size: 1.2rem;
            font-weight: 700;
        }

        .fz-show-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 12px 22px;
            margin: 30px 0;
            color: #c9c1b5;
            font-size: .8rem;
        }

        .fz-show-meta span {
            display: inline-flex;
            align-items: center;
            gap: 7px;
        }

        .fz-show-description {
            max-width: 650px;
            color: #e0d9ce;
            font-size: 1rem;
            line-height: 1.9;
        }

        .fz-show-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 35px;
        }

        .fz-button {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            padding: 15px 20px;
            font-size: .72rem;
            font-weight: 900;
            letter-spacing: .08em;
            text-decoration: none;
            transition: .2s ease;
        }

        .fz-button:hover {
            transform: translateY(-3px);
        }

        .fz-button-light {
            background: #f3eddf;
            color: #171717;
        }

        .fz-button-red {
            background: #a52d2d;
            color: white;
        }

        .fz-show-count {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-top: 45px;
            padding-top: 20px;
            border-top: 1px solid #49433b;
        }

        .fz-show-count strong {
            color: #f47b45;
            font-family: 'Anton', sans-serif;
            font-size: 2.5rem;
        }

        .fz-show-count span {
            color: #c9c1b5;
            font-size: .68rem;
            font-weight: 800;
            letter-spacing: .12em;
        }

        .fz-show-issues {
            padding: 85px 0;
        }

        .fz-section-heading {
            display: flex;
            align-items: end;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 40px;
        }

        .fz-section-heading h2 {
            margin: 10px 0 0;
            font-family: 'Anton', sans-serif;
            font-size: clamp(2.5rem, 6vw, 4.5rem);
        }

        .fz-section-heading h2 span {
            color: #a52d2d;
        }

        .fz-section-count {
            font-size: .7rem;
            font-weight: 900;
            letter-spacing: .1em;
        }

        .fz-issue-card {
            display: block;
            height: 100%;
            color: #171717;
            text-decoration: none;
        }

        .fz-issue-card-cover {
            position: relative;
            aspect-ratio: 3 / 4;
            overflow: hidden;
            background: #d9d0c1;
        }

        .fz-issue-card-cover img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .4s ease;
        }

        .fz-issue-card:hover img {
            transform: scale(1.06);
        }

        .fz-issue-card-cover .fz-free-label {
            top: 12px;
            left: 12px;
        }

        .fz-issue-open {
            position: absolute;
            right: 12px;
            bottom: 12px;
            width: 42px;
            height: 42px;
            display: grid;
            place-items: center;
            background: #a52d2d;
            color: white;
            font-size: 1.2rem;
        }

        .fz-issue-card-info {
            padding: 18px 0;
            border-bottom: 2px solid #171717;
        }

        .fz-issue-card-info>span:first-child {
            color: #a52d2d;
            font-size: .67rem;
            font-weight: 900;
            letter-spacing: .1em;
        }

        .fz-issue-card-info h3 {
            margin: 8px 0;
            font-family: 'Anton', sans-serif;
            font-size: 1.5rem;
            text-transform: uppercase;
        }

        .fz-issue-card-info small {
            color: #777064;
        }

        .fz-read-link {
            display: flex;
            justify-content: space-between;
            margin-top: 18px;
            font-size: .65rem;
            font-weight: 900;
            letter-spacing: .08em;
        }

        .fz-empty-state {
            padding: 70px 20px;
            text-align: center;
            background: #e8dfcf;
        }

        .fz-empty-state i {
            font-size: 2.5rem;
            color: #a52d2d;
        }

        .fz-empty-state h3 {
            margin-top: 15px;
            font-family: 'Anton', sans-serif;
            font-size: 2rem;
        }

        .fz-show-footer {
            padding: 45px 0;
            background: #a52d2d;
            color: white;
        }

        .fz-show-footer .container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }

        .fz-show-footer p {
            margin: 0;
            font-family: 'Anton', sans-serif;
            font-size: 1.5rem;
        }

        .fz-show-footer a {
            color: white;
            font-size: .72rem;
            font-weight: 900;
            text-decoration: none;
        }

        @media (max-width: 767px) {
            .fz-show-hero {
                padding: 50px 0 65px;
            }

            .fz-show-cover {
                max-width: 290px;
            }

            .fz-show-intro {
                margin-top: 20px;
            }

            .fz-show-footer .container {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>

</x-app-layout>
