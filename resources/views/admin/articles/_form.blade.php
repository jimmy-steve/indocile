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
        <div class="ind-admin-panel mb-4">
            <div class="ind-admin-panel-heading">
                IMAGE À LA UNE
            </div>

            <div class="p-4">

                @if ($editing && $article->featured_image)
                    <img src="{{ asset('storage/' . $article->featured_image) }}" class="img-fluid mb-3"
                        alt="{{ $article->featured_image_alt }}">
                @endif

                <input type="file" name="featured_image" class="form-control" accept="image/*">

                <div class="form-text">
                    JPG, PNG ou WebP. Maximum 5 Mo.
                </div>

                <div class="mt-3">
                    <label class="form-label fw-bold">Texte alternatif</label>
                    <input type="text" name="featured_image_alt" class="form-control"
                        value="{{ old('featured_image_alt', $article->featured_image_alt ?? '') }}">
                </div>

            </div>
        </div>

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
