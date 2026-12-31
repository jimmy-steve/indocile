{{-- ERREURS DE VALIDATION --}}
@if ($errors->any())
    <div class="alert alert-danger">
        <strong>Certains renseignements doivent être corrigés :</strong>

        <ul class="mb-0 mt-2">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{-- INFORMATIONS GÉNÉRALES --}}
<div class="album-form-section">

    <h3><i class="bi bi-info-circle"></i> IDENTITÉ DE LA PRODUCTION</h3>

    <div class="row g-3">

        <div class="col-md-8">
            <label class="form-label">Titre de l'album *</label>

            <input type="text" name="title" class="form-control" value="{{ old('title', $album->title ?? '') }}"
                required>
        </div>

        <div class="col-md-4">
            <label class="form-label">Type de sortie *</label>

            <select name="type" class="form-select" required>
                @foreach ($types as $key => $label)
                    <option value="{{ $key }}" @selected(old('type', $album->type ?? 'album') === $key)>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-6">
            <label class="form-label">Sous-titre</label>

            <input type="text" name="subtitle" class="form-control"
                value="{{ old('subtitle', $album->subtitle ?? '') }}">
        </div>

        <div class="col-md-6">
            <label class="form-label">Identifiant URL (slug)</label>

            <input type="text" name="slug" class="form-control" value="{{ old('slug', $album->slug ?? '') }}"
                placeholder="Généré automatiquement si vide">
        </div>

        <div class="col-12">
            <label class="form-label">Description</label>

            <textarea name="description" class="form-control" rows="5">{{ old('description', $album->description ?? '') }}</textarea>
        </div>

    </div>

</div>

{{-- ARTISTES --}}
<div class="album-form-section">

    <h3><i class="bi bi-people"></i> ARTISTES ET GROUPES</h3>

    <p class="text-muted small">
        Sélectionnez les artistes qui ont participé à cette production.
        Le premier artiste sélectionné sera considéré comme artiste principal.
    </p>

    <label class="form-label">Artistes associés</label>

    @php
        $selectedArtists = old(
            'artist_ids',
            isset($album) ? $album->artists->pluck('id')->map(fn($id) => (string) $id)->toArray() : [],
        );
    @endphp

    <select name="artist_ids[]" class="form-select" multiple size="7">
        @foreach ($artists as $artist)
            <option value="{{ $artist->id }}" @selected(in_array((string) $artist->id, $selectedArtists, true))>
                {{ $artist->name }}
                ({{ $artist->type === 'group' ? 'Groupe' : ($artist->type === 'collective' ? 'Collectif' : 'Solo') }})
            </option>
        @endforeach
    </select>

    <small class="text-muted">
        Maintenez Ctrl (Windows) ou Cmd (Mac) pour sélectionner plusieurs artistes.
    </small>

</div>

{{-- GENRES --}}
<div class="album-form-section">

    <h3><i class="bi bi-tags"></i> GENRES MUSICAUX</h3>

    @php
        $selectedGenres = old(
            'genre_ids',
            isset($album) ? $album->genres->pluck('id')->map(fn($id) => (string) $id)->toArray() : [],
        );
    @endphp

    <label class="form-label">Genres associés</label>

    <select name="genre_ids[]" class="form-select" multiple size="6">
        @foreach ($genres as $genre)
            <option value="{{ $genre->id }}" @selected(in_array((string) $genre->id, $selectedGenres, true))>
                {{ $genre->name }}
            </option>
        @endforeach
    </select>

    <small class="text-muted">
        Un album peut appartenir à plusieurs genres.
    </small>

</div>

{{-- MAISON DE DISQUES --}}
<div class="album-form-section">

    <h3><i class="bi bi-vinyl"></i> MAISON DE DISQUES</h3>

    <label class="form-label">Maison de disques</label>

    <select name="record_label_id" class="form-select">

        <option value="">Aucune maison de disques</option>

        @foreach ($recordLabels as $label)
            <option value="{{ $label->id }}" @selected((string) old('record_label_id', $album->record_label_id ?? '') === (string) $label->id)>
                {{ $label->name }}
            </option>
        @endforeach

    </select>

</div>

{{-- SORTIE --}}
<div class="album-form-section">

    <h3><i class="bi bi-calendar-event"></i> INFORMATIONS DE SORTIE</h3>

    <div class="row g-3">

        <div class="col-md-4">
            <label class="form-label">Date de sortie</label>

            <input type="date" name="release_date" class="form-control"
                value="{{ old('release_date', isset($album) ? $album->release_date?->format('Y-m-d') : '') }}">
        </div>

        <div class="col-md-4">
            <label class="form-label">Format</label>

            <select name="format" class="form-select">
                <option value="">Non précisé</option>

                @foreach (['Vinyle', 'CD', 'Cassette', 'Numérique', 'Vinyle et numérique', 'CD et numérique'] as $format)
                    <option value="{{ $format }}" @selected(old('format', $album->format ?? '') === $format)>
                        {{ $format }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-4">
            <label class="form-label">Numéro de catalogue</label>

            <input type="text" name="catalog_number" class="form-control"
                value="{{ old('catalog_number', $album->catalog_number ?? '') }}">
        </div>

    </div>

</div>

{{-- POCHETTE --}}
<div class="album-form-section">

    <h3><i class="bi bi-image"></i> IDENTITÉ VISUELLE</h3>

    @if (!empty($album?->cover_image))
        <div class="mb-3">
            <img src="{{ asset('storage/' . $album->cover_image) }}"
                alt="{{ $album->cover_image_alt ?: $album->title }}"
                style="width:180px; height:180px; object-fit:cover;">
        </div>
    @endif

    <div class="row g-3">

        <div class="col-md-6">
            <label class="form-label">Pochette de l'album</label>

            <input type="file" name="cover_image" class="form-control" accept=".jpg,.jpeg,.png,.webp">

            <small class="text-muted">JPG, PNG ou WebP. Maximum 5 Mo.</small>
        </div>

        <div class="col-md-6">
            <label class="form-label">Texte alternatif de la pochette</label>

            <input type="text" name="cover_image_alt" class="form-control"
                value="{{ old('cover_image_alt', $album->cover_image_alt ?? '') }}">
        </div>

    </div>

</div>

{{-- PUBLICATION --}}
<div class="album-form-section">

    <h3><i class="bi bi-broadcast"></i> PUBLICATION</h3>

    <div class="row g-3">

        <div class="col-md-6">
            <label class="form-label">Statut *</label>

            <select name="status" class="form-select" required>

                @foreach ($statuses as $key => $label)
                    <option value="{{ $key }}" @selected(old('status', $album->status ?? 'draft') === $key)>
                        {{ $label }}
                    </option>
                @endforeach

            </select>
        </div>

        <div class="col-md-6">
            <label class="form-label">Date de publication</label>

            <input type="datetime-local" name="published_at" class="form-control"
                value="{{ old('published_at', isset($album) && $album->published_at ? $album->published_at->format('Y-m-d\TH:i') : '') }}">
        </div>

        <div class="col-12">
            <div class="form-check form-switch">

                <input type="checkbox" name="is_featured" value="1" class="form-check-input" id="is_featured"
                    @checked(old('is_featured', $album->is_featured ?? false))>

                <label class="form-check-label fw-bold" for="is_featured">
                    Mettre cet album en vedette
                </label>

            </div>
        </div>

    </div>

</div>
