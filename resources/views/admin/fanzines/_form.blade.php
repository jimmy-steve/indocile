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
    <p class="ind-muted mb-4">La couverture principale qui représentera le fanzine dans le répertoire.</p>

    @if (!empty($fanzine?->cover_image))
        <div class="mb-3">
            <div class="form-label">Couverture actuelle</div>
            <img src="{{ asset('storage/' . $fanzine->cover_image) }}"
                alt="{{ $fanzine->cover_image_alt ?: $fanzine->name }}" class="ind-image-preview">
        </div>
    @endif

    <div class="row g-3">
        <div class="col-md-7">
            <label for="cover_image" class="form-label">Image de couverture</label>
            <input type="file" name="cover_image" id="cover_image" class="form-control"
                accept="image/jpeg,image/png,image/webp">
            <div class="form-text">JPG, PNG ou WebP. Maximum 5 Mo.</div>
            @error('cover_image')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-5">
            <label for="cover_image_alt" class="form-label">Texte alternatif de l'image</label>
            <input type="text" name="cover_image_alt" id="cover_image_alt" class="form-control"
                value="{{ old('cover_image_alt', $fanzine->cover_image_alt ?? '') }}"
                placeholder="Description de la couverture">
            @error('cover_image_alt')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>
    </div>
</div>

<div class="ind-form-section">
    <div class="ind-section-title">04 — Publication et visibilité</div>
    <p class="ind-muted mb-4">Contrôle la présence de cette publication dans le répertoire public.</p>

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
