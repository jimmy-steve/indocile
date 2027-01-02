<x-app-layout>

    <x-slot name="header">
        <div class="ind-agenda-header container">
            <div>
                <span class="ind-agenda-kicker">INDOCILE / CE QUI SE PASSE</span>
                <h1>L'AGENDA<span>.</span></h1>
                <p>
                    Les rendez-vous culturels indépendants.
                    Concerts, spectacles, festivals, rencontres et autres
                    occasions de sortir des rangs.
                </p>
            </div>

            <div class="ind-agenda-header-number">
                <span>01</span>
                <small>AGENDA CULTUREL</small>
            </div>
        </div>
    </x-slot>

    <main class="ind-agenda-page">

        {{-- INTRODUCTION --}}
        <section class="ind-agenda-intro container">
            <div>
                <span class="ind-agenda-kicker">SORTIR / DÉCOUVRIR / PARTICIPER</span>
                <h2>La culture<br>est en mouvement.</h2>
            </div>

            <p>
                Découvre les événements qui font vibrer la scène culturelle
                indépendante. Des petites salles aux grands rendez-vous,
                il y a toujours quelque chose à découvrir.
            </p>
        </section>

        {{-- ÉVÉNEMENTS À L'AFFICHE --}}
        @if ($featuredEvents->isNotEmpty() && $period !== 'past' && !$search && !$category)

            <section class="ind-agenda-featured container">

                <div class="ind-agenda-section-heading">
                    <div>
                        <span class="ind-agenda-kicker">À NE PAS MANQUER</span>
                        <h2>À L'AFFICHE<span>.</span></h2>
                    </div>

                    <span class="ind-agenda-section-index">SÉLECTION INDOCILE</span>
                </div>

                <div class="row g-4">

                    @foreach ($featuredEvents as $event)
                        <div class="col-md-4">

                            <a href="{{ route('agenda.show', $event->slug) }}" class="ind-event-featured-card">

                                <div class="ind-event-featured-image">

                                    @if ($event->poster)
                                        <img src="{{ \Illuminate\Support\Facades\Storage::url($event->poster) }}"
                                            alt="{{ $event->name }}">
                                    @elseif ($event->cover_image)
                                        <img src="{{ \Illuminate\Support\Facades\Storage::url($event->cover_image) }}"
                                            alt="{{ $event->cover_image_alt ?: $event->name }}">
                                    @else
                                        <div class="ind-event-no-image">
                                            <i class="bi bi-calendar-event"></i>
                                            <span>INDOCILE / AGENDA</span>
                                        </div>
                                    @endif

                                    <span class="ind-event-featured-label">
                                        <i class="bi bi-star-fill"></i>
                                        À L'AFFICHE
                                    </span>
                                </div>

                                <div class="ind-event-featured-content">

                                    <span class="ind-event-date">
                                        {{ $event->starts_at?->translatedFormat('d F Y') }}
                                    </span>

                                    <h3>{{ $event->name }}</h3>

                                    @if ($event->subtitle)
                                        <p>{{ $event->subtitle }}</p>
                                    @endif

                                    <div class="ind-event-location">
                                        <i class="bi bi-geo-alt"></i>
                                        {{ $event->city ?: $event->location_name }}
                                    </div>

                                    <span class="ind-event-discover">
                                        DÉCOUVRIR L'ÉVÉNEMENT
                                        <i class="bi bi-arrow-up-right"></i>
                                    </span>

                                </div>
                            </a>

                        </div>
                    @endforeach

                </div>
            </section>

        @endif

        {{-- RÉPERTOIRE --}}
        <section class="ind-agenda-listing container">

            <div class="ind-agenda-section-heading">
                <div>
                    <span class="ind-agenda-kicker">LE CALENDRIER INDÉPENDANT</span>
                    <h2>LES RENDEZ-VOUS<span>.</span></h2>
                </div>

                <span class="ind-agenda-section-index">
                    {{ $events->total() }} ÉVÉNEMENT(S)
                </span>
            </div>

            {{-- FILTRES --}}
            <form method="GET" action="{{ route('agenda.index') }}" class="ind-agenda-filters">

                <div class="ind-agenda-search">
                    <i class="bi bi-search"></i>

                    <input type="search" name="search" value="{{ $search }}"
                        placeholder="Rechercher un événement, un lieu...">
                </div>

                <select name="period" aria-label="Période">
                    <option value="upcoming" @selected($period === 'upcoming')>
                        À venir
                    </option>
                    <option value="week" @selected($period === 'week')>
                        Cette semaine
                    </option>
                    <option value="month" @selected($period === 'month')>
                        Ce mois-ci
                    </option>
                    <option value="past" @selected($period === 'past')>
                        Archives
                    </option>
                </select>

                <select name="category" aria-label="Catégorie">
                    <option value="">Toutes les catégories</option>

                    @foreach ($categories as $eventCategory)
                        <option value="{{ $eventCategory->slug }}" @selected($category === $eventCategory->slug)>
                            {{ $eventCategory->name }}
                        </option>
                    @endforeach
                </select>

                <button type="submit">
                    FILTRER <i class="bi bi-arrow-right"></i>
                </button>

                @if ($search || $category || $period !== 'upcoming')
                    <a href="{{ route('agenda.index') }}" class="ind-agenda-reset">
                        Réinitialiser
                    </a>
                @endif

            </form>

            {{-- LISTE DES ÉVÉNEMENTS --}}
            @forelse ($events as $event)

                <article class="ind-event-list-card">

                    <a href="{{ route('agenda.show', $event->slug) }}" class="ind-event-list-image">

                        @if ($event->poster)
                            <img src="{{ \Illuminate\Support\Facades\Storage::url($event->poster) }}"
                                alt="{{ $event->name }}">
                        @elseif ($event->cover_image)
                            <img src="{{ \Illuminate\Support\Facades\Storage::url($event->cover_image) }}"
                                alt="{{ $event->cover_image_alt ?: $event->name }}">
                        @else
                            <div class="ind-event-no-image">
                                <i class="bi bi-calendar-event"></i>
                            </div>
                        @endif

                    </a>

                    <div class="ind-event-list-date">
                        <strong>{{ $event->starts_at?->format('d') }}</strong>
                        <span>{{ $event->starts_at?->translatedFormat('M Y') }}</span>
                    </div>

                    <div class="ind-event-list-content">

                        <div class="ind-event-categories">
                            @foreach ($event->categories as $eventCategory)
                                <span>{{ $eventCategory->name }}</span>
                            @endforeach
                        </div>

                        <h3>
                            <a href="{{ route('agenda.show', $event->slug) }}">
                                {{ $event->name }}
                            </a>
                        </h3>

                        @if ($event->subtitle)
                            <p>{{ $event->subtitle }}</p>
                        @elseif ($event->description)
                            <p>{{ \Illuminate\Support\Str::limit(strip_tags($event->description), 150) }}</p>
                        @endif

                        <div class="ind-event-list-meta">
                            <span>
                                <i class="bi bi-geo-alt"></i>
                                {{ $event->location_name }}
                                @if ($event->city)
                                    · {{ $event->city }}
                                @endif
                            </span>

                            <span>
                                <i class="bi bi-clock"></i>
                                @if ($event->is_all_day)
                                    Toute la journée
                                @else
                                    {{ $event->starts_at?->format('H\hi') }}
                                @endif
                            </span>
                        </div>

                    </div>

                    <a href="{{ route('agenda.show', $event->slug) }}" class="ind-event-list-arrow"
                        aria-label="Voir {{ $event->name }}">
                        <i class="bi bi-arrow-up-right"></i>
                    </a>

                </article>

            @empty

                <div class="ind-agenda-empty">

                    <i class="bi bi-calendar2-x"></i>

                    <span class="ind-agenda-kicker">AUCUN RENDEZ-VOUS TROUVÉ</span>

                    <h3>
                        @if ($period === 'past')
                            Pas encore d'archives.
                        @else
                            Rien à l'horizon pour le moment.
                        @endif
                    </h3>

                    <p>
                        Aucun événement ne correspond à ta recherche.
                        Reviens bientôt, la scène est toujours en mouvement.
                    </p>

                    <a href="{{ route('agenda.index') }}">
                        RETOUR À L'AGENDA
                    </a>

                </div>

            @endforelse

            {{-- PAGINATION --}}
            @if ($events->hasPages())
                <div class="ind-agenda-pagination">
                    {{ $events->links() }}
                </div>
            @endif

        </section>

    </main>

</x-app-layout>
