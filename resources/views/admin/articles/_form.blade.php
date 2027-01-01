@php
    $editing = isset($article);
@endphp

@include('admin.partials.form-errors')

<div class="row g-4">

    {{-- CONTENU PRINCIPAL --}}
    <div class="col-xl-8">

        <div class="ind-admin-panel mb-4">
            <div class="ind-admin-panel-heading">
                CONTENU DE L'ARTICLE
            </div>

            <div class="p-4">

                <div class="mb-3">
                    <label class="form-label fw-bold">Titre *</label>
                    <input type="text" name="title" class="form-control form-control-lg"
                        value="{{ old('title', $article->title ?? '') }}" required
                        placeholder="Le titre de ton article">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Sous-titre</label>
                    <input type="text" name="subtitle" class="form-control"
                        value="{{ old('subtitle', $article->subtitle ?? '') }}"
                        placeholder="Une phrase pour accompagner le titre">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Extrait</label>
                    <textarea name="excerpt" class="form-control" rows="3" maxlength="1000" placeholder="Un aperçu de l'article...">{{ old('excerpt', $article->excerpt ?? '') }}</textarea>
                    <div class="form-text">
                        Présentation courte utilisée dans les listes et aperçus.
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Contenu *</label>
                    <textarea name="body" class="form-control" rows="22" required
                        placeholder="Écris quelque chose qui mérite d'être lu...">{{ old('body', $article->body ?? '') }}</textarea>
                </div>

            </div>
        </div>

        {{-- SEO --}}
        <div class="ind-admin-panel mb-4">
            <div class="ind-admin-panel-heading">
                RÉFÉRENCEMENT / SEO
            </div>

            <div class="p-4">
                <div class="mb-3">
                    <label class="form-label fw-bold">Titre SEO</label>
                    <input type="text" name="seo_title" class="form-control" maxlength="255"
                        value="{{ old('seo_title', $article->seo_title ?? '') }}">
                </div>

                <div>
                    <label class="form-label fw-bold">Description SEO</label>
                    <textarea name="seo_description" class="form-control" rows="3" maxlength="500">{{ old('seo_description', $article->seo_description ?? '') }}</textarea>
                </div>
            </div>
        </div>

    </div>

    {{-- PARAMÈTRES --}}
    <div class="col-xl-4">

        <div class="ind-admin-panel mb-4">
            <div class="ind-admin-panel-heading">
                PUBLICATION
            </div>

            <div class="p-4">

                <div class="mb-3">
                    <label class="form-label fw-bold">Statut *</label>
                    <select name="status" class="form-select" required>
                        @foreach ($statuses as $value => $label)
                            <option value="{{ $value }}" @selected(old('status', $article->status ?? 'draft') === $value)>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Date de publication</label>
                    <input type="datetime-local" name="published_at" class="form-control"
                        value="{{ old('published_at', isset($article->published_at) ? $article->published_at->format('Y-m-d\TH:i') : '') }}">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Date de programmation</label>
                    <input type="datetime-local" name="scheduled_at" class="form-control"
                        value="{{ old('scheduled_at', isset($article->scheduled_at) ? $article->scheduled_at->format('Y-m-d\TH:i') : '') }}">
                </div>

                <div class="form-check mb-3">
                    <input type="checkbox" name="is_featured" value="1" class="form-check-input" id="is_featured"
                        @checked(old('is_featured', $article->is_featured ?? false))>

                    <label class="form-check-label" for="is_featured">
                        Mettre en vedette
                    </label>
                </div>

                <div class="form-check">
                    <input type="checkbox" name="allow_comments" value="1" class="form-check-input"
                        id="allow_comments" @checked(old('allow_comments', $article->allow_comments ?? true))>

                    <label class="form-check-label" for="allow_comments">
                        Autoriser les commentaires
                    </label>
                </div>

            </div>
        </div>

        {{-- CATÉGORIE --}}
        <div class="ind-admin-panel mb-4">
            <div class="ind-admin-panel-heading">
                CATÉGORIE
            </div>

            <div class="p-4">
                <select name="category_id" class="form-select">
                    <option value="">Sans catégorie</option>

                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) old('category_id', $article->category_id ?? '') === (string) $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        {{-- ÉTIQUETTES --}}
        <div class="ind-admin-panel mb-4">
            <div class="ind-admin-panel-heading">
                ÉTIQUETTES
            </div>

            <div class="p-4">
                @php
                    $selectedTags = old('tags', isset($article) ? $article->tags->pluck('id')->all() : []);
                @endphp

                @forelse($tags as $tag)
                    <div class="form-check mb-2">
                        <input type="checkbox" name="tags[]" value="{{ $tag->id }}" class="form-check-input"
                            id="tag-{{ $tag->id }}" @checked(in_array($tag->id, $selectedTags))>

                        <label class="form-check-label" for="tag-{{ $tag->id }}">
                            {{ $tag->name }}
                        </label>
                    </div>
                @empty
                    <p class="text-muted small mb-0">
                        Aucune étiquette disponible.
                        <a href="{{ route('admin.tags.create') }}">En créer une</a>.
                    </p>
                @endforelse
            </div>
        </div>

        {{-- IMAGE --}}

        {{-- IMAGE PRINCIPALE / MÉDIATHÈQUE --}}
        <div class="ind-admin-panel mb-4">

            <div class="ind-admin-panel-heading d-flex justify-content-between align-items-center">
                IMAGE À LA UNE
                <span class="badge bg-danger">MÉDIATHÈQUE</span>
            </div>

            <div class="p-4">

                <input type="hidden" name="selected_media_id" id="selected_media_id"
                    value="{{ old('selected_media_id', $selectedFeaturedMedia?->id) }}">

                <div id="featured-media-preview" class="mb-3">

                    @if ($selectedFeaturedMedia)
                        <img src="{{ $selectedFeaturedMedia->url }}" class="img-fluid w-100"
                            style="max-height:240px;object-fit:cover;" alt="{{ $selectedFeaturedMedia->alt_text }}">
                        <div class="small text-muted mt-2">
                            Image sélectionnée dans la médiathèque
                        </div>
                    @elseif($editing && $article->featured_image)
                        <img src="{{ asset('storage/' . $article->featured_image) }}" class="img-fluid w-100"
                            style="max-height:240px;object-fit:cover;" alt="{{ $article->featured_image_alt }}">
                        <div class="small text-muted mt-2">
                            Ancienne image de l'article
                        </div>
                    @else
                        <div class="text-center p-4 bg-light border">
                            <i class="bi bi-image text-muted fs-1"></i>
                            <p class="small text-muted mb-0 mt-2">
                                Aucune image principale sélectionnée.
                            </p>
                        </div>
                    @endif

                </div>

                <button type="button" class="btn btn-danger w-100 fw-bold" data-bs-toggle="modal"
                    data-bs-target="#articleMediaPicker">
                    <i class="bi bi-images me-2"></i>
                    CHOISIR DANS LA MÉDIATHÈQUE
                </button>

                <div class="form-text mt-2">
                    Sélectionne une image déjà importée dans INDOCILE.
                    Le fichier original ne sera pas dupliqué.
                </div>

                <div class="mt-3">
                    <label class="form-label fw-bold">
                        Texte alternatif de l'image
                    </label>

                    <input type="text" name="featured_image_alt" id="featured_image_alt" class="form-control"
                        maxlength="255"
                        value="{{ old('featured_image_alt', $article->featured_image_alt ?? $selectedFeaturedMedia?->alt_text) }}"
                        placeholder="Décris l'image pour l'accessibilité et le référencement">
                </div>

                <div class="form-check mt-3">
                    <input type="checkbox" name="remove_featured_media" value="1" class="form-check-input"
                        id="remove_featured_media">

                    <label class="form-check-label" for="remove_featured_media">
                        Retirer l'image principale de cet article
                    </label>
                </div>

            </div>
        </div>

        {{-- FENÊTRE DE SÉLECTION DES MÉDIAS --}}
        <div class="modal fade" id="articleMediaPicker" tabindex="-1" aria-labelledby="articleMediaPickerLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-xl modal-dialog-scrollable">

                <div class="modal-content">

                    <div class="modal-header bg-dark text-white">
                        <div>
                            <div class="small text-danger fw-bold">
                                INDOCILE / MÉDIATHÈQUE
                            </div>

                            <h5 class="modal-title fw-bold" id="articleMediaPickerLabel">
                                CHOISIR UNE IMAGE
                            </h5>
                        </div>

                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                            aria-label="Fermer"></button>
                    </div>

                    <div class="modal-body">

                        @if ($mediaLibrary->isNotEmpty())

                            <div class="row g-3" id="article-media-grid">

                                @foreach ($mediaLibrary as $media)
                                    <div class="col-6 col-md-4 col-lg-3">

                                        <button type="button"
                                            class="article-media-option w-100 text-start border bg-white p-2"
                                            data-media-id="{{ $media->id }}" data-media-url="{{ $media->url }}"
                                            data-media-title="{{ $media->title ?: $media->original_name }}"
                                            data-media-alt="{{ $media->alt_text }}">

                                            <img src="{{ $media->url }}"
                                                alt="{{ $media->alt_text ?: $media->original_name }}" class="w-100"
                                                style="height:145px;object-fit:cover;" loading="lazy">

                                            <span class="d-block small fw-bold mt-2 text-dark text-truncate">
                                                {{ $media->title ?: $media->original_name }}
                                            </span>

                                            <span class="d-block text-muted" style="font-size:.7rem;">
                                                {{ $media->formatted_size }}
                                            </span>

                                        </button>

                                    </div>
                                @endforeach

                            </div>
                        @else
                            <div class="text-center py-5">
                                <i class="bi bi-images fs-1 text-muted"></i>

                                <h5 class="fw-bold mt-3">
                                    TA MÉDIATHÈQUE EST VIDE
                                </h5>

                                <p class="text-muted">
                                    Importe d'abord des images dans la médiathèque.
                                </p>

                                <a href="{{ route('admin.media.create') }}" class="btn btn-danger">
                                    <i class="bi bi-cloud-arrow-up me-2"></i>
                                    IMPORTER DES IMAGES
                                </a>
                            </div>

                        @endif

                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                            ANNULER
                        </button>
                    </div>

                </div>
            </div>
        </div>

        <style>
            .article-media-option {
                transition: .2s ease;
            }

            .article-media-option:hover {
                border-color: #c62828 !important;
                box-shadow: 0 4px 15px rgba(0, 0, 0, .10);
                transform: translateY(-2px);
            }

            .article-media-option.selected {
                border: 3px solid #c62828 !important;
                background: #fff5f5 !important;
            }
        </style>

        <script>
            document.addEventListener('DOMContentLoaded', function() {

                const mediaInput = document.getElementById('selected_media_id');
                const preview = document.getElementById('featured-media-preview');
                const altInput = document.getElementById('featured_image_alt');
                const removeCheckbox = document.getElementById('remove_featured_media');

                const options = document.querySelectorAll('.article-media-option');

                options.forEach(option => {

                    option.addEventListener('click', function() {

                        const mediaId = this.dataset.mediaId;
                        const mediaUrl = this.dataset.mediaUrl;
                        const mediaTitle = this.dataset.mediaTitle;
                        const mediaAlt = this.dataset.mediaAlt || '';

                        mediaInput.value = mediaId;

                        if (removeCheckbox) {
                            removeCheckbox.checked = false;
                        }

                        if (altInput && !altInput.value) {
                            altInput.value = mediaAlt;
                        }

                        preview.innerHTML = `
                <img
                    src="${mediaUrl}"
                    class="img-fluid w-100"
                    style="max-height:240px;object-fit:cover;"
                    alt=""
                >
                <div class="small text-success fw-bold mt-2">
                    <i class="bi bi-check-circle-fill me-1"></i>
                    ${this.dataset.mediaTitle}
                </div>
            `;

                        options.forEach(item => item.classList.remove('selected'));
                        this.classList.add('selected');

                        const modalElement = document.getElementById('articleMediaPicker');
                        const modal = bootstrap.Modal.getInstance(modalElement);

                        if (modal) {
                            modal.hide();
                        }
                    });
                });

                if (removeCheckbox) {
                    removeCheckbox.addEventListener('change', function() {
                        if (this.checked) {
                            mediaInput.value = '';
                            preview.innerHTML = `
                    <div class="text-center p-4 bg-light border">
                        <i class="bi bi-image text-muted fs-1"></i>
                        <p class="small text-muted mb-0 mt-2">
                            L'image principale sera retirée de cet article.
                        </p>
                    </div>
                `;
                        }
                    });
                }

            });
        </script>


    </div>

</div>

<div class="d-flex justify-content-between flex-wrap gap-2 mt-4">
    <a href="{{ route('admin.articles.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>
        Retour
    </a>

    <button type="submit" class="btn btn-danger px-4">
        <i class="bi bi-save me-1"></i>
        {{ $editing ? 'ENREGISTRER LES MODIFICATIONS' : 'CRÉER L’ARTICLE' }}
    </button>
</div>
