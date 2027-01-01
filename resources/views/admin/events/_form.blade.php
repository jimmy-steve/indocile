@php
    $isEdit = isset($event) && $event->exists;

    $selectedCategories = old('category_ids', $isEdit ? $event->categories->pluck('id')->all() : []);

    $selectedArtists = old('artist_ids', $isEdit ? $event->artists->pluck('id')->all() : []);

    $timezone = old('timezone', $event->timezone ?? 'America/Toronto');

    $startValue = old(
        'starts_at',
        $isEdit && $event->starts_at
            ? $event->starts_at->copy()->timezone($timezone)->format('Y-m-d\TH:i')
            : now($timezone)->format('Y-m-d\TH:i'),
    );

    $endValue = old(
        'ends_at',
        $isEdit && $event->ends_at ? $event->ends_at->copy()->timezone($timezone)->format('Y-m-d\TH:i') : '',
    );
@endphp

<form method="POST" action="{{ $isEdit ? route('admin.events.update', $event) : route('admin.events.store') }}"
    enctype="multipart/form-data">

    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Certains champs doivent être corrigés :</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- IDENTITÉ --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <strong><i class="bi bi-card-heading text-danger me-2"></i>IDENTITÉ DE L'ÉVÉNEMENT</strong>
        </div>

        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label fw-bold">Nom de l'événement *</label>
                    <input type="text" name="name" class="form-control"
                        value="{{ old('name', $event->name ?? '') }}" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-bold">Slug URL</label>
                    <input type="text" name="slug" class="form-control"
                        value="{{ old('slug', $event->slug ?? '') }}" placeholder="Généré automatiquement si vide">
                </div>

                <div class="col-12">
                    <label class="form-label fw-bold">Sous-titre</label>
                    <input type="text" name="subtitle" class="form-control"
                        value="{{ old('subtitle', $event->subtitle ?? '') }}">
                </div>

                <div class="col-12">
                    <label class="form-label fw-bold">Description</label>
                    <textarea name="description" rows="7" class="form-control"
                        placeholder="Présente l'événement, sa programmation et son contexte...">{{ old('description', $event->description ?? '') }}</textarea>
                </div>
            </div>
        </div>
    </div>

    {{-- DATES --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <strong><i class="bi bi-clock text-danger me-2"></i>DATE ET HORAIRE</strong>
        </div>

        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-bold">Début *</label>
                    <input type="datetime-local" name="starts_at" class="form-control" value="{{ $startValue }}"
                        required>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-bold">Fin</label>
                    <input type="datetime-local" name="ends_at" class="form-control" value="{{ $endValue }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-bold">Fuseau horaire *</label>
                    <select name="timezone" class="form-select" required>
                        <option value="America/Toronto" @selected($timezone === 'America/Toronto')>
                            Heure de l'Est — Québec / Montréal
                        </option>
                        <option value="America/Vancouver" @selected($timezone === 'America/Vancouver')>
                            Heure du Pacifique
                        </option>
                        <option value="America/Edmonton" @selected($timezone === 'America/Edmonton')>
                            Heure des Rocheuses
                        </option>
                        <option value="America/Winnipeg" @selected($timezone === 'America/Winnipeg')>
                            Heure du Centre
                        </option>
                        <option value="America/Halifax" @selected($timezone === 'America/Halifax')>
                            Heure de l'Atlantique
                        </option>
                        <option value="UTC" @selected($timezone === 'UTC')>
                            UTC
                        </option>
                    </select>
                </div>

                <div class="col-md-6 d-flex align-items-end">
                    <div class="form-check form-switch mb-2">
                        <input type="hidden" name="is_all_day" value="0">
                        <input type="checkbox" name="is_all_day" value="1" class="form-check-input" id="is_all_day"
                            @checked(old('is_all_day', $event->is_all_day ?? false))>
                        <label class="form-check-label fw-bold" for="is_all_day">
                            Événement toute la journée
                        </label>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- LIEU --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <strong><i class="bi bi-geo-alt text-danger me-2"></i>LIEU ET LOCALISATION</strong>
        </div>

        <div class="card-body">
            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label fw-bold">Lieu du répertoire indépendant</label>
                    <select name="directory_entry_id" class="form-select">
                        <option value="">Aucun lieu associé — saisie manuelle</option>
                        @foreach ($venues as $venue)
                            <option value="{{ $venue->id }}" @selected(old('directory_entry_id', $event->directory_entry_id ?? '') == $venue->id)>
                                {{ $venue->name }} — {{ $venue->city }}
                            </option>
                        @endforeach
                    </select>
                    <div class="form-text">
                        Si un lieu est sélectionné, ses coordonnées seront copiées dans l'événement.
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-bold">Nom du lieu</label>
                    <input type="text" name="venue_name" class="form-control"
                        value="{{ old('venue_name', $event->venue_name ?? '') }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-bold">Adresse</label>
                    <input type="text" name="venue_address" class="form-control"
                        value="{{ old('venue_address', $event->venue_address ?? '') }}">
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-bold">Ville</label>
                    <input type="text" name="city" class="form-control"
                        value="{{ old('city', $event->city ?? '') }}">
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-bold">Région</label>
                    <input type="text" name="region" class="form-control"
                        value="{{ old('region', $event->region ?? 'Québec') }}">
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-bold">Pays *</label>
                    <input type="text" name="country" class="form-control"
                        value="{{ old('country', $event->country ?? 'Canada') }}" required>
                </div>
            </div>
        </div>
    </div>

    {{-- PROGRAMMATION --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <strong><i class="bi bi-music-note-list text-danger me-2"></i>PROGRAMMATION ET CATÉGORIES</strong>
        </div>

        <div class="card-body">
            <div class="mb-4">
                <label class="form-label fw-bold">Catégories</label>
                <div class="row g-2">
                    @forelse($categories as $category)
                        <div class="col-md-4 col-lg-3">
                            <label class="border rounded p-2 w-100 h-100">
                                <input type="checkbox" name="category_ids[]" value="{{ $category->id }}"
                                    @checked(in_array($category->id, $selectedCategories))>
                                <span class="ms-1">{{ $category->name }}</span>
                            </label>
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="alert alert-warning mb-0">
                                Aucune catégorie disponible. Il faudra créer les catégories avant de les associer.
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>

            <hr>

            <div>
                <label class="form-label fw-bold">Artistes et groupes participants</label>
                <select name="artist_ids[]" class="form-select" multiple size="7">
                    @foreach ($artists as $artist)
                        <option value="{{ $artist->id }}" @selected(in_array($artist->id, $selectedArtists))>
                            {{ $artist->name }}
                        </option>
                    @endforeach
                </select>
                <div class="form-text">
                    Maintiens Ctrl (Windows) ou Cmd (Mac) pour sélectionner plusieurs artistes.
                </div>
            </div>
        </div>
    </div>

    {{-- ADMISSION --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <strong><i class="bi bi-ticket-perforated text-danger me-2"></i>ADMISSION ET BILLETTERIE</strong>
        </div>

        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label fw-bold">Type d'admission *</label>
                    <select name="admission_type" id="admission_type" class="form-select" required>
                        <option value="free" @selected(old('admission_type', $event->admission_type ?? 'free') === 'free')>
                            Gratuit
                        </option>
                        <option value="paid" @selected(old('admission_type', $event->admission_type ?? '') === 'paid')>
                            Payant
                        </option>
                        <option value="donation" @selected(old('admission_type', $event->admission_type ?? '') === 'donation')>
                            Contribution volontaire
                        </option>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-bold">Prix ($ CAD)</label>
                    <input type="number" name="price" class="form-control" min="0" step="0.01"
                        value="{{ old('price', $event->price ?? '') }}" placeholder="Ex. : 25.00">
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-bold">Devise</label>
                    <input type="text" name="currency" class="form-control" maxlength="3"
                        value="{{ old('currency', $event->currency ?? 'CAD') }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-bold">Lien de billetterie</label>
                    <input type="url" name="ticket_url" class="form-control"
                        value="{{ old('ticket_url', $event->ticket_url ?? '') }}" placeholder="https://...">
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-bold">Site Web de l'événement</label>
                    <input type="url" name="website" class="form-control"
                        value="{{ old('website', $event->website ?? '') }}" placeholder="https://...">
                </div>
            </div>
        </div>
    </div>

    {{-- IMAGES --}}

    {{-- MÉDIATHÈQUE / AFFICHAGE --}}
    @php
        $posterMediaId = old('selected_poster_media_id', $selectedPosterMedia?->id);
        $coverMediaId = old('selected_cover_media_id', $selectedCoverMedia?->id);

        $posterPreview =
            $selectedPosterMedia?->url ?? ($event?->poster ? Storage::disk('public')->url($event->poster) : null);

        $coverPreview =
            $selectedCoverMedia?->url ??
            ($event?->cover_image ? Storage::disk('public')->url($event->cover_image) : null);

        $coverAlt = old('cover_image_alt', $event?->cover_image_alt ?? ($selectedCoverMedia?->alt_text ?? ''));
    @endphp

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <strong>
                <i class="bi bi-images text-danger me-2"></i>
                MÉDIATHÈQUE / AFFICHAGE
            </strong>
        </div>

        <div class="card-body">

            <input type="hidden" name="selected_poster_media_id" id="selected_poster_media_id"
                value="{{ $posterMediaId }}">

            <input type="hidden" name="selected_cover_media_id" id="selected_cover_media_id"
                value="{{ $coverMediaId }}">

            <input type="hidden" name="remove_poster_media" id="remove_poster_media" value="0">

            <input type="hidden" name="remove_cover_media" id="remove_cover_media" value="0">

            <div class="row g-4">

                {{-- AFFICHE --}}
                <div class="col-lg-6">

                    <div class="event-media-card">

                        <span class="event-media-kicker">01 / AFFICHE</span>

                        <h5>Affiche officielle</h5>

                        <div class="event-media-preview" id="posterPreview">

                            @if ($posterPreview)
                                <img src="{{ $posterPreview }}" alt="Affiche de l'événement">
                            @else
                                <div class="event-media-empty">
                                    <i class="bi bi-file-image"></i>
                                    <span>AUCUNE AFFICHE</span>
                                </div>
                            @endif

                        </div>

                        <div class="d-flex flex-wrap gap-2 mt-3">

                            <button type="button" class="btn btn-danger btn-sm event-open-media"
                                data-target="poster">
                                <i class="bi bi-images"></i>
                                Choisir une affiche
                            </button>

                            <button type="button" class="btn btn-outline-secondary btn-sm event-remove-media"
                                data-target="poster" {{ $posterPreview ? '' : 'disabled' }}>
                                <i class="bi bi-trash3"></i>
                                Retirer
                            </button>

                        </div>

                    </div>

                </div>

                {{-- COUVERTURE --}}
                <div class="col-lg-6">

                    <div class="event-media-card">

                        <span class="event-media-kicker">02 / COUVERTURE</span>

                        <h5>Image de couverture</h5>

                        <div class="event-media-preview" id="coverPreview">

                            @if ($coverPreview)
                                <img src="{{ $coverPreview }}" alt="{{ $coverAlt ?: 'Couverture de l’événement' }}">
                            @else
                                <div class="event-media-empty">
                                    <i class="bi bi-card-image"></i>
                                    <span>AUCUNE COUVERTURE</span>
                                </div>
                            @endif

                        </div>

                        <div class="d-flex flex-wrap gap-2 mt-3">

                            <button type="button" class="btn btn-danger btn-sm event-open-media"
                                data-target="cover">
                                <i class="bi bi-images"></i>
                                Choisir une couverture
                            </button>

                            <button type="button" class="btn btn-outline-secondary btn-sm event-remove-media"
                                data-target="cover" {{ $coverPreview ? '' : 'disabled' }}>
                                <i class="bi bi-trash3"></i>
                                Retirer
                            </button>

                        </div>

                        <div class="mt-3">
                            <label for="cover_image_alt" class="form-label fw-bold">
                                Texte alternatif de la couverture
                            </label>

                            <input type="text" name="cover_image_alt" id="cover_image_alt" class="form-control"
                                maxlength="255" value="{{ $coverAlt }}"
                                placeholder="Décrivez l'image de couverture">
                        </div>

                    </div>

                </div>

            </div>

            <div class="alert alert-light border small mt-4 mb-0">
                <i class="bi bi-info-circle text-danger me-1"></i>
                Les images sélectionnées restent dans la médiathèque.
                Les retirer de cet événement ne supprime pas les fichiers.
            </div>

            <div class="mt-3">
                <a href="{{ route('admin.media.index') }}" target="_blank" class="btn btn-outline-dark btn-sm">
                    <i class="bi bi-box-arrow-up-right"></i>
                    Ouvrir la médiathèque
                </a>
            </div>

        </div>
    </div>

    {{-- MODALE COMMUNE --}}
    <div class="modal fade" id="eventMediaModal" tabindex="-1" aria-labelledby="eventMediaModalLabel"
        aria-hidden="true">

        <div class="modal-dialog modal-xl modal-dialog-scrollable">

            <div class="modal-content">

                <div class="modal-header">
                    <div>
                        <span class="event-media-kicker">INDOCILE / MÉDIATHÈQUE</span>
                        <h5 class="modal-title" id="eventMediaModalLabel">
                            Choisir une image
                        </h5>
                    </div>

                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                </div>

                <div class="modal-body">

                    @if ($mediaLibrary->isNotEmpty())

                        <div class="event-media-grid">

                            @foreach ($mediaLibrary as $media)
                                <button type="button" class="event-media-item" data-media-id="{{ $media->id }}"
                                    data-media-url="{{ $media->url }}"
                                    data-media-alt="{{ $media->alt_text ?? '' }}">

                                    <div class="event-media-thumbnail">
                                        <img src="{{ $media->url }}" alt="{{ $media->alt_text ?: $media->title }}"
                                            loading="lazy">

                                        <span class="event-media-check">
                                            <i class="bi bi-check-lg"></i>
                                        </span>
                                    </div>

                                    <span class="event-media-title">
                                        {{ $media->title }}
                                    </span>

                                    <small>{{ $media->formatted_size }}</small>

                                </button>
                            @endforeach

                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="bi bi-images fs-1 text-danger"></i>
                            <h5 class="mt-3">Aucune image disponible</h5>
                            <p class="text-muted">
                                Ajoutez des images à la médiathèque pour les utiliser ici.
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
        .event-media-card {
            height: 100%;
            padding: 20px;
            background: #f5f0e8;
            border: 1px solid #ded5c8;
        }

        .event-media-kicker {
            display: block;
            color: #d62839;
            font-size: .7rem;
            font-weight: 900;
            letter-spacing: .12em;
            margin-bottom: 8px;
        }

        .event-media-card h5 {
            font-weight: 900;
            text-transform: uppercase;
            margin-bottom: 16px;
        }

        .event-media-preview {
            width: 100%;
            height: 260px;
            background: #171717;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .event-media-preview img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .event-media-empty {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
            color: #f5f0e8;
            font-size: .8rem;
            font-weight: 900;
        }

        .event-media-empty i {
            font-size: 3rem;
            color: #e63946;
        }

        .event-media-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(145px, 1fr));
            gap: 16px;
        }

        .event-media-item {
            min-width: 0;
            padding: 0;
            border: 2px solid transparent;
            background: #f5f0e8;
            text-align: left;
            transition: .2s ease;
        }

        .event-media-item:hover,
        .event-media-item.is-selected {
            border-color: #d62839;
            transform: translateY(-2px);
        }

        .event-media-thumbnail {
            position: relative;
            aspect-ratio: 1;
            background: #171717;
            overflow: hidden;
        }

        .event-media-thumbnail img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .event-media-check {
            position: absolute;
            top: 8px;
            right: 8px;
            display: none;
            width: 28px;
            height: 28px;
            align-items: center;
            justify-content: center;
            color: white;
            background: #d62839;
            border-radius: 50%;
        }

        .event-media-item.is-selected .event-media-check {
            display: flex;
        }

        .event-media-title {
            display: block;
            padding: 9px 9px 2px;
            font-size: .8rem;
            font-weight: 800;
            overflow: hidden;
            white-space: nowrap;
            text-overflow: ellipsis;
        }

        .event-media-item small {
            display: block;
            padding: 0 9px 9px;
            color: #777;
            font-size: .7rem;
        }

        @media(max-width: 767px) {
            .event-media-preview {
                height: 220px;
            }
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const modalElement = document.getElementById('eventMediaModal');

            if (!modalElement) return;

            let activeTarget = null;

            const fields = {
                poster: {
                    input: document.getElementById('selected_poster_media_id'),
                    remove: document.getElementById('remove_poster_media'),
                    preview: document.getElementById('posterPreview')
                },
                cover: {
                    input: document.getElementById('selected_cover_media_id'),
                    remove: document.getElementById('remove_cover_media'),
                    preview: document.getElementById('coverPreview')
                }
            };

            const modal = bootstrap.Modal.getOrCreateInstance(modalElement);

            function updatePreview(target, url, alt) {
                const field = fields[target];

                field.preview.innerHTML = '';

                const image = document.createElement('img');
                image.src = url;
                image.alt = alt || 'Image de l’événement';

                field.preview.appendChild(image);

                const removeButton = document.querySelector(
                    '.event-remove-media[data-target="' + target + '"]'
                );

                if (removeButton) removeButton.disabled = false;
            }

            document.querySelectorAll('.event-open-media').forEach(button => {
                button.addEventListener('click', function() {
                    activeTarget = this.dataset.target;

                    document.querySelectorAll('.event-media-item').forEach(item => {
                        item.classList.remove('is-selected');

                        if (item.dataset.mediaId === fields[activeTarget].input.value) {
                            item.classList.add('is-selected');
                        }
                    });

                    modal.show();
                });
            });

            document.querySelectorAll('.event-media-item').forEach(item => {
                item.addEventListener('click', function() {

                    if (!activeTarget) return;

                    const target = activeTarget;
                    const field = fields[target];

                    field.input.value = this.dataset.mediaId;
                    field.remove.value = '0';

                    updatePreview(
                        target,
                        this.dataset.mediaUrl,
                        this.dataset.mediaAlt
                    );

                    if (target === 'cover') {
                        const altInput = document.getElementById('cover_image_alt');

                        if (!altInput.value.trim()) {
                            altInput.value = this.dataset.mediaAlt;
                        }
                    }

                    document.querySelectorAll('.event-media-item').forEach(element => {
                        element.classList.remove('is-selected');
                    });

                    this.classList.add('is-selected');

                    modal.hide();
                });
            });

            document.querySelectorAll('.event-remove-media').forEach(button => {
                button.addEventListener('click', function() {

                    const target = this.dataset.target;
                    const field = fields[target];

                    field.input.value = '';
                    field.remove.value = '1';

                    field.preview.innerHTML = `
                <div class="event-media-empty">
                    <i class="bi bi-file-image"></i>
                    <span>AUCUNE IMAGE</span>
                </div>
            `;

                    this.disabled = true;

                    if (target === 'cover') {
                        document.getElementById('cover_image_alt').value = '';
                    }

                    document.querySelectorAll('.event-media-item').forEach(item => {
                        item.classList.remove('is-selected');
                    });
                });
            });

        });
    </script>


    {{-- PUBLICATION --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <strong><i class="bi bi-broadcast text-danger me-2"></i>PUBLICATION</strong>
        </div>

        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-bold">Statut *</label>
                    <select name="status" class="form-select" required>
                        <option value="draft" @selected(old('status', $event->status ?? 'draft') === 'draft')>
                            Brouillon
                        </option>
                        <option value="published" @selected(old('status', $event->status ?? '') === 'published')>
                            Publié
                        </option>
                        <option value="cancelled" @selected(old('status', $event->status ?? '') === 'cancelled')>
                            Annulé
                        </option>
                        <option value="archived" @selected(old('status', $event->status ?? '') === 'archived')>
                            Archivé
                        </option>
                    </select>
                </div>

                <div class="col-md-6 d-flex align-items-end">
                    <div class="form-check form-switch mb-2">
                        <input type="hidden" name="is_featured" value="0">
                        <input type="checkbox" name="is_featured" value="1" class="form-check-input"
                            id="is_featured" @checked(old('is_featured', $event->is_featured ?? false))>
                        <label class="form-check-label fw-bold" for="is_featured">
                            Mettre cet événement à la une
                        </label>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-between flex-wrap gap-2 mb-5">
        <a href="{{ route('admin.events.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Retour
        </a>

        <button type="submit" class="btn btn-danger fw-bold px-4">
            <i class="bi bi-check-lg me-1"></i>
            {{ $isEdit ? 'ENREGISTRER LES MODIFICATIONS' : 'CRÉER L’ÉVÉNEMENT' }}
        </button>
    </div>
</form>
