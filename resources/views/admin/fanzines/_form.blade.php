@php
    $initialMediaId = old('selected_cover_media_id', $selectedCoverMedia?->id);

    $initialMedia = $mediaLibrary->firstWhere('id', $initialMediaId);

    $initialPreview = $initialMedia?->url;

    if (!$initialPreview && !empty($fanzine?->cover_image)) {
        $initialPreview = asset('storage/' . $fanzine->cover_image);
    }
@endphp

<div class="ind-form-section">
    <div class="ind-section-title">01 — Identité de la publication</div>
    <p class="ind-muted mb-4">Les informations qui permettent de reconnaître le fanzine.</p>

    <div class="row g-3">
        <div class="col-md-8">
            <label for="name" class="form-label">Nom du fanzine *</label>
            <input type="text" name="name" id="name" class="form-control"
                value="{{ old('name', $fanzine->name ?? '') }}" placeholder="Ex. : Les murs ont des oreilles" required>
            @error('name')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-4">
            <label for="slug" class="form-label">Adresse personnalisée</label>
            <input type="text" name="slug" id="slug" class="form-control"
                value="{{ old('slug', $fanzine->slug ?? '') }}" placeholder="Laisser vide pour générer">
            <div class="form-text">Générée automatiquement à partir du nom si vide.</div>
            @error('slug')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-12">
            <label for="subtitle" class="form-label">Sous-titre</label>
            <input type="text" name="subtitle" id="subtitle" class="form-control"
                value="{{ old('subtitle', $fanzine->subtitle ?? '') }}" placeholder="Une publication indépendante...">
            @error('subtitle')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-12">
            <label for="description" class="form-label">Présentation du fanzine</label>
            <textarea name="description" id="description" rows="6" class="form-control"
                placeholder="De quoi parle cette publication ? Qui la produit ? Quelle est son histoire ?">{{ old('description', $fanzine->description ?? '') }}</textarea>
            @error('description')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>
    </div>
</div>

<div class="ind-form-section">
    <div class="ind-section-title">02 — Créateur et provenance</div>
    <p class="ind-muted mb-4">Les informations sur le collectif ou la personne qui publie.</p>

    <div class="row g-3">
        <div class="col-md-6">
            <label for="publisher" class="form-label">Éditeur / Collectif / Créateur</label>
            <input type="text" name="publisher" id="publisher" class="form-control"
                value="{{ old('publisher', $fanzine->publisher ?? '') }}"
                placeholder="Nom du collectif ou de l'éditeur">
            @error('publisher')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6">
            <label for="website" class="form-label">Site Web</label>
            <input type="url" name="website" id="website" class="form-control"
                value="{{ old('website', $fanzine->website ?? '') }}" placeholder="https://exemple.com">
            @error('website')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6">
            <label for="country" class="form-label">Pays / Région</label>
            <input type="text" name="country" id="country" class="form-control"
                value="{{ old('country', $fanzine->country ?? '') }}" placeholder="Québec, Canada">
            @error('country')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6">
            <label for="language" class="form-label">Langue</label>
            <input type="text" name="language" id="language" class="form-control"
                value="{{ old('language', $fanzine->language ?? '') }}" placeholder="Français, anglais...">
            @error('language')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>
    </div>
</div>

<div class="ind-form-section">
    <div class="ind-section-title">03 — Identité visuelle</div>
    <p class="ind-muted mb-4">
        Sélectionne une couverture dans la médiathèque centrale d'INDOCILE.
    </p>

    <input type="hidden" name="selected_cover_media_id" id="selected_cover_media_id" value="{{ $initialMediaId }}">

    <input type="hidden" name="remove_cover_media" id="remove_cover_media" value="0">

    <div class="row g-4 align-items-start">
        <div class="col-md-4">
            <div class="fanzine-cover-preview" id="fanzineCoverPreview">
                @if ($initialPreview)
                    <img src="{{ $initialPreview }}"
                        alt="{{ old('cover_image_alt', $fanzine->cover_image_alt ?? $fanzine->name) }}"
                        id="fanzineCoverPreviewImage">
                @else
                    <div class="fanzine-cover-empty" id="fanzineCoverEmpty">
                        <i class="bi bi-journal-richtext"></i>
                        <span>Aucune couverture sélectionnée</span>
                    </div>
                @endif
            </div>
        </div>

        <div class="col-md-8">
            <div class="d-flex flex-wrap gap-2 mb-3">
                <button type="button" class="ind-btn ind-btn-primary" data-bs-toggle="modal"
                    data-bs-target="#fanzineMediaModal">
                    <i class="bi bi-images"></i>
                    Choisir dans la médiathèque
                </button>

                <button type="button" class="ind-btn" id="removeFanzineCover">
                    <i class="bi bi-trash3"></i>
                    Retirer la couverture
                </button>
            </div>

            <div class="alert alert-dark border-secondary mb-3">
                <i class="bi bi-info-circle text-danger me-2"></i>
                Les images sélectionnées sont réutilisées directement depuis la médiathèque.
                Aucun fichier supplémentaire n'est créé.
            </div>

            <label for="cover_image_alt" class="form-label">
                Texte alternatif de l'image
            </label>
            <input type="text" name="cover_image_alt" id="cover_image_alt" class="form-control"
                value="{{ old('cover_image_alt', $fanzine->cover_image_alt ?? '') }}"
                placeholder="Description de la couverture">

            @error('cover_image_alt')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror

            @error('selected_cover_media_id')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>
    </div>
