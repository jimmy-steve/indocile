<x-app-layout>
    <x-slot name="header">
        <div class="media-header">
            <div>
                <span class="media-kicker">INDOCILE / CENTRE DE RESSOURCES</span>
                <h1 class="media-page-title">
                    MÉDIATHÈQUE<span>.</span>
                </h1>
                <p class="media-header-description">
                    Toutes les images, vidéos, pistes audio et ressources de ton univers culturel.
                </p>
            </div>

            <a href="{{ route('admin.media.create') }}" class="btn media-primary-btn">
                <i class="bi bi-cloud-arrow-up me-2"></i>
                IMPORTER DES MÉDIAS
            </a>
        </div>
    </x-slot>

    <div class="container-fluid media-dashboard py-4">

        {{-- Navigation --}}
        <div class="media-toolbar mb-4">
            <div class="media-toolbar-label">
                <span class="media-live-dot"></span>
                BIBLIOTHÈQUE NUMÉRIQUE
            </div>

            <div class="media-toolbar-actions">
                <span class="text-muted small">
                    {{ $medias->total() }} fichier(s) au total
                </span>
            </div>
        </div>

        {{-- Statistiques --}}
        <div class="row g-3 mb-4">
            <div class="col-6 col-xl-2">
                <div class="media-stat-card media-stat-main">
                    <span class="media-stat-label">TOUS LES MÉDIAS</span>
                    <strong>{{ $stats['total'] }}</strong>
                    <i class="bi bi-collection"></i>
                </div>
            </div>

            <div class="col-6 col-xl-2">
                <div class="media-stat-card">
                    <span class="media-stat-label">IMAGES</span>
                    <strong>{{ $stats['images'] }}</strong>
                    <i class="bi bi-image"></i>
                </div>
            </div>

            <div class="col-6 col-xl-2">
                <div class="media-stat-card">
                    <span class="media-stat-label">VIDÉOS</span>
                    <strong>{{ $stats['videos'] }}</strong>
                    <i class="bi bi-camera-video"></i>
                </div>
            </div>

            <div class="col-6 col-xl-2">
                <div class="media-stat-card">
                    <span class="media-stat-label">AUDIO</span>
                    <strong>{{ $stats['audios'] }}</strong>
                    <i class="bi bi-music-note-beamed"></i>
                </div>
            </div>

            <div class="col-6 col-xl-2">
                <div class="media-stat-card">
                    <span class="media-stat-label">DOCUMENTS</span>
                    <strong>{{ $stats['documents'] }}</strong>
                    <i class="bi bi-file-earmark-text"></i>
                </div>
            </div>

            <div class="col-6 col-xl-2">
                <div class="media-stat-card media-stat-muted">
                    <span class="media-stat-label">ARCHIVÉS</span>
                    <strong>{{ $stats['archived'] }}</strong>
                    <i class="bi bi-archive"></i>
                </div>
            </div>
        </div>

        {{-- Introduction --}}
        <div class="media-intro-panel mb-4">
            <div class="media-intro-mark">M/</div>
            <div>
                <span class="media-kicker">TON CONTENU. TON UNIVERS.</span>
                <h2>Un seul endroit. Toutes tes ressources.</h2>
                <p>
                    Centralise tes visuels et tes fichiers. Réutilise-les dans tes publications
                    et garde le contrôle sur tes contenus.
                </p>
            </div>
        </div>

        {{-- Recherche et filtres --}}
        <div class="media-filter-panel mb-4">
            <form method="GET" action="{{ route('admin.media.index') }}">
                <div class="row g-3 align-items-end">
                    <div class="col-lg-4">
                        <label class="media-form-label">RECHERCHER</label>
                        <div class="media-search-wrap">
                            <i class="bi bi-search"></i>
                            <input type="search" name="search" value="{{ request('search') }}"
                                class="form-control media-input" placeholder="Nom, titre ou description...">
                        </div>
                    </div>

                    <div class="col-sm-6 col-lg-2">
                        <label class="media-form-label">TYPE DE FICHIER</label>
                        <select name="type" class="form-select media-input">
                            <option value="">Tous les types</option>
                            <option value="image" @selected(request('type') === 'image')>Images</option>
                            <option value="video" @selected(request('type') === 'video')>Vidéos</option>
                            <option value="audio" @selected(request('type') === 'audio')>Audio</option>
                            <option value="document" @selected(request('type') === 'document')>Documents</option>
                        </select>
                    </div>

                    <div class="col-sm-6 col-lg-2">
                        <label class="media-form-label">CATÉGORIE</label>
                        <select name="category" class="form-select media-input">
                            <option value="">Toutes les catégories</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected((string) request('category') === (string) $category->id)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-sm-6 col-lg-2">
                        <label class="media-form-label">ÉTAT</label>
                        <select name="archived" class="form-select media-input">
                            <option value="">Médias actifs</option>
                            <option value="1" @selected(request('archived') === '1')>
                                Médias archivés
                            </option>
                            <option value="all" @selected(request('archived') === 'all')>
                                Tous les médias
                            </option>
                        </select>
                    </div>

                    <div class="col-sm-6 col-lg-2 d-flex gap-2">
                        <button type="submit" class="btn media-filter-btn flex-grow-1">
                            <i class="bi bi-funnel me-1"></i> FILTRER
                        </button>

                        <a href="{{ route('admin.media.index') }}" class="btn media-reset-btn" title="Réinitialiser">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    </div>
                </div>
            </form>
        </div>

        {{-- Titre de galerie --}}
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-3">
            <div>
                <span class="media-kicker">EXPLORATION</span>
                <h2 class="media-section-title">LA COLLECTION</h2>
            </div>

            <span class="media-result-count">
                {{ $medias->count() }} résultat(s) sur cette page
            </span>
        </div>

        {{-- Galerie --}}
        @if ($medias->count())
            <div class="row g-3">
                @foreach ($medias as $media)
                    <div class="col-6 col-md-4 col-xl-3 col-xxl-2">
                        <article class="media-item-card">

                            <a href="{{ route('admin.media.show', $media) }}" class="media-preview">
                                @if ($media->is_image)
                                    <img src="{{ $media->url }}"
                                        alt="{{ $media->alt_text ?: $media->title ?: $media->original_name }}"
                                        loading="lazy">
                                @elseif($media->is_video)
                                    <div class="media-file-placeholder media-video-placeholder">
                                        <i class="bi bi-play-circle"></i>
                                        <span>VIDÉO</span>
                                    </div>
                                @elseif($media->is_audio)
                                    <div class="media-file-placeholder media-audio-placeholder">
                                        <i class="bi bi-music-note-beamed"></i>
                                        <span>AUDIO</span>
                                    </div>
                                @else
                                    <div class="media-file-placeholder">
                                        <i class="bi bi-file-earmark-text"></i>
                                        <span>{{ strtoupper($media->extension ?: 'FICHIER') }}</span>
                                    </div>
                                @endif

                                <span class="media-preview-overlay">
                                    <i class="bi bi-eye"></i>
                                    VOIR LE MÉDIA
                                </span>
                            </a>

                            <div class="media-item-info">
                                <div class="d-flex justify-content-between align-items-start gap-2">
                                    <h3 title="{{ $media->title ?: $media->original_name }}">
                                        {{ $media->title ?: $media->original_name }}
                                    </h3>

                                    @if ($media->is_archived)
                                        <span class="media-archived-badge">ARCHIVÉ</span>
                                    @endif
                                </div>

                                <div class="media-item-meta">
                                    <span>{{ strtoupper($media->extension ?: 'FICHIER') }}</span>
                                    <span>{{ $media->formatted_size }}</span>
                                </div>

                                @if ($media->categories->isNotEmpty())
                                    <div class="media-item-categories">
                                        @foreach ($media->categories->take(2) as $category)
                                            <span>{{ $category->name }}</span>
                                        @endforeach
                                    </div>
                                @endif

                                <div class="media-item-actions">
                                    <a href="{{ route('admin.media.show', $media) }}" title="Consulter">
                                        <i class="bi bi-eye"></i>
                                    </a>

                                    <a href="{{ route('admin.media.edit', $media) }}" title="Modifier">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    <button type="button" title="Copier l'adresse du fichier"
                                        onclick="navigator.clipboard.writeText(@js($media->url))">
                                        <i class="bi bi-link-45deg"></i>
                                    </button>
                                </div>
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>

            <div class="mt-4">
                {{ $medias->withQueryString()->links() }}
            </div>
        @else
            <div class="media-empty-state">
                <div class="media-empty-icon">
                    <i class="bi bi-images"></i>
                </div>
                <span class="media-kicker">ESPACE EN ATTENTE</span>
                <h2>La collection est encore vide.</h2>
                <p>
                    Importe tes premiers fichiers pour commencer à construire
                    la bibliothèque visuelle d'INDOCILE.
                </p>
                <a href="{{ route('admin.media.create') }}" class="btn media-primary-btn">
                    <i class="bi bi-plus-lg me-2"></i> AJOUTER DES MÉDIAS
                </a>
            </div>
        @endif

    </div>
</x-app-layout>
