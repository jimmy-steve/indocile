@php
    $artist = $artist ?? null;

    $genres = old('genres', $artist?->genres ?? []);

    $socialLinks = old('social_links', $artist?->social_links ?? []);

    $selectedProfileId = old('selected_profile_media_id', $selectedProfileMedia?->id);
    $selectedCoverId = old('selected_cover_media_id', $selectedCoverMedia?->id);

    $profilePreviewUrl =
        $selectedProfileMedia?->url ?? ($artist?->profile_image ? asset('storage/' . $artist->profile_image) : null);

    $coverPreviewUrl =
        $selectedCoverMedia?->url ?? ($artist?->cover_image ? asset('storage/' . $artist->cover_image) : null);
@endphp

{{-- =========================================================
     01 / IDENTITÉ
========================================================= --}}

<div class="artist-form-section">
    <div class="artist-form-heading">
        <span>01 / IDENTITÉ</span>
        <h2>QUI EST-CE ?</h2>
    </div>

    <div class="row g-3">

        <div class="col-md-8">
            <label for="name" class="form-label fw-bold">
                Nom de l'artiste ou du groupe *
            </label>

            <input type="text" name="name" id="name" class="form-control"
                value="{{ old('name', $artist?->name) }}" placeholder="Nom de l'artiste ou du groupe" maxlength="255"
                required>
            @error('name')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-4">
            <label for="type" class="form-label fw-bold">
                Type de profil *
            </label>

            <select name="type" id="type" class="form-select" required>
                @foreach (\App\Models\Artist::types() as $value => $label)
                    <option value="{{ $value }}" @selected(old('type', $artist?->type ?? 'solo') === $value)>
                        {{ $label }}
                    </option>
                @endforeach
            </select>

            @error('type')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-8">
            <label for="slug" class="form-label fw-bold">
                Adresse URL (slug)
            </label>

            <input type="text" name="slug" id="slug" class="form-control"
                value="{{ old('slug', $artist?->slug) }}" placeholder="nom-de-lartiste">

            <div class="form-text">
                Identifiant utilisé dans l'adresse de la fiche.
                Laisse vide pour générer automatiquement.
            </div>

            @error('slug')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-12">
            <label for="subtitle" class="form-label fw-bold">
                Slogan ou courte description
            </label>

            <input type="text" name="subtitle" id="subtitle" class="form-control"
                value="{{ old('subtitle', $artist?->subtitle) }}" placeholder="Une courte présentation..."
                maxlength="255">
        </div>

        <div class="col-12">
            <label for="biography" class="form-label fw-bold">
                Biographie
            </label>

            <textarea name="biography" id="biography" rows="7" class="form-control"
                placeholder="Présentez l'artiste, son histoire et sa démarche...">{{ old('biography', $artist?->biography) }}</textarea>
        </div>

    </div>
</div>

{{-- =========================================================
     02 / UNIVERS MUSICAL
========================================================= --}}

<div class="artist-form-section">
    <div class="artist-form-heading">
        <span>02 / UNIVERS MUSICAL</span>
        <h2>GENRES ET LOCALISATION.</h2>
    </div>

    <div class="row g-3">

        <div class="col-md-6">
            <label for="artist-genres" class="form-label fw-bold">
                Genres musicaux
            </label>

            <input type="text" id="artist-genres" class="form-control"
                value="{{ is_array($genres) ? implode(', ', $genres) : $genres }}"
                placeholder="Punk, Rock, Folk, Métal...">

            <div id="artist-genres-container"></div>

            <div class="form-text">
                Sépare les genres par des virgules.
            </div>
        </div>

        <div class="col-md-6">
            <label for="city" class="form-label fw-bold">Ville</label>

            <input type="text" name="city" id="city" class="form-control"
                value="{{ old('city', $artist?->city) }}" placeholder="Ex. Montréal">
        </div>

        <div class="col-md-6">
            <label for="region" class="form-label fw-bold">Région</label>

            <input type="text" name="region" id="region" class="form-control"
                value="{{ old('region', $artist?->region) }}" placeholder="Ex. Lanaudière">
        </div>

        <div class="col-md-6">
            <label for="country" class="form-label fw-bold">Pays</label>

            <input type="text" name="country" id="country" class="form-control"
                value="{{ old('country', $artist?->country ?? 'Canada') }}">
        </div>

    </div>
</div>

{{-- =========================================================
     03 / IDENTITÉ VISUELLE ET MÉDIATHÈQUE
========================================================= --}}