</div>

<div class="ind-form-section">
    <div class="ind-section-title">04 — Publication et visibilité</div>
    <p class="ind-muted mb-4">
        Contrôle la présence de cette publication dans le répertoire public.
    </p>

    <div class="row g-3">
        <div class="col-md-6">
            <label for="status" class="form-label">Statut *</label>
            <select name="status" id="status" class="form-select" required>
                @foreach ($statuses as $value => $label)
                    <option value="{{ $value }}" @selected(old('status', $fanzine->status ?? 'draft') === $value)>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
            @error('status')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6 d-flex align-items-end">
            <div class="form-check mb-2">
                <input type="hidden" name="is_featured" value="0">

                <input class="form-check-input" type="checkbox" name="is_featured" id="is_featured" value="1"
                    @checked(old('is_featured', $fanzine->is_featured ?? false))>

                <label class="form-check-label text-white fw-bold" for="is_featured">
                    <i class="bi bi-star-fill text-danger me-1"></i>
                    Mettre ce fanzine à la une
                </label>
            </div>
        </div>
    </div>

    <div class="alert alert-dark border-secondary mt-3 mb-0">
        <i class="bi bi-info-circle text-danger me-2"></i>
        Un seul fanzine peut être sélectionné à la une. En choisissant celui-ci,
        la sélection précédente sera remplacée.
    </div>
</div>

<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 pt-4">
    <a href="{{ route('admin.fanzines.index') }}" class="ind-btn">
        <i class="bi bi-arrow-left"></i>
        Retour au répertoire
    </a>

    <button type="submit" class="ind-btn ind-btn-primary">
        <i class="bi bi-check2-circle"></i>
        {{ isset($fanzine) && $fanzine->exists ? 'Enregistrer les modifications' : 'Créer le fanzine' }}
    </button>
</div>

{{-- MODALE DE LA MÉDIATHÈQUE --}}
<div class="modal fade" id="fanzineMediaModal" tabindex="-1" aria-labelledby="fanzineMediaModalLabel"
    aria-hidden="true">

    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content fanzine-media-modal">

            <div class="modal-header">
                <div>
                    <span class="artist-kicker">INDOCILE / MÉDIATHÈQUE</span>
                    <h5 class="modal-title" id="fanzineMediaModalLabel">
                        Choisir une couverture
                    </h5>
                </div>

                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Fermer"></button>
            </div>

            <div class="modal-body">
                @if ($mediaLibrary->isNotEmpty())
                    <div class="row g-3">
                        @foreach ($mediaLibrary as $media)
                            <div class="col-6 col-md-4 col-lg-3">
                                <button type="button" class="fanzine-media-item w-100"
                                    data-media-id="{{ $media->id }}" data-media-url="{{ $media->url }}"
                                    data-media-alt="{{ $media->alt_text ?: $media->title }}"
                                    data-media-title="{{ $media->title }}">

                                    <div class="fanzine-media-image">
                                        <img src="{{ $media->url }}" alt="{{ $media->alt_text ?: $media->title }}"
                                            loading="lazy">
                                    </div>

                                    <div class="fanzine-media-info">
                                        <strong>{{ $media->title }}</strong>
                                        <small>{{ $media->formatted_size }}</small>
                                    </div>

                                    <span class="fanzine-media-select">
                                        <i class="bi bi-check-circle-fill"></i>
                                        Sélectionner
                                    </span>
                                </button>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="bi bi-images display-3 text-secondary"></i>
                        <h5 class="mt-3">La médiathèque est vide</h5>
                        <p class="ind-muted">
                            Ajoute d'abord des images dans la médiathèque.
                        </p>

                        <a href="{{ route('admin.media.index') }}" class="ind-btn ind-btn-primary">
                            <i class="bi bi-box-arrow-up-right"></i>
                            Ouvrir la médiathèque
                        </a>
                    </div>
                @endif
            </div>

            <div class="modal-footer">
                <a href="{{ route('admin.media.index') }}" class="ind-btn me-auto">
                    <i class="bi bi-collection"></i>
                    Gérer les médias
                </a>

                <button type="button" class="ind-btn" data-bs-dismiss="modal">
                    Fermer
                </button>
            </div>

        </div>
    </div>
