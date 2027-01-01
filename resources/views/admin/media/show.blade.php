<x-app-layout>
    <x-slot name="header">
        <div class="media-header">
            <div>
                <span class="media-kicker">INDOCILE / MÉDIATHÈQUE / FICHE MÉDIA</span>
                <h1 class="media-page-title">RESSOURCE<span>.</span></h1>
                <p class="media-header-description">{{ $media->title ?: $media->original_name }}</p>
            </div>

            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.media.index') }}" class="btn media-secondary-btn">
                    <i class="bi bi-arrow-left me-1"></i> RETOUR
                </a>
                <a href="{{ route('admin.media.edit', $media) }}" class="btn media-primary-btn">
                    <i class="bi bi-pencil me-1"></i> MODIFIER
                </a>
            </div>
        </div>
    </x-slot>

    <div class="container media-dashboard py-4">
        <div class="row g-4">
            <div class="col-lg-7">
                <div class="media-detail-preview">
                    @if ($media->is_image)
                        <img src="{{ $media->url }}" alt="{{ $media->alt_text ?: $media->original_name }}">
                    @elseif($media->is_video)
                        <video controls preload="metadata">
                            <source src="{{ $media->url }}" type="{{ $media->mime_type }}">
                            Ton navigateur ne prend pas en charge la lecture vidéo.
                        </video>
                    @elseif($media->is_audio)
                        <div class="media-audio-player">
                            <i class="bi bi-music-note-beamed"></i>
                            <h2>{{ $media->title ?: $media->original_name }}</h2>
                            <audio controls class="w-100">
                                <source src="{{ $media->url }}" type="{{ $media->mime_type }}">
                            </audio>
                        </div>
                    @else
                        <div class="media-document-preview">
                            <i class="bi bi-file-earmark-text"></i>
                            <h2>{{ strtoupper($media->extension ?: 'FICHIER') }}</h2>
                            <a href="{{ $media->url }}" target="_blank" rel="noopener" class="btn media-primary-btn">
                                OUVRIR LE DOCUMENT
                            </a>
                        </div>
                    @endif
                </div>

                <div class="media-editor-panel mt-4">
                    <h3 class="media-panel-title">DESCRIPTION</h3>
                    <h2 class="media-detail-title">{{ $media->title ?: $media->original_name }}</h2>

                    <p class="media-detail-description">
                        {{ $media->description ?: 'Aucune description pour le moment.' }}
                    </p>

                    @if ($media->alt_text)
                        <div class="media-alt-text">
                            <strong>TEXTE ALTERNATIF</strong>
                            <p class="mb-0">{{ $media->alt_text }}</p>
                        </div>
                    @endif
                </div>
            </div>

            <div class="col-lg-5">
                <div class="media-editor-panel mb-4">
                    <h3 class="media-panel-title">INFORMATIONS TECHNIQUES</h3>

                    <div class="media-file-details">
                        <div><span>NOM ORIGINAL</span><strong>{{ $media->original_name }}</strong></div>
                        <div><span>FORMAT</span><strong>{{ strtoupper($media->extension ?: '—') }}</strong></div>
                        <div><span>TYPE MIME</span><strong>{{ $media->mime_type ?: '—' }}</strong></div>
                        <div><span>TAILLE</span><strong>{{ $media->formatted_size }}</strong></div>

                        @if ($media->width && $media->height)
                            <div><span>DIMENSIONS</span><strong>{{ $media->width }} × {{ $media->height }} px</strong>
                            </div>
                        @endif

                        <div><span>AJOUTÉ LE</span><strong>{{ $media->created_at->format('d/m/Y à H:i') }}</strong>
                        </div>
                        <div><span>AJOUTÉ
                                PAR</span><strong>{{ $media->uploader?->name ?: 'Utilisateur inconnu' }}</strong></div>
                        <div>
                            <span>ÉTAT</span>
                            <strong>{{ $media->is_archived ? 'Archivé' : 'Actif' }}</strong>
                        </div>
                    </div>
                </div>

                <div class="media-editor-panel mb-4">
                    <h3 class="media-panel-title">CATÉGORIES</h3>

                    @forelse($media->categories as $category)
                        <span class="media-detail-category">{{ $category->name }}</span>
                    @empty
                        <p class="text-muted mb-0">Aucune catégorie associée.</p>
                    @endforelse
                </div>

                <div class="media-editor-panel mb-4">
                    <h3 class="media-panel-title">UTILISATION DANS INDOCILE</h3>

                    @php
                        $usageCount =
                            $media->articles->count() +
                            $media->artists->count() +
                            $media->albums->count() +
                            $media->events->count() +
                            $media->fanzines->count() +
                            $media->directoryEntries->count() +
                            $media->communityPosts->count();
                    @endphp

                    <div class="media-usage-number">{{ $usageCount }}</div>
                    <p class="text-muted small">Association(s) avec du contenu.</p>

                    @foreach ([
        'Articles' => $media->articles,
        'Artistes' => $media->artists,
        'Albums' => $media->albums,
        'Événements' => $media->events,
        'Fanzines' => $media->fanzines,
        'Répertoire' => $media->directoryEntries,
        'Communauté' => $media->communityPosts,
    ] as $label => $items)
                        @if ($items->isNotEmpty())
                            <div class="media-usage-line">
                                <strong>{{ $label }}</strong>
                                <span>{{ $items->count() }}</span>
                            </div>
                        @endif
                    @endforeach

                    @if ($usageCount === 0)
                        <p class="small text-muted mb-0">Ce média n'est associé à aucun contenu.</p>
                    @endif
                </div>

                <div class="media-editor-panel">
                    <h3 class="media-panel-title">ACTIONS</h3>

                    <button type="button" class="btn media-secondary-btn w-100 mb-2"
                        onclick="navigator.clipboard.writeText(@js($media->url))">
                        <i class="bi bi-link-45deg me-2"></i> COPIER LE LIEN DU FICHIER
                    </button>

                    <a href="{{ $media->url }}" target="_blank" rel="noopener"
                        class="btn media-secondary-btn w-100 mb-2">
                        <i class="bi bi-box-arrow-up-right me-2"></i> OUVRIR LE FICHIER
                    </a>

                    <form action="{{ route('admin.media.archive', $media) }}" method="POST">
                        @csrf
                        @method('PATCH')

                        <button type="submit" class="btn media-cancel-btn w-100">
                            <i class="bi bi-archive me-2"></i>
                            {{ $media->is_archived ? 'RESTAURER LE MÉDIA' : 'ARCHIVER LE MÉDIA' }}
                        </button>
                    </form>

                    <form action="{{ route('admin.media.destroy', $media) }}" method="POST" class="mt-2"
                        onsubmit="return confirm('Supprimer définitivement ce média ? Cette action est irréversible.')">
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn btn-outline-danger w-100">
                            <i class="bi bi-trash me-2"></i> SUPPRIMER
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