<div class="artist-form-section">
    <div class="artist-form-heading">
        <span>03 / IDENTITÉ VISUELLE</span>
        <h2>PHOTOS ET COUVERTURE.</h2>
        <p class="text-muted mb-0">
            Sélectionne des images déjà présentes dans la médiathèque INDOCILE.
        </p>
    </div>

    <div class="row g-4">

        {{-- PHOTO DE PROFIL --}}
        <div class="col-lg-6">
            <div class="media-selector-panel">

                <div class="media-selector-title">
                    <span>01 / PORTRAIT</span>
                    <h3>PHOTO DE PROFIL</h3>
                    <p>Portrait de l'artiste ou photographie du groupe.</p>
                </div>

                <input type="hidden" name="selected_profile_media_id" id="selected_profile_media_id"
                    value="{{ $selectedProfileId }}">

                <input type="hidden" name="remove_profile_media" id="remove_profile_media"
                    value="{{ old('remove_profile_media', 0) }}">

                <div class="media-preview-container">
                    <img id="profile-media-preview" src="{{ $profilePreviewUrl }}"
                        alt="Aperçu de la photo de profil"
                        class="media-preview-image {{ $profilePreviewUrl ? '' : 'd-none' }}">

                    <div id="profile-media-placeholder"
                        class="media-preview-placeholder {{ $profilePreviewUrl ? 'd-none' : '' }}">
                        <i class="bi bi-person-bounding-box"></i>
                        <span>AUCUNE PHOTO SÉLECTIONNÉE</span>
                    </div>
                </div>

                <div class="d-flex flex-wrap gap-2 mt-3">
                    <button type="button" class="btn btn-dark" data-bs-toggle="modal"
                        data-bs-target="#artistProfileMediaModal">
                        <i class="bi bi-images me-2"></i>
                        Choisir une photo
                    </button>

                    <button type="button" class="btn btn-outline-danger" id="remove-profile-media">
                        <i class="bi bi-trash me-1"></i>
                        Retirer
                    </button>
                </div>

                <label for="profile_image_alt" class="form-label fw-bold mt-3">
                    Texte alternatif
                </label>

                <input type="text" name="profile_image_alt" id="profile_image_alt" class="form-control"
                    value="{{ old('profile_image_alt', $artist?->profile_image_alt) }}"
                    placeholder="Décrivez cette image" maxlength="255">

                @error('selected_profile_media_id')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror

            </div>
        </div>

        {{-- IMAGE DE COUVERTURE --}}
        <div class="col-lg-6">
            <div class="media-selector-panel">

                <div class="media-selector-title">
                    <span>02 / VISUEL PRINCIPAL</span>
                    <h3>IMAGE DE COUVERTURE</h3>
                    <p>Image horizontale pour présenter l'univers du projet.</p>
                </div>

                <input type="hidden" name="selected_cover_media_id" id="selected_cover_media_id"
                    value="{{ $selectedCoverId }}">

                <input type="hidden" name="remove_cover_media" id="remove_cover_media"
                    value="{{ old('remove_cover_media', 0) }}">

                <div class="media-preview-container cover-preview">
                    <img id="cover-media-preview" src="{{ $coverPreviewUrl }}" alt="Aperçu de l'image de couverture"
                        class="media-preview-image {{ $coverPreviewUrl ? '' : 'd-none' }}">

                    <div id="cover-media-placeholder"
                        class="media-preview-placeholder {{ $coverPreviewUrl ? 'd-none' : '' }}">
                        <i class="bi bi-image"></i>
                        <span>AUCUNE COUVERTURE SÉLECTIONNÉE</span>
                    </div>
                </div>

                <div class="d-flex flex-wrap gap-2 mt-3">
                    <button type="button" class="btn btn-dark" data-bs-toggle="modal"
                        data-bs-target="#artistCoverMediaModal">
                        <i class="bi bi-images me-2"></i>
                        Choisir une couverture
                    </button>

                    <button type="button" class="btn btn-outline-danger" id="remove-cover-media">
                        <i class="bi bi-trash me-1"></i>
                        Retirer
                    </button>
                </div>

                <label for="cover_image_alt" class="form-label fw-bold mt-3">
                    Texte alternatif
                </label>

                <input type="text" name="cover_image_alt" id="cover_image_alt" class="form-control"
                    value="{{ old('cover_image_alt', $artist?->cover_image_alt) }}"
                    placeholder="Décrivez cette image" maxlength="255">

                @error('selected_cover_media_id')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror

            </div>
        </div>

    </div>
