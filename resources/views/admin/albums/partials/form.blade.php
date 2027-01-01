{{-- ERREURS DE VALIDATION --}}
@if ($errors->any())
    <div class="alert alert-danger">
        <strong>Certains renseignements doivent être corrigés :</strong>

        <ul class="mb-0 mt-2">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{-- INFORMATIONS GÉNÉRALES --}}
<div class="album-form-section">

    <h3><i class="bi bi-info-circle"></i> IDENTITÉ DE LA PRODUCTION</h3>

    <div class="row g-3">

        <div class="col-md-8">
            <label class="form-label">Titre de l'album *</label>

            <input type="text" name="title" class="form-control" value="{{ old('title', $album->title ?? '') }}"
                required>
        </div>

        <div class="col-md-4">
            <label class="form-label">Type de sortie *</label>

            <select name="type" class="form-select" required>
                @foreach ($types as $key => $label)
                    <option value="{{ $key }}" @selected(old('type', $album->type ?? 'album') === $key)>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-6">
            <label class="form-label">Sous-titre</label>

            <input type="text" name="subtitle" class="form-control"
                value="{{ old('subtitle', $album->subtitle ?? '') }}">
        </div>

        <div class="col-md-6">
            <label class="form-label">Identifiant URL (slug)</label>

            <input type="text" name="slug" class="form-control" value="{{ old('slug', $album->slug ?? '') }}"
                placeholder="Généré automatiquement si vide">
        </div>

        <div class="col-12">
            <label class="form-label">Description</label>

            <textarea name="description" class="form-control" rows="5">{{ old('description', $album->description ?? '') }}</textarea>
        </div>

    </div>

</div>

{{-- ARTISTES --}}
<div class="album-form-section">

    <h3><i class="bi bi-people"></i> ARTISTES ET GROUPES</h3>

    <p class="text-muted small">
        Sélectionnez les artistes qui ont participé à cette production.
        Le premier artiste sélectionné sera considéré comme artiste principal.
    </p>

    <label class="form-label">Artistes associés</label>

    @php
        $selectedArtists = old(
            'artist_ids',
            isset($album) ? $album->artists->pluck('id')->map(fn($id) => (string) $id)->toArray() : [],
        );
    @endphp

    <select name="artist_ids[]" class="form-select" multiple size="7">
        @foreach ($artists as $artist)
            <option value="{{ $artist->id }}" @selected(in_array((string) $artist->id, $selectedArtists, true))>
                {{ $artist->name }}
                ({{ $artist->type === 'group' ? 'Groupe' : ($artist->type === 'collective' ? 'Collectif' : 'Solo') }})
            </option>
        @endforeach
    </select>

    <small class="text-muted">
        Maintenez Ctrl (Windows) ou Cmd (Mac) pour sélectionner plusieurs artistes.
    </small>

</div>

{{-- GENRES --}}
<div class="album-form-section">

    <h3><i class="bi bi-tags"></i> GENRES MUSICAUX</h3>

    @php
        $selectedGenres = old(
            'genre_ids',
            isset($album) ? $album->genres->pluck('id')->map(fn($id) => (string) $id)->toArray() : [],
        );
    @endphp

    <label class="form-label">Genres associés</label>

    <select name="genre_ids[]" class="form-select" multiple size="6">
        @foreach ($genres as $genre)
            <option value="{{ $genre->id }}" @selected(in_array((string) $genre->id, $selectedGenres, true))>
                {{ $genre->name }}
            </option>
        @endforeach
    </select>

    <small class="text-muted">
        Un album peut appartenir à plusieurs genres.
    </small>

</div>

{{-- MAISON DE DISQUES --}}
<div class="album-form-section">

    <h3><i class="bi bi-vinyl"></i> MAISON DE DISQUES</h3>

    <label class="form-label">Maison de disques</label>

    <select name="record_label_id" class="form-select">

        <option value="">Aucune maison de disques</option>

        @foreach ($recordLabels as $label)
            <option value="{{ $label->id }}" @selected((string) old('record_label_id', $album->record_label_id ?? '') === (string) $label->id)>
                {{ $label->name }}
            </option>
        @endforeach

    </select>

</div>

