<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <div class="text-danger small fw-bold">INDOCILE / AGENDA CULTUREL</div>
                <h1 class="h2 fw-bold mb-0">
                    FICHE ÉVÉNEMENT<span class="text-danger">.</span>
                </h1>
                <p class="text-muted mb-0">{{ $event->name }}</p>
            </div>

            <div class="d-flex gap-2">
                <a href="{{ route('admin.events.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i> RETOUR
                </a>

                <a href="{{ route('admin.events.edit', $event) }}" class="btn btn-danger fw-bold">
                    <i class="bi bi-pencil me-1"></i> MODIFIER
                </a>
            </div>
        </div>
    </x-slot>

    <div class="container-fluid py-4">

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="row g-4">

            <div class="col-lg-8">
                <div class="card border-0 shadow-sm mb-4">
                    @if ($event->cover_image)
                        <img src="{{ Storage::disk('public')->url($event->cover_image) }}" class="card-img-top"
                            style="max-height:360px;object-fit:cover;" alt="{{ $event->cover_image_alt }}">
                    @elseif($event->poster)
                        <img src="{{ Storage::disk('public')->url($event->poster) }}" class="card-img-top"
                            style="max-height:360px;object-fit:contain;background:#eee;"
                            alt="Affiche de {{ $event->name }}">
                    @endif

                    <div class="card-body p-4">
                        <div class="d-flex flex-wrap gap-2 mb-3">
                            @php
                                $statusColors = [
                                    'draft' => 'secondary',
                                    'published' => 'success',
                                    'cancelled' => 'danger',
                                    'archived' => 'dark',
                                ];
                            @endphp

                            <span class="badge bg-{{ $statusColors[$event->status] ?? 'secondary' }}">
                                {{ $event->status_label }}
                            </span>

                            @if ($event->is_featured)
                                <span class="badge bg-danger">
                                    <i class="bi bi-star-fill me-1"></i>À LA UNE
                                </span>
                            @endif
                        </div>

                        <h2 class="fw-bold">{{ $event->name }}</h2>

                        @if ($event->subtitle)
                            <p class="lead text-muted">{{ $event->subtitle }}</p>
                        @endif

                        <hr>

                        <div class="mb-4">
                            {!! nl2br(e($event->description)) !!}
                        </div>

                        <h5 class="fw-bold">Catégories</h5>
                        <div class="d-flex flex-wrap gap-2 mb-4">
                            @forelse($event->categories as $category)
                                <span class="badge bg-light text-dark border">
                                    {{ $category->name }}
                                </span>
                            @empty
                                <span class="text-muted">Aucune catégorie associée.</span>
                            @endforelse
                        </div>

                        <h5 class="fw-bold">Artistes et groupes</h5>
                        <div class="d-flex flex-wrap gap-2">
                            @forelse($event->artists as $artist)
                                <span class="badge bg-dark">{{ $artist->name }}</span>
                            @empty
                                <span class="text-muted">Aucun artiste associé.</span>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">

                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3">
                        <strong><i class="bi bi-calendar-event text-danger me-2"></i>HORAIRE</strong>
                    </div>

                    <div class="card-body">
                        <div class="mb-3">
                            <div class="small text-muted fw-bold">DÉBUT</div>
                            <div class="fw-bold">
                                {{ $event->starts_at->timezone($event->timezone)->translatedFormat('l d F Y') }}
                            </div>
                            @unless ($event->is_all_day)
                                <div>
                                    {{ $event->starts_at->timezone($event->timezone)->format('H:i') }}
                                </div>
                            @else
                                <div class="text-muted">Toute la journée</div>
                            @endunless
                        </div>

                        @if ($event->ends_at)
                            <div>
                                <div class="small text-muted fw-bold">FIN</div>
                                <div>
                                    {{ $event->ends_at->timezone($event->timezone)->translatedFormat('l d F Y') }}
                                </div>
                                @unless ($event->is_all_day)
                                    <div>{{ $event->ends_at->timezone($event->timezone)->format('H:i') }}</div>
                                @endunless
                            </div>
                        @endif
                    </div>
                </div>

                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3">
                        <strong><i class="bi bi-geo-alt text-danger me-2"></i>LOCALISATION</strong>
                    </div>

                    <div class="card-body">
                        <h5 class="fw-bold">{{ $event->location_name }}</h5>

                        @if ($event->venue_address)
                            <p class="mb-1">{{ $event->venue_address }}</p>
                        @endif

                        @if ($event->city)
                            <p class="text-muted mb-0">
                                {{ $event->city }}, {{ $event->region }}
                            </p>
                        @endif

                        @if ($event->venue)
                            <hr>
                            <a href="{{ route('admin.directory-entries.show', $event->venue) }}" class="small">
                                Voir la fiche du répertoire
                                <i class="bi bi-arrow-up-right"></i>
                            </a>
                        @endif
                    </div>
                </div>

                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3">
                        <strong><i class="bi bi-ticket-perforated text-danger me-2"></i>ADMISSION</strong>
                    </div>

                    <div class="card-body">
                        @if ($event->admission_type === 'free')
                            <h4 class="fw-bold text-success">Gratuit</h4>
                        @elseif($event->admission_type === 'paid')
                            <h4 class="fw-bold">
                                {{ $event->price !== null ? number_format((float) $event->price, 2, ',', ' ') . ' $ ' . $event->currency : 'Prix à confirmer' }}
                            </h4>
                        @else
                            <h4 class="fw-bold">Contribution volontaire</h4>
                        @endif

                        @if ($event->ticket_url)
                            <a href="{{ $event->ticket_url }}" target="_blank" rel="noopener"
                                class="btn btn-outline-danger w-100 mb-2">
                                Voir la billetterie <i class="bi bi-box-arrow-up-right"></i>
                            </a>
                        @endif

                        @if ($event->website)
                            <a href="{{ $event->website }}" target="_blank" rel="noopener"
                                class="btn btn-outline-dark w-100">
                                Site Web <i class="bi bi-box-arrow-up-right"></i>
                            </a>
                        @endif
                    </div>
                </div>

                <div class="card border-0 shadow-sm">
                    <div class="card-body small text-muted">
                        <div>Créé par : {{ $event->author?->name ?? 'Utilisateur inconnu' }}</div>
                        <div>Créé le : {{ $event->created_at?->format('d/m/Y') }}</div>
                        <div>Vues : {{ $event->views_count }}</div>
                        <div>Fuseau : {{ $event->timezone }}</div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