</div>

{{-- =========================================================
     04 / PRÉSENCE NUMÉRIQUE
========================================================= --}}

<div class="artist-form-section">
    <div class="artist-form-heading">
        <span>04 / PRÉSENCE NUMÉRIQUE</span>
        <h2>LIENS ET RÉSEAUX.</h2>
    </div>

    <div class="row g-3">

        <div class="col-12">
            <label for="website" class="form-label fw-bold">
                Site Web officiel
            </label>

            <input type="url" name="website" id="website" class="form-control"
                value="{{ old('website', $artist?->website) }}" placeholder="https://">
        </div>

        @foreach ([
        'instagram' => 'Instagram',
        'facebook' => 'Facebook',
        'youtube' => 'YouTube',
        'bandcamp' => 'Bandcamp',
        'spotify' => 'Spotify',
        'soundcloud' => 'SoundCloud',
    ] as $key => $label)
            <div class="col-md-6">
                <label for="social-{{ $key }}" class="form-label fw-bold">
                    {{ $label }}
                </label>

                <input type="url" name="social_links[{{ $key }}]" id="social-{{ $key }}"
                    class="form-control" value="{{ old('social_links.' . $key, $socialLinks[$key] ?? '') }}"
                    placeholder="https://">

                @error('social_links.' . $key)
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>
        @endforeach

    </div>
</div>

{{-- =========================================================
     05 / PUBLICATION
========================================================= --}}

<div class="artist-form-section">
    <div class="artist-form-heading">
        <span>05 / PUBLICATION</span>
        <h2>VISIBILITÉ ET STATUT.</h2>
    </div>

    <div class="row g-3 align-items-center">

        <div class="col-md-6">
            <label for="status" class="form-label fw-bold">
                Statut de publication *
            </label>

            <select name="status" id="status" class="form-select" required>
                @foreach (\App\Models\Artist::statuses() as $value => $label)
                    <option value="{{ $value }}" @selected(old('status', $artist?->status ?? 'draft') === $value)>
                        {{ $label }}
                    </option>
                @endforeach
            </select>

            @error('status')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6">
            <div class="form-check form-switch mt-4">

                <input type="hidden" name="is_featured" value="0">

                <input class="form-check-input" type="checkbox" name="is_featured" value="1" id="is_featured"
                    @checked(old('is_featured', $artist?->is_featured ?? false))>

                <label class="form-check-label fw-bold" for="is_featured">
                    Mettre cette fiche en vedette
                </label>

            </div>
        </div>

    </div>
</div>

{{-- =========================================================
     MODALE : PHOTO DE PROFIL
========================================================= --}}

<div class="modal fade" id="artistProfileMediaModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content rounded-0">

            <div class="modal-header bg-dark text-white">
                <div>
                    <span class="media-modal-kicker">INDOCILE / MÉDIATHÈQUE</span>
                    <h5 class="modal-title fw-bold">CHOISIR UNE PHOTO DE PROFIL.</h5>
                </div>

                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Fermer"></button>
            </div>

            <div class="modal-body">

                @if ($mediaLibrary->isNotEmpty())
                    <div class="row g-3">

                        @foreach ($mediaLibrary as $media)
                            <div class="col-6 col-md-4 col-lg-3">

                                <button type="button" class="artist-media-card" data-artist-media-select
                                    data-target="profile" data-media-id="{{ $media->id }}"
                                    data-media-url="{{ $media->url }}" data-media-title="{{ $media->title }}"
                                    data-media-alt="{{ $media->alt_text }}">
                                    <img src="{{ $media->url }}" alt="{{ $media->alt_text ?: $media->title }}">

                                    <span class="artist-media-card-title">
                                        {{ $media->title }}
                                    </span>

                                    <span class="artist-media-card-size">
                                        {{ $media->formatted_size }}
                                    </span>
                                </button>

                            </div>
                        @endforeach

                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="bi bi-images display-4 text-muted"></i>
                        <h5 class="mt-3 fw-bold">Aucune image disponible</h5>
                        <p class="text-muted">
                            Ajoutez des images à votre médiathèque pour commencer.
                        </p>

                        <a href="{{ route('admin.media.create') }}" class="btn btn-danger">
                            Ajouter des médias
                        </a>
                    </div>
                @endif

            </div>
        </div>
    </div>
</div>