{{-- SORTIE --}}
<div class="album-form-section">

    <h3><i class="bi bi-calendar-event"></i> INFORMATIONS DE SORTIE</h3>

    <div class="row g-3">

        <div class="col-md-4">
            <label class="form-label">Date de sortie</label>

            <input type="date" name="release_date" class="form-control"
                value="{{ old('release_date', isset($album) ? $album->release_date?->format('Y-m-d') : '') }}">
        </div>

        <div class="col-md-4">
            <label class="form-label">Format</label>

            <select name="format" class="form-select">
                <option value="">Non précisé</option>

                @foreach (['Vinyle', 'CD', 'Cassette', 'Numérique', 'Vinyle et numérique', 'CD et numérique'] as $format)
                    <option value="{{ $format }}" @selected(old('format', $album->format ?? '') === $format)>
                        {{ $format }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-4">
            <label class="form-label">Numéro de catalogue</label>

            <input type="text" name="catalog_number" class="form-control"
                value="{{ old('catalog_number', $album->catalog_number ?? '') }}">
        </div>

    </div>

</div>

{{-- POCHETTE --}}

{{-- MÉDIATHÈQUE / POCHETTE --}}
@php
    $selectedCoverId = old('selected_cover_media_id', $selectedCoverMedia?->id);

    $coverPreviewUrl =
        $selectedCoverMedia?->url ?? ($album?->cover_image ? asset('storage/' . $album->cover_image) : null);

    $coverPreviewAlt = old('cover_image_alt', $album?->cover_image_alt ?? ($selectedCoverMedia?->alt_text ?? ''));
@endphp

<div class="album-form-section album-media-section">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-3">
        <div>
            <h3 class="mb-1">
                <i class="bi bi-images"></i>
                MÉDIATHÈQUE / POCHETTE
            </h3>

            <p class="text-muted small mb-0">
                Choisissez une image déjà présente dans la médiathèque.
            </p>
        </div>

        <a href="{{ route('admin.media.index') }}" target="_blank" class="btn btn-outline-dark btn-sm">
            <i class="bi bi-box-arrow-up-right"></i>
            Ouvrir la médiathèque
        </a>
    </div>

    <input type="hidden" name="selected_cover_media_id" id="selected_cover_media_id" value="{{ $selectedCoverId }}">

    <input type="hidden" name="remove_cover_media" id="remove_cover_media" value="0">

    <div class="album-cover-picker">

        <div class="album-cover-preview" id="albumCoverPreview">

            @if ($coverPreviewUrl)
                <img src="{{ $coverPreviewUrl }}"
                    alt="{{ $coverPreviewAlt ?: $album?->title ?? 'Pochette de l’album' }}"
                    id="albumCoverPreviewImage">
            @else
                <div class="album-cover-empty" id="albumCoverEmpty">
                    <i class="bi bi-vinyl"></i>
                    <span>AUCUNE POCHETTE</span>
                    <small>FORMAT CARRÉ RECOMMANDÉ</small>
                </div>
            @endif

        </div>

        <div class="album-cover-actions">

            <span class="album-media-kicker">IDENTITÉ VISUELLE</span>

            <h4 id="albumCoverStatus">
                {{ $coverPreviewUrl ? 'Pochette sélectionnée' : 'Aucune pochette sélectionnée' }}
            </h4>

            <p class="text-muted small">
                Sélectionnez une image dans votre médiathèque pour illustrer cette production.
            </p>

            <div class="d-flex flex-wrap gap-2">

                <button type="button" class="btn btn-danger" data-bs-toggle="modal"
                    data-bs-target="#albumMediaModal">
                    <i class="bi bi-images"></i>
                    Choisir une pochette
                </button>

                <button type="button" class="btn btn-outline-secondary" id="removeAlbumCover"
                    {{ $coverPreviewUrl ? '' : 'disabled' }}>
                    <i class="bi bi-trash3"></i>
                    Retirer
                </button>

            </div>

            <div class="mt-4">
                <label for="cover_image_alt" class="form-label">
                    Texte alternatif
                </label>

                <input type="text" name="cover_image_alt" id="cover_image_alt" class="form-control"
                    maxlength="255" value="{{ $coverPreviewAlt }}" placeholder="Décrivez brièvement la pochette">

                <small class="text-muted">
                    Ce texte aide à rendre les images accessibles.
                </small>
            </div>

        </div>

    </div>

</div>

{{-- MODALE DE SÉLECTION --}}
<div class="modal fade" id="albumMediaModal" tabindex="-1" aria-labelledby="albumMediaModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">

        <div class="modal-content">

            <div class="modal-header">
                <div>
                    <span class="album-media-kicker">INDOCILE / MÉDIATHÈQUE</span>

                    <h5 class="modal-title" id="albumMediaModalLabel">
                        Choisir une pochette
                    </h5>
                </div>

                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>

            <div class="modal-body">

                <div class="alert alert-light border small">
                    <i class="bi bi-info-circle"></i>
                    Cliquez sur une image pour la sélectionner.
                </div>

                @if ($mediaLibrary->isNotEmpty())

                    <div class="album-media-grid">

                        @foreach ($mediaLibrary as $media)
                            <button type="button" class="album-media-item" data-media-id="{{ $media->id }}"
                                data-media-url="{{ $media->url }}" data-media-alt="{{ $media->alt_text ?? '' }}"
                                aria-label="Sélectionner {{ $media->title }}">

                                <div class="album-media-thumbnail">
                                    <img src="{{ $media->url }}" alt="{{ $media->alt_text ?: $media->title }}"
                                        loading="lazy">

                                    <span class="album-media-check">
                                        <i class="bi bi-check-lg"></i>
                                    </span>
                                </div>

                                <span class="album-media-item-title">
                                    {{ $media->title }}
                                </span>

                                <small>
                                    {{ $media->formatted_size }}
                                </small>

                            </button>
                        @endforeach

                    </div>
                @else
                    <div class="album-media-empty">
                        <i class="bi bi-images"></i>

                        <h5>Votre médiathèque est vide</h5>

                        <p>
                            Ajoutez des images dans la médiathèque avant de sélectionner une pochette.
                        </p>

                        <a href="{{ route('admin.media.create') }}" target="_blank" class="btn btn-danger">
                            Ajouter un média
                        </a>
                    </div>

                @endif

            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                    Fermer
                </button>
            </div>

        </div>

    </div>
</div>

<style>
    .album-cover-picker {
        display: grid;
        grid-template-columns: 220px 1fr;
        gap: 30px;
        align-items: start;
        padding: 24px;
        background: #f5f0e8;
        border: 1px solid #ded5c8;
    }

    .album-cover-preview {
        width: 100%;
        aspect-ratio: 1;
        background: #171717;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .album-cover-preview img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .album-cover-empty {
        color: #f5f0e8;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        gap: 10px;
    }

    .album-cover-empty i {
        font-size: 3rem;
        color: #e63946;
    }

    .album-cover-empty span {
        font-weight: 900;
        font-size: .8rem;
    }

    .album-cover-empty small {
        font-size: .65rem;
        opacity: .65;
    }

    .album-media-kicker {
        font-size: .7rem;
        font-weight: 900;
        letter-spacing: .12em;
        color: #d62839;
    }

    .album-cover-actions h4 {
        font-weight: 900;
        text-transform: uppercase;
        margin-top: 8px;
    }

    .album-media-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(145px, 1fr));
        gap: 16px;
    }

    .album-media-item {
        padding: 0;
        border: 2px solid transparent;
        background: #f5f0e8;
        text-align: left;
        min-width: 0;
        transition: border-color .2s, transform .2s;
    }

    .album-media-item:hover {
        border-color: #d62839;
        transform: translateY(-3px);
    }

    .album-media-item.is-selected {
        border-color: #d62839;
        box-shadow: 0 0 0 2px #d62839;
    }

    .album-media-thumbnail {
        position: relative;
        aspect-ratio: 1;
        background: #171717;
        overflow: hidden;
    }

    .album-media-thumbnail img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .album-media-check {
        position: absolute;
        top: 8px;
        right: 8px;
        width: 28px;
        height: 28px;
        display: none;
        align-items: center;
        justify-content: center;
        color: white;
        background: #d62839;
        border-radius: 50%;
    }

    .album-media-item.is-selected .album-media-check {
        display: flex;
    }

    .album-media-item-title {
        display: block;
        padding: 9px 9px 2px;
        font-size: .8rem;
        font-weight: 800;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .album-media-item small {
        display: block;
        padding: 0 9px 9px;
        color: #777;
        font-size: .7rem;
    }

    .album-media-empty {
        padding: 50px 20px;
        text-align: center;
        background: #f5f0e8;
    }

    .album-media-empty i {
        font-size: 3rem;
        color: #d62839;
    }

    @media (max-width: 767px) {
        .album-cover-picker {
            grid-template-columns: 1fr;
        }

        .album-cover-preview {
            max-width: 240px;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {

        const selectedInput = document.getElementById('selected_cover_media_id');
        const removeInput = document.getElementById('remove_cover_media');
        const preview = document.getElementById('albumCoverPreview');
        const altInput = document.getElementById('cover_image_alt');
        const status = document.getElementById('albumCoverStatus');
        const removeButton = document.getElementById('removeAlbumCover');
        const mediaItems = document.querySelectorAll('.album-media-item');

        if (!selectedInput || !preview) {
            return;
        }

        function renderPreview(url, alt) {
            preview.innerHTML = '';

            const image = document.createElement('img');
            image.src = url;
            image.alt = alt || 'Pochette de l’album';
            image.id = 'albumCoverPreviewImage';

            preview.appendChild(image);

            status.textContent = 'Pochette sélectionnée';
            removeButton.disabled = false;
        }

        function clearPreview() {
            preview.innerHTML = `
            <div class="album-cover-empty">
                <i class="bi bi-vinyl"></i>
                <span>AUCUNE POCHETTE</span>
                <small>FORMAT CARRÉ RECOMMANDÉ</small>
            </div>
        `;

            selectedInput.value = '';
            removeInput.value = '1';
            altInput.value = '';

            status.textContent = 'Aucune pochette sélectionnée';
            removeButton.disabled = true;

            mediaItems.forEach(item => item.classList.remove('is-selected'));
        }

        mediaItems.forEach(item => {

            item.addEventListener('click', function() {

                const mediaId = this.dataset.mediaId;
                const mediaUrl = this.dataset.mediaUrl;
                const mediaAlt = this.dataset.mediaAlt;

                selectedInput.value = mediaId;
                removeInput.value = '0';

                if (!altInput.value.trim()) {
                    altInput.value = mediaAlt;
                }

                renderPreview(mediaUrl, altInput.value);

                mediaItems.forEach(element => {
                    element.classList.remove('is-selected');
                });

                this.classList.add('is-selected');

                const modalElement = document.getElementById('albumMediaModal');
                const modal = bootstrap.Modal.getInstance(modalElement);

                if (modal) {
                    modal.hide();
                }
            });

        });

        removeButton.addEventListener('click', clearPreview);

        const currentId = selectedInput.value;

        if (currentId) {
            const currentItem = document.querySelector(
                '.album-media-item[data-media-id="' + currentId + '"]'
            );

            if (currentItem) {
                currentItem.classList.add('is-selected');
            }
        }

    });
</script>

{{-- PUBLICATION --}}
<div class="album-form-section">

    <h3><i class="bi bi-broadcast"></i> PUBLICATION</h3>

    <div class="row g-3">

        <div class="col-md-6">
            <label class="form-label">Statut *</label>

            <select name="status" class="form-select" required>

                @foreach ($statuses as $key => $label)
                    <option value="{{ $key }}" @selected(old('status', $album->status ?? 'draft') === $key)>
                        {{ $label }}
                    </option>
                @endforeach

            </select>
        </div>

        <div class="col-md-6">
            <label class="form-label">Date de publication</label>

            <input type="datetime-local" name="published_at" class="form-control"
                value="{{ old('published_at', isset($album) && $album->published_at ? $album->published_at->format('Y-m-d\TH:i') : '') }}">
        </div>

        <div class="col-12">
            <div class="form-check form-switch">

                <input type="checkbox" name="is_featured" value="1" class="form-check-input" id="is_featured"
                    @checked(old('is_featured', $album->is_featured ?? false))>

                <label class="form-check-label fw-bold" for="is_featured">
                    Mettre cet album en vedette
                </label>

            </div>
        </div>

    </div>

</div>