</div>

<style>
    .fanzine-cover-preview {
        width: 100%;
        min-height: 260px;
        aspect-ratio: 3 / 4;
        background: #171717;
        border: 1px solid rgba(255, 255, 255, .15);
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }

    .fanzine-cover-preview img {
        width: 100%;
        height: 100%;
        max-height: 420px;
        object-fit: contain;
    }

    .fanzine-cover-empty {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 12px;
        color: #999;
        text-align: center;
        padding: 20px;
    }

    .fanzine-cover-empty i {
        font-size: 3rem;
        color: #d73535;
    }

    .fanzine-media-modal {
        background: #191919;
        color: #fff;
        border: 1px solid #444;
    }

    .fanzine-media-modal .modal-header,
    .fanzine-media-modal .modal-footer {
        border-color: #444;
    }

    .fanzine-media-item {
        display: block;
        padding: 0;
        text-align: left;
        color: #fff;
        background: #242424;
        border: 1px solid #444;
        transition: .2s ease;
    }

    .fanzine-media-item:hover,
    .fanzine-media-item.is-selected {
        border-color: #dc3545;
        transform: translateY(-2px);
    }

    .fanzine-media-image {
        width: 100%;
        aspect-ratio: 1 / 1;
        background: #111;
        overflow: hidden;
    }

    .fanzine-media-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .fanzine-media-info {
        display: flex;
        flex-direction: column;
        gap: 4px;
        padding: 10px;
        overflow: hidden;
    }

    .fanzine-media-info strong {
        font-size: .85rem;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .fanzine-media-info small {
        color: #aaa;
    }

    .fanzine-media-select {
        display: block;
        padding: 8px 10px;
        background: #303030;
        color: #ddd;
        font-size: .8rem;
        font-weight: 700;
    }

    .fanzine-media-item.is-selected .fanzine-media-select {
        background: #a9232d;
        color: #fff;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const selectedInput = document.getElementById('selected_cover_media_id');
        const removeInput = document.getElementById('remove_cover_media');
        const preview = document.getElementById('fanzineCoverPreview');
        const altInput = document.getElementById('cover_image_alt');
        const removeButton = document.getElementById('removeFanzineCover');
        const mediaItems = document.querySelectorAll('.fanzine-media-item');

        if (!selectedInput || !preview) {
            return;
        }

        function showPreview(url, alt) {
            preview.innerHTML = '';

            const image = document.createElement('img');
            image.src = url;
            image.alt = alt || 'Couverture du fanzine';
            image.id = 'fanzineCoverPreviewImage';

            preview.appendChild(image);
        }

        function showEmptyPreview() {
            preview.innerHTML = `
            <div class="fanzine-cover-empty">
                <i class="bi bi-journal-richtext"></i>
                <span>Aucune couverture sélectionnée</span>
            </div>
        `;
        }

        mediaItems.forEach(function(item) {
            item.addEventListener('click', function() {
                const mediaId = this.dataset.mediaId;
                const mediaUrl = this.dataset.mediaUrl;
                const mediaAlt = this.dataset.mediaAlt || this.dataset.mediaTitle;

                selectedInput.value = mediaId;
                removeInput.value = '0';

                showPreview(mediaUrl, mediaAlt);

                if (altInput && !altInput.value) {
                    altInput.value = mediaAlt;
                }

                mediaItems.forEach(function(otherItem) {
                    otherItem.classList.remove('is-selected');
                });

                this.classList.add('is-selected');

                const modalElement = document.getElementById('fanzineMediaModal');
                const modal = bootstrap.Modal.getInstance(modalElement);

                if (modal) {
                    modal.hide();
                }
            });
        });

        if (removeButton) {
            removeButton.addEventListener('click', function() {
                selectedInput.value = '';
                removeInput.value = '1';

                showEmptyPreview();

                if (altInput) {
                    altInput.value = '';
                }

                mediaItems.forEach(function(item) {
                    item.classList.remove('is-selected');
                });
            });
        }

        if (selectedInput.value) {
            const currentItem = document.querySelector(
                '.fanzine-media-item[data-media-id="' + selectedInput.value + '"]'
            );

            if (currentItem) {
                currentItem.classList.add('is-selected');
            }
        }
    });
</script>
