<x-app-layout>

    <x-slot name="header">
        <div class="ind-agenda-header container ind-agenda-detail-header">
            <div>
                <span class="ind-agenda-kicker">
                    INDOCILE / AGENDA / ÉVÉNEMENT
                </span>

                <h1>LE RENDEZ-VOUS<span>.</span></h1>
            </div>

            <a href="{{ route('agenda.index') }}" class="ind-agenda-back">
                <i class="bi bi-arrow-left"></i>
                RETOUR À L'AGENDA
            </a>
        </div>
    </x-slot>

    <main class="ind-agenda-page ind-event-detail-page">

        <section class="container">

            <div class="ind-event-detail-top">

                <div class="ind-event-detail-main">

                    <div class="ind-event-detail-categories">
                        @foreach ($event->categories as $eventCategory)
                            <span>{{ $eventCategory->name }}</span>
                        @endforeach

                        @if ($event->is_featured)
                            <span class="is-featured">
                                <i class="bi bi-star-fill"></i>
                                À L'AFFICHE
                            </span>
                        @endif
                    </div>

                    <h1>{{ $event->name }}</h1>

                    @if ($event->subtitle)
                        <p class="ind-event-detail-subtitle">
                            {{ $event->subtitle }}
                        </p>
                    @endif

                    <div class="ind-event-detail-meta">
                        <span>
                            <i class="bi bi-calendar-event"></i>
                            {{ $event->starts_at?->translatedFormat('l d F Y') }}
                        </span>

                        <span>
                            <i class="bi bi-clock"></i>
                            @if ($event->is_all_day)
                                Toute la journée
                            @else
                                {{ $event->starts_at?->format('H\hi') }}

                                @if ($event->ends_at)
                                    — {{ $event->ends_at->format('H\hi') }}
                                @endif
                            @endif
                        </span>

                        <span>
                            <i class="bi bi-geo-alt"></i>
                            {{ $event->location_name }}
                        </span>
                    </div>

                </div>

                <div class="ind-event-detail-number">
                    <span>IND</span>
                    <strong>EVENT</strong>
                    <small>#{{ str_pad($event->id, 4, '0', STR_PAD_LEFT) }}</small>
                </div>

            </div>

            {{-- VISUEL PRINCIPAL --}}
            <div class="ind-event-detail-visual">

                @if ($event->cover_image)
                    <img src="{{ \Illuminate\Support\Facades\Storage::url($event->cover_image) }}"
                        alt="{{ $event->cover_image_alt ?: $event->name }}">
                @elseif ($event->poster)
                    <img src="{{ \Illuminate\Support\Facades\Storage::url($event->poster) }}"
                        alt="{{ $event->name }}">
                @else
                    <div class="ind-event-no-image">
                        <i class="bi bi-calendar-event"></i>
                        <span>INDOCILE / AGENDA</span>
                    </div>
                @endif

            </div>

            <div class="row g-5 ind-event-detail-layout">

                {{-- CONTENU --}}
                <div class="col-lg-8">

                    <section class="ind-event-description">

                        <span class="ind-agenda-kicker">À PROPOS DE L'ÉVÉNEMENT</span>

                        <h2>CE QUI T'ATTEND<span>.</span></h2>

                        @if ($event->description)
                            <div class="ind-event-description-text">
                                {!! nl2br(e($event->description)) !!}
                            </div>
                        @else
                            <p>
                                Les détails de cet événement seront annoncés prochainement.
                            </p>
                        @endif

                    </section>

                    {{-- ARTISTES --}}
                    @if ($event->artists->isNotEmpty())

                        <section class="ind-event-artists">

                            <span class="ind-agenda-kicker">SUR SCÈNE / À LA RENCONTRE</span>

                            <h2>LES ARTISTES<span>.</span></h2>

                            <div class="ind-event-artists-list">

                                @foreach ($event->artists as $artist)
                                    <a href="{{ route('artistes.show', $artist->slug) }}" class="ind-event-artist">

                                        <span>
                                            {{ $artist->name }}
                                        </span>

                                        @if ($artist->pivot?->role)
                                            <small>{{ $artist->pivot->role }}</small>
                                        @endif

                                        <i class="bi bi-arrow-up-right"></i>

                                    </a>
                                @endforeach

                            </div>

                        </section>

                    @endif

                </div>

                {{-- INFORMATIONS PRATIQUES --}}
                <aside class="col-lg-4">

                    <div class="ind-event-info-card">

                        <span class="ind-agenda-kicker">LES INFOS PRATIQUES</span>

                        <h2>ON SE RETROUVE OÙ<span>?</span></h2>

                        <div class="ind-event-info-item">
                            <i class="bi bi-calendar3"></i>
                            <div>
                                <small>DATE</small>
                                <strong>
                                    {{ $event->starts_at?->translatedFormat('d F Y') }}
                                </strong>

                                @if ($event->ends_at)
                                    <span>
                                        Jusqu'au {{ $event->ends_at->translatedFormat('d F Y') }}
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="ind-event-info-item">
                            <i class="bi bi-geo-alt"></i>
                            <div>
                                <small>LIEU</small>
                                <strong>{{ $event->location_name }}</strong>

                                @if ($event->venue_address)
                                    <span>{{ $event->venue_address }}</span>
                                @endif

                                @if ($event->city)
                                    <span>
                                        {{ $event->city }}
                                        @if ($event->region)
                                            , {{ $event->region }}
                                        @endif
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="ind-event-info-item">
                            <i class="bi bi-ticket-perforated"></i>
                            <div>
                                <small>ADMISSION</small>

                                @if ($event->admission_type === 'free')
                                    <strong>Gratuit</strong>
                                @elseif ($event->admission_type === 'donation')
                                    <strong>Contribution volontaire</strong>
                                @elseif ($event->admission_type === 'paid')
                                    <strong>
                                        @if ($event->price !== null)
                                            {{ number_format((float) $event->price, 2, ',', ' ') }}
                                            {{ $event->currency ?: 'CAD' }}
                                        @else
                                            Payant
                                        @endif
                                    </strong>
                                @else
                                    <strong>À confirmer</strong>
                                @endif
                            </div>
                        </div>

                        @if ($event->ticket_url)
                            <a href="{{ $event->ticket_url }}" target="_blank" rel="noopener noreferrer"
                                class="ind-event-ticket-button">
                                BILLETS / RÉSERVATION
                                <i class="bi bi-arrow-up-right"></i>
                            </a>
                        @elseif ($event->website)
                            <a href="{{ $event->website }}" target="_blank" rel="noopener noreferrer"
                                class="ind-event-ticket-button">
                                SITE DE L'ÉVÉNEMENT
                                <i class="bi bi-arrow-up-right"></i>
                            </a>
                        @endif

                    </div>

                </aside>

            </div>

        </section>

        {{-- AUTRES ÉVÉNEMENTS --}}
        @if ($relatedEvents->isNotEmpty())

            <section class="ind-agenda-related">

                <div class="container">

                    <div class="ind-agenda-section-heading">
                        <div>
                            <span class="ind-agenda-kicker">POUR LA SUITE</span>
                            <h2>AUSSI À DÉCOUVRIR<span>.</span></h2>
                        </div>

                        <a href="{{ route('agenda.index') }}">
                            TOUT L'AGENDA
                            <i class="bi bi-arrow-up-right"></i>
                        </a>
                    </div>

                    <div class="row g-4">

                        @foreach ($relatedEvents as $relatedEvent)
                            <div class="col-md-4">

                                <a href="{{ route('agenda.show', $relatedEvent->slug) }}"
                                    class="ind-event-related-card">

                                    <div class="ind-event-related-image">

                                        @if ($relatedEvent->poster)
                                            <img src="{{ \Illuminate\Support\Facades\Storage::url($relatedEvent->poster) }}"
                                                alt="{{ $relatedEvent->name }}">
                                        @elseif ($relatedEvent->cover_image)
                                            <img src="{{ \Illuminate\Support\Facades\Storage::url($relatedEvent->cover_image) }}"
                                                alt="{{ $relatedEvent->cover_image_alt ?: $relatedEvent->name }}">
                                        @else
                                            <div class="ind-event-no-image">
                                                <i class="bi bi-calendar-event"></i>
                                            </div>
                                        @endif

                                    </div>

                                    <span>
                                        {{ $relatedEvent->starts_at?->translatedFormat('d F Y') }}
                                    </span>

                                    <h3>{{ $relatedEvent->name }}</h3>

                                    <small>
                                        {{ $relatedEvent->city ?: $relatedEvent->location_name }}
                                    </small>

                                </a>

                            </div>
                        @endforeach

                    </div>

                </div>

            </section>

        @endif

    </main>

</x-app-layout>