{{-- =========================================================
     MODALE : IMAGE DE COUVERTURE
========================================================= --}}

<div class="modal fade" id="artistCoverMediaModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content rounded-0">

            <div class="modal-header bg-dark text-white">
                <div>
                    <span class="media-modal-kicker">INDOCILE / MÉDIATHÈQUE</span>
                    <h5 class="modal-title fw-bold">CHOISIR UNE COUVERTURE.</h5>
                </div>

                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Fermer"></button>
            </div>

            <div class="modal-body">

                @if ($mediaLibrary->isNotEmpty())
                    <div class="row g-3">

                        @foreach ($mediaLibrary as $media)
                            <div class="col-6 col-md-4 col-lg-3">

                                <button type="button" class="artist-media-card" data-artist-media-select
                                    data-target="cover" data-media-id="{{ $media->id }}"
                                    data-media-url="{{ $media->url }}" data-media-title="{{ $media->title }}"
                                    data-media-alt="{{ $media->alt_text }}">
                                    <img src="{{ $media->url }}" alt="{{ $media->alt_text ?: $media->title }}">

                                    <span class="artist-media-card-title">
                                        {{ $media->title }}
                                    </span>

                                    <span class="artist-media-card-size">
                                        {{ $media->formatted_size }}
                                    </span>
                                </button>

                            </div>
                        @endforeach

                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="bi bi-images display-4 text-muted"></i>
                        <h5 class="mt-3 fw-bold">Aucune image disponible</h5>
                        <p class="text-muted">
                            Ajoutez des images à votre médiathèque pour commencer.
                        </p>

                        <a href="{{ route('admin.media.create') }}" class="btn btn-danger">
                            Ajouter des médias
                        </a>
                    </div>
                @endif

            </div>
        </div>
    </div>
</div>

{{-- =========================================================
     STYLES
========================================================= --}}

<style>
    .artist-form-section {
        background: #fff;
        border: 1px solid #dedbd3;
        border-bottom: 3px solid #171717;
        padding: 25px;
        margin-bottom: 20px;
    }

    .artist-form-heading {
        border-bottom: 1px solid #ddd;
        padding-bottom: 15px;
        margin-bottom: 22px;
    }

    .artist-form-heading span,
    .media-modal-kicker {
        color: #D92727;
        font-size: .68rem;
        font-weight: 900;
        letter-spacing: .12em;
    }

    .artist-form-heading h2 {
        font-size: 1.2rem;
        font-weight: 900;
        margin: 5px 0 0;
    }

    .artist-form-page .form-label {
        font-size: .78rem;
        letter-spacing: .02em;
    }

    .artist-form-page .form-control,
    .artist-form-page .form-select {
        border-radius: 0;
        border-color: #d6d2c8;
        padding: 11px 12px;
    }

    .artist-form-page .form-control:focus,
    .artist-form-page .form-select:focus {
        border-color: #D92727;
        box-shadow: 0 0 0 .15rem rgba(217, 39, 39, .12);
    }

    .media-selector-panel {
        height: 100%;
        padding: 20px;
        background: #faf9f6;
        border: 1px solid #dedbd3;
    }

    .media-selector-title span {
        color: #D92727;
        font-size: .65rem;
        font-weight: 900;
        letter-spacing: .12em;
    }

    .media-selector-title h3 {
        font-size: 1rem;
        font-weight: 900;
        margin: 6px 0;
    }

    .media-selector-title p {
        font-size: .8rem;
        color: #777;
    }

    .media-preview-container {
        height: 220px;
        background: #e9e6df;
        border: 1px dashed #bdb8ae;
        overflow: hidden;
    }

    .media-preview-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .media-preview-placeholder {
        height: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 12px;
        color: #777;
        font-size: .7rem;
        font-weight: 900;
        letter-spacing: .08em;
    }

    .media-preview-placeholder i {
        font-size: 2.5rem;
    }

    .artist-media-card {
        display: block;
        width: 100%;
        padding: 0;
        text-align: left;
        background: #fff;
        border: 2px solid #e5e1d8;
        transition: .2s ease;
        cursor: pointer;
    }

    .artist-media-card:hover,
    .artist-media-card.is-selected {
        border-color: #D92727;
        transform: translateY(-2px);
        box-shadow: 0 0 0 2px rgba(217, 39, 39, .12);
    }

    .artist-media-card img {
        width: 100%;
        height: 145px;
        object-fit: cover;
        display: block;
        background: #eee;
    }

    .artist-media-card-title,
    .artist-media-card-size {
        display: block;
        padding: 7px 9px 0;
        font-size: .75rem;
        font-weight: 800;
        overflow-wrap: anywhere;
    }

    .artist-media-card-size {
        padding-top: 2px;
        padding-bottom: 8px;
        color: #888;
        font-size: .65rem;
        font-weight: 500;
    }

    .artist-form-section .form-check-input:checked {
        background-color: #D92727;
        border-color: #D92727;
    }

    @media (max-width: 767px) {
        .artist-form-section {
            padding: 17px;
        }

        .media-selector-panel {
            padding: 15px;
        }
    }
