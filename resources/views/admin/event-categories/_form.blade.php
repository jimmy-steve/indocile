<div class="row g-4">

    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-dark text-white">
                INFORMATIONS DE LA CATÉGORIE
            </div>

            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label fw-bold">Nom de la catégorie *</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                        value="{{ old('name', $eventCategory->name ?? '') }}" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Slug</label>
                    <input type="text" name="slug" class="form-control"
                        value="{{ old('slug', $eventCategory->slug ?? '') }}"
                        placeholder="Généré automatiquement si vide">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Description</label>
                    <textarea name="description" rows="5" class="form-control">{{ old('description', $eventCategory->description ?? '') }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Icône Bootstrap</label>
                    <input type="text" name="icon" class="form-control"
                        value="{{ old('icon', $eventCategory->icon ?? '') }}" placeholder="bi bi-music-note-beamed">
                    <div class="form-text">
                        Exemple : bi bi-calendar-event, bi bi-music-note-beamed.
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-dark text-white">
                PUBLICATION
            </div>

            <div class="card-body">
                <div class="form-check form-switch mb-3">
                    <input type="hidden" name="is_active" value="0">

                    <input type="checkbox" name="is_active" value="1" class="form-check-input" id="is_active"
                        @checked(old('is_active', $eventCategory->is_active ?? true))>

                    <label class="form-check-label fw-bold" for="is_active">
                        Catégorie active
                    </label>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Ordre d'affichage</label>
                    <input type="number" name="sort_order" min="0" class="form-control"
                        value="{{ old('sort_order', $eventCategory->sort_order ?? 0) }}">
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-dark text-white">
                IMAGE DE LA CATÉGORIE
            </div>

            <div class="card-body">
                @if (!empty($eventCategory?->image))
                    <img src="{{ asset('storage/' . $eventCategory->image) }}" class="img-fluid rounded mb-3"
                        alt="">
                @endif

                <input type="file" name="image" class="form-control" accept="image/*">

                <div class="form-text">
                    Image facultative. Maximum 5 Mo.
                </div>
            </div>
        </div>
    </div>
</div>

<div class="d-flex justify-content-between mt-4">
    <a href="{{ route('admin.event-categories.index') }}" class="btn btn-outline-secondary">
        ANNULER
    </a>

    <button type="submit" class="btn btn-danger fw-bold">
        <i class="bi bi-check-lg me-1"></i>
        {{ isset($eventCategory) ? 'ENREGISTRER LES MODIFICATIONS' : 'CRÉER LA CATÉGORIE' }}
    </button>
</div>
