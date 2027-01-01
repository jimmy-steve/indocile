<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <div class="text-danger small fw-bold">INDOCILE / RÉPERTOIRE INDÉPENDANT</div>
                <h1 class="h2 fw-bold mb-0">FICHE CULTURELLE<span class="text-danger">.</span></h1>
                <p class="text-muted mb-0">Consultation d'une ressource du répertoire.</p>
            </div>

            <div class="d-flex gap-2">
                <a href="{{ route('admin.directory-entries.index') }}" class="btn btn-outline-dark">
                    <i class="bi bi-arrow-left me-1"></i> RETOUR
                </a>
                <a href="{{ route('admin.directory-entries.edit', $entry) }}" class="btn btn-danger fw-bold">
                    <i class="bi bi-pencil me-1"></i> MODIFIER
                </a>
            </div>
        </div>
    </x-slot>

    @php
        // Médias associés depuis la médiathèque.
        $coverMedia = $entry->media->firstWhere('pivot.collection_name', 'cover');
        $logoMedia = $entry->media->firstWhere('pivot.collection_name', 'logo');

        // Priorité aux médias de la médiathèque.
        $coverUrl = $coverMedia?->url;
        $logoUrl = $logoMedia?->url;

        // Anciennes images : solution de repli.
        $legacyCoverUrl = $entry->cover_image ? asset('storage/' . $entry->cover_image) : null;

        $legacyLogoUrl = $entry->logo ? asset('storage/' . $entry->logo) : null;

        $coverAlt =
            $coverMedia?->pivot?->alt_text_override ?:
            $coverMedia?->alt_text ?:
            $entry->cover_image_alt ?:
            $entry->name;

        $logoAlt = $logoMedia?->pivot?->alt_text_override ?: $logoMedia?->alt_text ?: $entry->name;
    @endphp

    <div class="py-4">
        <div class="container-fluid">

            {{-- IMAGE DE COUVERTURE --}}
            @if ($coverUrl || $legacyCoverUrl)
                <div class="mb-4">
                    <img src="{{ $coverUrl ?: $legacyCoverUrl }}" alt="{{ $coverAlt }}" class="w-100 rounded"
                        style="max-height: 360px; object-fit: cover;">
                </div>
            @endif

            <div class="row g-4">
                <div class="col-lg-8">

                    {{-- FICHE PRINCIPALE --}}
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-body p-4">

                            <div class="d-flex align-items-center gap-3 mb-4">

                                {{-- LOGO --}}
                                @if ($logoUrl || $legacyLogoUrl)
                                    <img src="{{ $logoUrl ?: $legacyLogoUrl }}" alt="{{ $logoAlt }}"
                                        class="rounded border bg-white"
                                        style="width: 90px; height: 90px; object-fit: contain; padding: 5px;">
                                @endif

                                <div>
                                    <h2 class="h3 fw-bold mb-1">{{ $entry->name }}</h2>

                                    @if ($entry->subtitle)
                                        <p class="text-muted mb-0">{{ $entry->subtitle }}</p>
                                    @endif
                                </div>
                            </div>

                            <div class="d-flex flex-wrap gap-2 mb-4">
                                @foreach ($entry->categories as $category)
                                    <span class="badge bg-light text-dark border">
                                        {{ $category->name }}
                                    </span>
                                @endforeach

                                @if ($entry->is_featured)
                                    <span class="badge bg-warning text-dark">
                                        <i class="bi bi-star-fill me-1"></i> À LA UNE
                                    </span>
                                @endif
                            </div>

                            <h5 class="fw-bold">PRÉSENTATION</h5>

                            <div class="text-secondary" style="white-space: pre-line;">
                                {{ $entry->description ?: 'Aucune présentation disponible.' }}
                            </div>
                        </div>
                    </div>

                    {{-- PRÉSENCE EN LIGNE --}}
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-dark text-white fw-bold">
                            PRÉSENCE EN LIGNE
                        </div>

                        <div class="card-body">
                            @if ($entry->website)
                                <p>
                                    <i class="bi bi-globe me-2"></i>
                                    <a href="{{ $entry->website }}" target="_blank" rel="noopener noreferrer">
                                        {{ $entry->website }}
                                    </a>
                                </p>
                            @endif

                            @if ($entry->email)
                                <p>
                                    <i class="bi bi-envelope me-2"></i>
                                    <a href="mailto:{{ $entry->email }}">
                                        {{ $entry->email }}
                                    </a>
                                </p>
                            @endif

                            @if ($entry->phone)
                                <p>
                                    <i class="bi bi-telephone me-2"></i>
                                    {{ $entry->phone }}
                                </p>
                            @endif

                            @forelse (($entry->social_links ?? []) as $network => $url)
                                @if ($url)
                                    <p class="mb-2">
                                        <i class="bi bi-link-45deg me-2"></i>
                                        <a href="{{ $url }}" target="_blank" rel="noopener noreferrer">
                                            {{ ucfirst($network) }}
                                        </a>
                                    </p>
                                @endif
                            @empty
                                @if (!$entry->website && !$entry->email && !$entry->phone)
                                    <p class="text-muted mb-0">
                                        Aucune coordonnée en ligne.
                                    </p>
                                @endif
                            @endforelse
                        </div>
                    </div>
                </div>

                {{-- COLONNE LATÉRALE --}}
                <div class="col-lg-4">

                    {{-- INFORMATIONS --}}
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-dark text-white fw-bold">
                            INFORMATIONS
                        </div>

                        <div class="card-body">
                            <p>
                                <strong>Statut :</strong>

                                @if ($entry->status === 'published')
                                    <span class="badge bg-success">Publié</span>
                                @elseif ($entry->status === 'draft')
                                    <span class="badge bg-secondary">Brouillon</span>
                                @else
                                    <span class="badge bg-dark">Archivé</span>
                                @endif
                            </p>

                            <p><strong>Ville :</strong> {{ $entry->city ?: '—' }}</p>
                            <p><strong>Région :</strong> {{ $entry->region ?: '—' }}</p>
                            <p><strong>Pays :</strong> {{ $entry->country ?: '—' }}</p>
                            <p><strong>Adresse :</strong> {{ $entry->address ?: '—' }}</p>
                            <p><strong>Vues :</strong> {{ number_format($entry->views_count, 0, ',', ' ') }}</p>
                            <p><strong>Créée le :</strong> {{ $entry->created_at?->format('d/m/Y') }}</p>

                            <p class="mb-0">
                                <strong>Publication :</strong>
                                {{ $entry->published_at?->format('d/m/Y H:i') ?? 'Non publiée' }}
                            </p>
                        </div>
                    </div>

                    {{-- CONTRIBUTION --}}
                    @if ($entry->author)
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-dark text-white fw-bold">
                                CONTRIBUTION
                            </div>

                            <div class="card-body">
                                <i class="bi bi-person-circle me-2"></i>
                                {{ $entry->author->name }}
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