</style>

{{-- =========================================================
     JAVASCRIPT
========================================================= --}}

<script>
    document.addEventListener('DOMContentLoaded', function() {

        /*
        |--------------------------------------------------------------------------
        | GENRES MUSICAUX
        |--------------------------------------------------------------------------
        */

        const genreInput = document.getElementById('artist-genres');
        const genreContainer = document.getElementById('artist-genres-container');

        if (genreInput && genreContainer) {

            function renderGenres() {
                genreContainer.innerHTML = '';

                genreInput.value
                    .split(',')
                    .map(value => value.trim())
                    .filter(Boolean)
                    .forEach(genre => {

                        const hidden = document.createElement('input');

                        hidden.type = 'hidden';
                        hidden.name = 'genres[]';
                        hidden.value = genre;

                        genreContainer.appendChild(hidden);
                    });
            }

            genreInput.addEventListener('input', renderGenres);
            renderGenres();
        }

        /*
        |--------------------------------------------------------------------------
        | SÉLECTEUR DE MÉDIATHÈQUE
        |--------------------------------------------------------------------------
        */

        const fields = {
            profile: {
                id: 'selected_profile_media_id',
                preview: 'profile-media-preview',
                placeholder: 'profile-media-placeholder',
                alt: 'profile_image_alt',
                remove: 'remove_profile_media',
                removeButton: 'remove-profile-media',
                modal: 'artistProfileMediaModal'
            },

            cover: {
                id: 'selected_cover_media_id',
                preview: 'cover-media-preview',
                placeholder: 'cover-media-placeholder',
                alt: 'cover_image_alt',
                remove: 'remove_cover_media',
                removeButton: 'remove-cover-media',
                modal: 'artistCoverMediaModal'
            }
        };

        function updatePreview(type, url) {

            const config = fields[type];

            const preview = document.getElementById(config.preview);
            const placeholder = document.getElementById(config.placeholder);

            if (!preview || !placeholder) {
                return;
            }

            if (url) {
                preview.src = url;
                preview.classList.remove('d-none');
                placeholder.classList.add('d-none');
            } else {
                preview.removeAttribute('src');
                preview.classList.add('d-none');
                placeholder.classList.remove('d-none');
            }
        }

        /*
        |--------------------------------------------------------------------------
        | SÉLECTION D'UNE IMAGE
        |--------------------------------------------------------------------------
        */

        document.querySelectorAll('[data-artist-media-select]').forEach(button => {

            button.addEventListener('click', function() {

                const type = this.dataset.target;
                const config = fields[type];

                if (!config) {
                    return;
                }

                document.getElementById(config.id).value = this.dataset.mediaId;
                document.getElementById(config.remove).value = '0';

                updatePreview(type, this.dataset.mediaUrl);

                const altInput = document.getElementById(config.alt);

                if (altInput && !altInput.value.trim()) {
                    altInput.value = this.dataset.mediaAlt || this.dataset.mediaTitle || '';
                }

                const modalElement = document.getElementById(config.modal);

                if (modalElement && window.bootstrap) {
                    const modal = bootstrap.Modal.getInstance(modalElement);

                    if (modal) {
                        modal.hide();
                    }
                }
            });
        });

        /*
        |--------------------------------------------------------------------------
        | RETIRER UNE IMAGE
        |--------------------------------------------------------------------------
        */

        Object.entries(fields).forEach(([type, config]) => {

            const removeButton = document.getElementById(config.removeButton);

            if (!removeButton) {
                return;
            }

            removeButton.addEventListener('click', function() {

                document.getElementById(config.id).value = '';
                document.getElementById(config.remove).value = '1';

                const altInput = document.getElementById(config.alt);

                if (altInput) {
                    altInput.value = '';
                }

                updatePreview(type, null);
            });
        });

    });
</script>
