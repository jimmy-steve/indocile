@php
    $editing = isset($category);
@endphp

@include('admin.partials.form-errors')

<div class="ind-admin-panel">
    <div class="ind-admin-panel-heading">
        INFORMATIONS DE LA CATÉGORIE
    </div>

    <div class="p-4">

        <div class="mb-3">
            <label class="form-label fw-bold">Nom *</label>
            <input type="text" name="name" class="form-control" required
                value="{{ old('name', $category->name ?? '') }}" placeholder="Ex. Musique indépendante">
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Identifiant URL (slug)</label>
            <input type="text" name="slug" class="form-control" value="{{ old('slug', $category->slug ?? '') }}"
                placeholder="musique-independante">
            <div class="form-text">Laisse vide pour le générer automatiquement.</div>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Description</label>
            <textarea name="description" class="form-control" rows="4">{{ old('description', $category->description ?? '') }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Catégorie parente</label>
            <select name="parent_id" class="form-select">
                <option value="">Aucune — catégorie principale</option>

                @foreach ($categories as $parent)
                    <option value="{{ $parent->id }}" @selected((string) old('parent_id', $category->parent_id ?? '') === (string) $parent->id)>
                        {{ $parent->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Image</label>

            @if ($editing && $category->image)
                <div class="mb-2">
                    <img src="{{ asset('storage/' . $category->image) }}" alt="" style="max-width:180px">
                </div>
            @endif

            <input type="file" name="image" class="form-control" accept="image/*">
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Ordre d'affichage</label>
            <input type="number" name="sort_order" class="form-control" min="0"
                value="{{ old('sort_order', $category->sort_order ?? 0) }}">
        </div>

        <div class="form-check mb-4">
            <input type="checkbox" name="is_active" value="1" id="category-active" class="form-check-input"
                @checked(old('is_active', $category->is_active ?? true))>

            <label class="form-check-label" for="category-active">
                Catégorie active
            </label>
        </div>

        <div class="d-flex justify-content-between flex-wrap gap-2">
            <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary">
                Retour
            </a>

            <button class="btn btn-danger">
                <i class="bi bi-save me-1"></i>
                {{ $editing ? 'Enregistrer' : 'Créer la catégorie' }}
            </button>
        </div>

    </div>
</div>
