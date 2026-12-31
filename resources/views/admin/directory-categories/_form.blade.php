@php
    $category = $category ?? null;
    $isEdit = $category !== null;
@endphp

<form
    action="{{ $isEdit ? route('admin.directory-categories.update', $category) : route('admin.directory-categories.store') }}"
    method="POST" enctype="multipart/form-data">
    @csrf

    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-dark text-white fw-bold">
                    <i class="bi bi-tag me-2"></i> IDENTITÉ DE LA CATÉGORIE
                </div>

                <div class="card-body">
                    <div class="mb-3">
                        <label for="name" class="form-label fw-bold">NOM *</label>
                        <input type="text" name="name" id="name"
                            class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name', $category->name ?? '') }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="slug" class="form-label fw-bold">IDENTIFIANT / SLUG</label>
                        <input type="text" name="slug" id="slug"
                            class="form-control @error('slug') is-invalid @enderror"
                            value="{{ old('slug', $category->slug ?? '') }}"
                            placeholder="Généré automatiquement si laissé vide">
                        @error('slug')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-0">
                        <label for="description" class="form-label fw-bold">DESCRIPTION</label>
                        <textarea name="description" id="description" rows="6"
                            class="form-control @error('description') is-invalid @enderror"
                            placeholder="Expliquez le type de ressources regroupées dans cette catégorie...">{{ old('description', $category->description ?? '') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-dark text-white fw-bold">
                    <i class="bi bi-sliders me-2"></i> PARAMÈTRES
                </div>

                <div class="card-body">
                    <div class="mb-3">
                        <label for="icon" class="form-label fw-bold">ICÔNE BOOTSTRAP</label>
                        <input type="text" name="icon" id="icon" class="form-control"
                            value="{{ old('icon', $category->icon ?? '') }}" placeholder="bi bi-music-note-list">
                        <small class="text-muted">
                            Nom d'une icône Bootstrap Icons, par exemple bi bi-building.
                        </small>
                    </div>

                    <div class="mb-3">
                        <label for="sort_order" class="form-label fw-bold">ORDRE D'AFFICHAGE</label>
                        <input type="number" name="sort_order" id="sort_order" min="0" class="form-control"
                            value="{{ old('sort_order', $category->sort_order ?? 0) }}">
                        <small class="text-muted">Un chiffre plus petit apparaît en premier.</small>
                    </div>

                    <div class="form-check form-switch">
                        <input type="checkbox" name="is_active" id="is_active" value="1" class="form-check-input"
                            @checked(old('is_active', $category->is_active ?? true))>
                        <label for="is_active" class="form-check-label fw-bold">
                            Catégorie active
                        </label>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-dark text-white fw-bold">IMAGE DE LA CATÉGORIE</div>

                <div class="card-body">
                    @if ($category?->image)
                        <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}"
                            class="img-fluid rounded border mb-3">
                    @endif

                    <input type="file" name="image" class="form-control @error('image') is-invalid @enderror"
                        accept="image/*">

                    @error('image')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    <small class="text-muted">Image facultative. Maximum 5 Mo.</small>
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-between flex-wrap gap-2">
        <a href="{{ route('admin.directory-categories.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> RETOUR
        </a>

        <button type="submit" class="btn btn-danger fw-bold px-4">
            <i class="bi bi-check-lg me-1"></i>
            {{ $isEdit ? 'ENREGISTRER LES MODIFICATIONS' : 'CRÉER LA CATÉGORIE' }}
        </button>
    </div>
</form>
