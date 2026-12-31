@php
    $isEdit = isset($entry);
    $selectedCategories = old('category_ids', $isEdit ? $entry->categories->pluck('id')->all() : []);

    $socialLinks = old('social_links', $isEdit ? $entry->social_links ?? [] : []);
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
                            <label for="social_{{ $key }}"
                                class="form-label fw-bold">{{ strtoupper($label) }}</label>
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
                <div class="card-header bg-dark text-white fw-bold">LOGO</div>
                <div class="card-body">
                    @if (!empty($entry?->logo))
                        <img src="{{ asset('storage/' . $entry->logo) }}" class="img-fluid rounded border mb-3"
                            alt="Logo actuel">
                    @endif

                    <input type="file" name="logo" class="form-control" accept="image/*">
                    <small class="text-muted">Image recommandée : format carré. Maximum 5 Mo.</small>
                    @error('logo')
                        <div class="text-danger small mt-2">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            {{-- COUVERTURE --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-dark text-white fw-bold">IMAGE DE COUVERTURE</div>
                <div class="card-body">
                    @if (!empty($entry?->cover_image))
                        <img src="{{ asset('storage/' . $entry->cover_image) }}"
                            class="img-fluid rounded border mb-3" alt="{{ $entry->cover_image_alt }}">
                    @endif

                    <input type="file" name="cover_image" class="form-control mb-3" accept="image/*">

                    <label for="cover_image_alt" class="form-label fw-bold">TEXTE ALTERNATIF</label>
                    <input type="text" name="cover_image_alt" id="cover_image_alt" class="form-control"
                        value="{{ old('cover_image_alt', $entry->cover_image_alt ?? '') }}"
                        placeholder="Décrivez brièvement l'image">

                    <small class="text-muted">Maximum 8 Mo.</small>
                    @error('cover_image')
                        <div class="text-danger small mt-2">{{ $message }}</div>
                    @enderror
                </div>
            </div>

        </div>
    </div>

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
