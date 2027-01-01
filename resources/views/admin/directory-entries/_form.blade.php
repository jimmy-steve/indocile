@php
    $isEdit = isset($entry);

    $selectedCategories = old('category_ids', $isEdit ? $entry->categories->pluck('id')->all() : []);

    $socialLinks = old('social_links', $isEdit ? $entry->social_links ?? [] : []);

    $logoMedia = $selectedLogoMedia ?? ($isEdit ? $entry->mediaCollection('logo')->first() : null);

    $coverMedia = $selectedCoverMedia ?? ($isEdit ? $entry->mediaCollection('cover')->first() : null);

    $logoUrl = $logoMedia?->url ?? ($isEdit && $entry->logo ? asset('storage/' . $entry->logo) : null);

    $coverUrl = $coverMedia?->url ?? ($isEdit && $entry->cover_image ? asset('storage/' . $entry->cover_image) : null);
@endphp

<form action="{{ $isEdit ? route('admin.directory-entries.update', $entry) : route('admin.directory-entries.store') }}"
    method="POST" enctype="multipart/form-data">
    @csrf

    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="row g-4">

        {{-- INFORMATIONS GÉNÉRALES --}}
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-dark text-white fw-bold">
                    <i class="bi bi-card-text me-2"></i> IDENTITÉ DE LA FICHE
                </div>

                <div class="card-body">
                    <div class="mb-3">
                        <label for="name" class="form-label fw-bold">NOM *</label>
                        <input type="text" id="name" name="name"
                            class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name', $entry->name ?? '') }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="subtitle" class="form-label fw-bold">SOUS-TITRE</label>
                        <input type="text" id="subtitle" name="subtitle" class="form-control"
                            value="{{ old('subtitle', $entry->subtitle ?? '') }}"
                            placeholder="Ex. : Salle de spectacle indépendante">
                    </div>

                    <div class="mb-3">
                        <label for="slug" class="form-label fw-bold">ADRESSE WEB / SLUG</label>
                        <input type="text" id="slug" name="slug" class="form-control"
                            value="{{ old('slug', $entry->slug ?? '') }}"
                            placeholder="Généré automatiquement si laissé vide">
                        <small class="text-muted">Identifiant utilisé dans l'adresse de la fiche publique.</small>
                    </div>

                    <div class="mb-0">
                        <label for="description" class="form-label fw-bold">DESCRIPTION *</label>
                        <textarea id="description" name="description" rows="8"
                            class="form-control @error('description') is-invalid @enderror" required
                            placeholder="Présentez cette organisation, ce lieu ou cette ressource...">{{ old('description', $entry->description ?? '') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- COORDONNÉES --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-dark text-white fw-bold">
                    <i class="bi bi-geo-alt me-2"></i> COORDONNÉES
                </div>

                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="website" class="form-label fw-bold">SITE WEB</label>
                            <input type="url" id="website" name="website" class="form-control"
                                value="{{ old('website', $entry->website ?? '') }}" placeholder="https://exemple.ca">
                        </div>

                        <div class="col-md-6">
                            <label for="email" class="form-label fw-bold">COURRIEL</label>
                            <input type="email" id="email" name="email" class="form-control"
                                value="{{ old('email', $entry->email ?? '') }}">
                        </div>

                        <div class="col-md-6">
                            <label for="phone" class="form-label fw-bold">TÉLÉPHONE</label>
                            <input type="text" id="phone" name="phone" class="form-control"
                                value="{{ old('phone', $entry->phone ?? '') }}">
                        </div>

                        <div class="col-md-6">
                            <label for="address" class="form-label fw-bold">ADRESSE</label>
                            <input type="text" id="address" name="address" class="form-control"
                                value="{{ old('address', $entry->address ?? '') }}">
                        </div>

                        <div class="col-md-4">
                            <label for="city" class="form-label fw-bold">VILLE</label>
                            <input type="text" id="city" name="city" class="form-control"
                                value="{{ old('city', $entry->city ?? '') }}">
                        </div>

                        <div class="col-md-4">
                            <label for="region" class="form-label fw-bold">RÉGION</label>
                            <input type="text" id="region" name="region" class="form-control"
                                value="{{ old('region', $entry->region ?? '') }}">
                        </div>

                        <div class="col-md-4">
                            <label for="country" class="form-label fw-bold">PAYS</label>
                            <input type="text" id="country" name="country" class="form-control"
                                value="{{ old('country', $entry->country ?? 'Canada') }}">
                        </div>
                    </div>
                </div>
            </div>

            {{-- RÉSEAUX SOCIAUX --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-dark text-white fw-bold">
                    <i class="bi bi-share me-2"></i> PRÉSENCE EN LIGNE
                </div>

                <div class="card-body">
                    @foreach (['facebook' => 'Facebook', 'instagram' => 'Instagram', 'youtube' => 'YouTube', 'bandcamp' => 'Bandcamp', 'other' => 'Autre lien'] as $key => $label)
                        <div class="mb-3">
                            <label for="social_{{ $key }}" class="form-label fw-bold">
                                {{ strtoupper($label) }}
                            </label>
                            <input type="url" id="social_{{ $key }}"
                                name="social_links[{{ $key }}]" class="form-control"
                                value="{{ $socialLinks[$key] ?? '' }}" placeholder="https://">
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- PUBLICATION ET MÉDIAS --}}
        <div class="col-lg-4">

            {{-- PUBLICATION --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-dark text-white fw-bold">
                    <i class="bi bi-sliders me-2"></i> PUBLICATION
                </div>

                <div class="card-body">
                    <div class="mb-3">
                        <label for="status" class="form-label fw-bold">STATUT *</label>
                        <select name="status" id="status" class="form-select" required>
                            <option value="draft" @selected(old('status', $entry->status ?? 'draft') === 'draft')>Brouillon</option>
                            <option value="published" @selected(old('status', $entry->status ?? '') === 'published')>Publié</option>
                            <option value="archived" @selected(old('status', $entry->status ?? '') === 'archived')>Archivé</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="published_at" class="form-label fw-bold">DATE DE PUBLICATION</label>
                        <input type="datetime-local" id="published_at" name="published_at" class="form-control"
                            value="{{ old('published_at', isset($entry) && $entry->published_at ? $entry->published_at->format('Y-m-d\TH:i') : '') }}">
                    </div>

                    <div class="form-check form-switch">
                        <input type="checkbox" name="is_featured" id="is_featured" value="1"
                            class="form-check-input" @checked(old('is_featured', $entry->is_featured ?? false))>
                        <label for="is_featured" class="form-check-label fw-bold">
                            Mettre à la une
                        </label>
                    </div>
                </div>
            </div>

            {{-- CATÉGORIES --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-dark text-white fw-bold">
                    <i class="bi bi-tags me-2"></i> CATÉGORIES
                </div>

                <div class="card-body">
                    @forelse ($categories as $category)
                        <div class="form-check mb-2">
                            <input type="checkbox" name="category_ids[]" id="category_{{ $category->id }}"
                                value="{{ $category->id }}" class="form-check-input" @checked(in_array($category->id, $selectedCategories))>
                            <label for="category_{{ $category->id }}" class="form-check-label">
                                {{ $category->name }}
                            </label>
                        </div>
                    @empty
                        <p class="text-muted mb-0">
                            Aucune catégorie disponible.
                            <a href="{{ route('admin.directory-categories.create') }}">En créer une</a>.
                        </p>
                    @endforelse

                    @error('category_ids')
                        <div class="text-danger small mt-2">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            {{-- LOGO --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-dark text-white fw-bold">
                    <i class="bi bi-image me-2"></i> LOGO
                </div>

                <div class="card-body">

                    <div id="directory-logo-preview" class="mb-3 text-center">
                        @if ($logoUrl)
                            <img src="{{ $logoUrl }}" class="img-fluid rounded border"
                                style="max-height:180px; object-fit:contain;" alt="Logo sélectionné">
                        @else
                            <div class="border rounded bg-light p-4 text-muted">
                                <i class="bi bi-image fs-1"></i>
                                <div class="small mt-2">Aucun logo sélectionné</div>
                            </div>
                        @endif
                    </div>

                    <input type="hidden" name="selected_logo_media_id" id="selected_logo_media_id"
                        value="{{ old('selected_logo_media_id', $logoMedia?->id) }}">

                    <button type="button" class="btn btn-outline-dark w-100 mb-2" data-bs-toggle="modal"
                        data-bs-target="#directoryLogoMediaModal">
                        <i class="bi bi-images me-1"></i>
                        CHOISIR DANS LA MÉDIATHÈQUE
                    </button>

                    <button type="button" class="btn btn-outline-danger btn-sm w-100" id="remove-directory-logo">
                        <i class="bi bi-x-circle me-1"></i>
                        RETIRER LE LOGO
                    </button>

                    <input type="hidden" name="remove_logo_media" id="remove_logo_media" value="0">

                    <hr>

                    <label class="form-label fw-bold">OU TÉLÉVERSER UN NOUVEAU LOGO</label>
                    <input type="file" name="logo" class="form-control" accept="image/*">

                    <small class="text-muted">Format carré recommandé. Maximum 5 Mo.</small>

                    @error('logo')
                        <div class="text-danger small mt-2">{{ $message }}</div>
                    @enderror

                    @error('selected_logo_media_id')
                        <div class="text-danger small mt-2">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            {{-- COUVERTURE --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-dark text-white fw-bold">
                    <i class="bi bi-card-image me-2"></i> IMAGE DE COUVERTURE
                </div>

                <div class="card-body">

                    <div id="directory-cover-preview" class="mb-3">
                        @if ($coverUrl)
                            <img src="{{ $coverUrl }}" class="img-fluid rounded border w-100"
                                style="max-height:200px; object-fit:cover;"
                                alt="{{ $entry->cover_image_alt ?? 'Couverture sélectionnée' }}">
                        @else
                            <div class="border rounded bg-light p-4 text-center text-muted">
                                <i class="bi bi-card-image fs-1"></i>
                                <div class="small mt-2">Aucune couverture sélectionnée</div>
                            </div>
                        @endif
                    </div>

                    <input type="hidden" name="selected_cover_media_id" id="selected_cover_media_id"
                        value="{{ old('selected_cover_media_id', $coverMedia?->id) }}">

                    <button type="button" class="btn btn-outline-dark w-100 mb-2" data-bs-toggle="modal"
                        data-bs-target="#directoryCoverMediaModal">
                        <i class="bi bi-images me-1"></i>
                        CHOISIR DANS LA MÉDIATHÈQUE
                    </button>

                    <button type="button" class="btn btn-outline-danger btn-sm w-100" id="remove-directory-cover">
                        <i class="bi bi-x-circle me-1"></i>
                        RETIRER LA COUVERTURE
                    </button>

                    <input type="hidden" name="remove_cover_media" id="remove_cover_media" value="0">

                    <hr>

                    <label class="form-label fw-bold">OU TÉLÉVERSER UNE NOUVELLE IMAGE</label>
                    <input type="file" name="cover_image" class="form-control mb-3" accept="image/*">

                    <label for="cover_image_alt" class="form-label fw-bold">
                        TEXTE ALTERNATIF
                    </label>

                    <input type="text" name="cover_image_alt" id="cover_image_alt" class="form-control"
                        value="{{ old('cover_image_alt', $entry->cover_image_alt ?? '') }}"
                        placeholder="Décrivez brièvement l'image">

                    <small class="text-muted">Maximum 8 Mo.</small>

                    @error('cover_image')
                        <div class="text-danger small mt-2">{{ $message }}</div>
                    @enderror

                    @error('selected_cover_media_id')
                        <div class="text-danger small mt-2">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>
    </div>

    {{-- ACTIONS --}}
    <div class="d-flex justify-content-between flex-wrap gap-2 mt-2">
        <a href="{{ route('admin.directory-entries.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> RETOUR
        </a>

        <button type="submit" class="btn btn-danger fw-bold px-4">
            <i class="bi bi-check-lg me-1"></i>
            {{ $isEdit ? 'ENREGISTRER LES MODIFICATIONS' : 'CRÉER LA FICHE' }}
        </button>
    </div>
</form>

{{-- MODALE MÉDIATHÈQUE : LOGO --}}
<div class="modal fade" id="directoryLogoMediaModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title">
                    <i class="bi bi-images me-2"></i> CHOISIR UN LOGO
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <div class="row g-3">
                    @forelse ($mediaLibrary as $media)
                        <div class="col-6 col-md-3 col-lg-2">
                            <button type="button" class="directory-media-choice w-100 border rounded p-2 bg-white"
                                data-media-id="{{ $media->id }}" data-media-url="{{ $media->url }}"
                                data-media-alt="{{ $media->alt_text ?? ($media->title ?? $media->original_name) }}"
                                data-target="logo">

                                <img src="{{ $media->url }}" class="img-fluid rounded"
                                    style="height:110px;width:100%;object-fit:contain;" alt="">

                                <div class="small text-truncate mt-2">
                                    {{ $media->title ?? $media->original_name }}
                                </div>
                            </button>
                        </div>
                    @empty
                        <div class="col-12 text-center text-muted py-5">
                            <i class="bi bi-images fs-1"></i>
                            <p class="mt-2">Aucune image disponible dans la médiathèque.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

{{-- MODALE MÉDIATHÈQUE : COUVERTURE --}}
<div class="modal fade" id="directoryCoverMediaModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title">
                    <i class="bi bi-images me-2"></i> CHOISIR UNE COUVERTURE
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <div class="row g-3">
                    @forelse ($mediaLibrary as $media)
                        <div class="col-6 col-md-3 col-lg-2">
                            <button type="button" class="directory-media-choice w-100 border rounded p-2 bg-white"
                                data-media-id="{{ $media->id }}" data-media-url="{{ $media->url }}"
                                data-media-alt="{{ $media->alt_text ?? ($media->title ?? $media->original_name) }}"
                                data-target="cover">

                                <img src="{{ $media->url }}" class="img-fluid rounded"
                                    style="height:110px;width:100%;object-fit:cover;" alt="">

                                <div class="small text-truncate mt-2">
                                    {{ $media->title ?? $media->original_name }}
                                </div>
                            </button>
                        </div>
                    @empty
                        <div class="col-12 text-center text-muted py-5">
                            <i class="bi bi-images fs-1"></i>
                            <p class="mt-2">Aucune image disponible dans la médiathèque.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .directory-media-choice {
        cursor: pointer;
        transition: .2s ease;
    }

    .directory-media-choice:hover {
        border-color: #dc3545 !important;
        transform: translateY(-3px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, .12);
    }

    .directory-media-choice.selected {
        border: 2px solid #dc3545 !important;
        background: #fff5f5 !important;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {

        document.querySelectorAll('.directory-media-choice').forEach(function(button) {
            button.addEventListener('click', function() {

                const mediaId = this.dataset.mediaId;
                const mediaUrl = this.dataset.mediaUrl;
                const mediaAlt = this.dataset.mediaAlt || '';

                if (this.dataset.target === 'logo') {
                    document.getElementById('selected_logo_media_id').value = mediaId;
                    document.getElementById('remove_logo_media').value = '0';

                    document.getElementById('directory-logo-preview').innerHTML = `
                    <img src="${mediaUrl}" class="img-fluid rounded border"
                        style="max-height:180px;object-fit:contain;" alt="">
                `;
                }

                if (this.dataset.target === 'cover') {
                    document.getElementById('selected_cover_media_id').value = mediaId;
                    document.getElementById('remove_cover_media').value = '0';

                    document.getElementById('directory-cover-preview').innerHTML = `
                    <img src="${mediaUrl}" class="img-fluid rounded border w-100"
                        style="max-height:200px;object-fit:cover;" alt="">
                `;

                    document.getElementById('cover_image_alt').value = mediaAlt;
                }

                const modalElement = this.closest('.modal');
                bootstrap.Modal.getOrCreateInstance(modalElement).hide();
            });
        });

        document.getElementById('remove-directory-logo')?.addEventListener('click', function() {
            document.getElementById('selected_logo_media_id').value = '';
            document.getElementById('remove_logo_media').value = '1';

            document.getElementById('directory-logo-preview').innerHTML = `
            <div class="border rounded bg-light p-4 text-muted text-center">
                <i class="bi bi-image fs-1"></i>
                <div class="small mt-2">Aucun logo sélectionné</div>
            </div>
        `;
        });

        document.getElementById('remove-directory-cover')?.addEventListener('click', function() {
            document.getElementById('selected_cover_media_id').value = '';
            document.getElementById('remove_cover_media').value = '1';

            document.getElementById('directory-cover-preview').innerHTML = `
            <div class="border rounded bg-light p-4 text-muted text-center">
                <i class="bi bi-card-image fs-1"></i>
                <div class="small mt-2">Aucune couverture sélectionnée</div>
            </div>
        `;
        });

    });
</script>
