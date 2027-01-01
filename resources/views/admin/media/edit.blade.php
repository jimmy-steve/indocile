<x-app-layout>
    <x-slot name="header">
        <div class="media-header">
            <div>
                <span class="media-kicker">INDOCILE / MÉDIATHÈQUE</span>
                <h1 class="media-page-title">MODIFIER<span>.</span></h1>
                <p class="media-header-description">Mettre à jour les informations de cette ressource.</p>
            </div>

            <a href="{{ route('admin.media.show', $media) }}" class="btn media-secondary-btn">
                <i class="bi bi-arrow-left me-2"></i> RETOUR AU MÉDIA
            </a>
        </div>
    </x-slot>

    <div class="container media-dashboard py-4">
        <form action="{{ route('admin.media.update', $media) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row g-4">
                <div class="col-lg-7">
                    @include('admin.media._form')

                    <div class="d-flex flex-wrap gap-2 mt-4">
                        <button type="submit" class="btn media-primary-btn">
                            <i class="bi bi-check-lg me-2"></i> ENREGISTRER
                        </button>

                        <a href="{{ route('admin.media.show', $media) }}" class="btn media-cancel-btn">
                            ANNULER
                        </a>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="media-editor-panel">
                        <h3 class="media-panel-title">APERÇU DU FICHIER</h3>

                        <div class="media-edit-preview">
                            @if ($media->is_image)
                                <img src="{{ $media->url }}" alt="{{ $media->alt_text ?: $media->original_name }}">
                            @elseif($media->is_video)
                                <div class="media-file-placeholder">
                                    <i class="bi bi-camera-video"></i>
                                    VIDÉO
                                </div>
                            @elseif($media->is_audio)
                                <div class="media-file-placeholder">
                                    <i class="bi bi-music-note-beamed"></i>
                                    AUDIO
                                </div>
                            @else
                                <div class="media-file-placeholder">
                                    <i class="bi bi-file-earmark-text"></i>
                                    {{ strtoupper($media->extension ?: 'FICHIER') }}
                                </div>
                            @endif
                        </div>

                        <div class="media-file-details mt-3">
                            <div><span>FICHIER</span><strong>{{ $media->original_name }}</strong></div>
                            <div><span>FORMAT</span><strong>{{ strtoupper($media->extension ?: '—') }}</strong></div>
                            <div><span>TAILLE</span><strong>{{ $media->formatted_size }}</strong></div>
                        </div>

                        <p class="text-muted small mt-3 mb-0">
                            Le fichier original ne sera pas remplacé par cette modification.
                        </p>
                    </div>
                </div>
            </div>
        </form>
    </div>
</x-app-layout>
