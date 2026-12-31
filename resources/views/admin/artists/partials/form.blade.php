@php
    $artist = $artist ?? null;
    $genres = old('genres', $artist?->genres ?? []);
    $socialLinks = old('social_links', $artist?->social_links ?? []);
@endphp

<div class="artist-form-section">
    <div class="artist-form-heading">
        <span>01 / IDENTITÉ</span>
        <h2>PRÉSENTATION.</h2>
    </div>

    <div class="row g-3">
        <div class="col-md-8">
            <label class="form-label fw-bold">Nom de l'artiste ou du groupe *</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $artist?->name) }}" required>
        </div>

        <div class="col-md-4">
            <label class="form-label fw-bold">Type de profil *</label>
            <select name="type" class="form-select" required>
                @foreach (\App\Models\Artist::types() as $value => $label)
                    <option value="{{ $value }}" @selected(old('type', $artist?->type ?? 'solo') === $value)>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-6">
            <label class="form-label fw-bold">Slug personnalisé</label>
            <input type="text" name="slug" class="form-control" value="{{ old('slug', $artist?->slug) }}"
                placeholder="Généré automatiquement si vide">
        </div>

        <div class="col-md-6">
            <label class="form-label fw-bold">Sous-titre</label>
            <input type="text" name="subtitle" class="form-control" value="{{ old('subtitle', $artist?->subtitle) }}"
                placeholder="Ex. Punk rock indépendant">
        </div>

        <div class="col-12">
            <label class="form-label fw-bold">Biographie et présentation</label>
            <textarea name="biography" rows="7" class="form-control"
                placeholder="Présentez le projet, son histoire, sa démarche...">{{ old('biography', $artist?->biography) }}</textarea>
        </div>
    </div>
</div>

<div class="artist-form-section">
    <div class="artist-form-heading">
        <span>02 / UNIVERS MUSICAL</span>
        <h2>GENRES ET LOCALISATION.</h2>
    </div>

    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label fw-bold">Genres musicaux</label>
            <input type="text" id="artist-genres" class="form-control" value="{{ implode(', ', $genres) }}"
                placeholder="Punk, Rock, Folk, Métal...">

            <div id="artist-genres-container"></div>
            <div class="form-text">Sépare les genres par des virgules.</div>
        </div>

        <div class="col-md-6">
            <label class="form-label fw-bold">Ville</label>
            <input type="text" name="city" class="form-control" value="{{ old('city', $artist?->city) }}">
        </div>

        <div class="col-md-6">
            <label class="form-label fw-bold">Région</label>
            <input type="text" name="region" class="form-control" value="{{ old('region', $artist?->region) }}"
                placeholder="Ex. Lanaudière">
        </div>

        <div class="col-md-6">
            <label class="form-label fw-bold">Pays</label>
            <input type="text" name="country" class="form-control"
                value="{{ old('country', $artist?->country ?? 'Canada') }}">
        </div>
    </div>
</div>

<div class="artist-form-section">
    <div class="artist-form-heading">
        <span>03 / IDENTITÉ VISUELLE</span>
        <h2>PHOTOS ET COUVERTURE.</h2>
    </div>

    <div class="row g-4">
        <div class="col-md-6">
            <label class="form-label fw-bold">Photo de profil</label>

            @if ($artist?->profile_image)
                <img src="{{ asset('storage/' . $artist->profile_image) }}" class="artist-image-preview mb-3"
                    alt="{{ $artist->profile_image_alt ?: $artist->name }}">
            @endif

            <input type="file" name="profile_image" class="form-control" accept=".jpg,.jpeg,.png,.webp">

            <label class="form-label fw-bold mt-3">Texte alternatif</label>
            <input type="text" name="profile_image_alt" class="form-control"
                value="{{ old('profile_image_alt', $artist?->profile_image_alt) }}">
        </div>

        <div class="col-md-6">
            <label class="form-label fw-bold">Image de couverture</label>

            @if ($artist?->cover_image)
                <img src="{{ asset('storage/' . $artist->cover_image) }}" class="artist-image-preview mb-3"
                    alt="{{ $artist->cover_image_alt ?: $artist->name }}">
            @endif

            <input type="file" name="cover_image" class="form-control" accept=".jpg,.jpeg,.png,.webp">

            <label class="form-label fw-bold mt-3">Texte alternatif</label>
            <input type="text" name="cover_image_alt" class="form-control"
                value="{{ old('cover_image_alt', $artist?->cover_image_alt) }}">
        </div>
    </div>
</div>

<div class="artist-form-section">
    <div class="artist-form-heading">
        <span>04 / PRÉSENCE NUMÉRIQUE</span>
        <h2>LIENS ET RÉSEAUX.</h2>
    </div>

    <div class="row g-3">
        <div class="col-12">
            <label class="form-label fw-bold">Site Web officiel</label>
            <input type="url" name="website" class="form-control"
                value="{{ old('website', $artist?->website) }}" placeholder="https://">
        </div>

        @foreach ([
        'instagram' => 'Instagram',
        'facebook' => 'Facebook',
        'youtube' => 'YouTube',
        'bandcamp' => 'Bandcamp',
        'spotify' => 'Spotify',
        'soundcloud' => 'SoundCloud',
    ] as $key => $label)
            <div class="col-md-6">
                <label class="form-label fw-bold">{{ $label }}</label>
                <input type="url" name="social_links[]" class="form-control"
                    value="{{ old('social_links.' . array_search($key, array_keys($socialLinks)), $socialLinks[$key] ?? '') }}"
                    placeholder="https://">
                <input type="hidden" name="social_link_labels[]" value="{{ $key }}">
            </div>
        @endforeach
    </div>
</div>

<div class="artist-form-section">
    <div class="artist-form-heading">
        <span>05 / PUBLICATION</span>
        <h2>VISIBILITÉ ET STATUT.</h2>
    </div>

    <div class="row g-3 align-items-center">
        <div class="col-md-6">
            <label class="form-label fw-bold">Statut de publication *</label>
            <select name="status" class="form-select" required>
                @foreach (\App\Models\Artist::statuses() as $value => $label)
                    <option value="{{ $value }}" @selected(old('status', $artist?->status ?? 'draft') === $value)>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-6">
            <div class="form-check form-switch mt-4">
                <input type="hidden" name="is_featured" value="0">
                <input class="form-check-input" type="checkbox" name="is_featured" value="1" id="is_featured"
                    @checked(old('is_featured', $artist?->is_featured ?? false))>

                <label class="form-check-label fw-bold" for="is_featured">
                    Mettre cette fiche en vedette
                </label>
            </div>
        </div>
    </div>
</div>

<style>
    .artist-form-section {
        background: #fff;
        border: 1px solid #dedbd3;
        border-bottom: 3px solid #171717;
        padding: 25px;
        margin-bottom: 20px;
    }

    .artist-form-heading {
        border-bottom: 1px solid #ddd;
        padding-bottom: 15px;
        margin-bottom: 22px;
    }

    .artist-form-heading span {
        color: #D92727;
        font-size: .68rem;
        font-weight: 900;
        letter-spacing: .12em;
    }

    .artist-form-heading h2 {
        font-size: 1.2rem;
        font-weight: 900;
        margin: 5px 0 0;
    }

    .artist-form-page .form-label {
        font-size: .78rem;
        letter-spacing: .02em;
    }

    .artist-form-page .form-control,
    .artist-form-page .form-select {
        border-radius: 0;
        border-color: #d6d2c8;
        padding: 11px 12px;
    }

    .artist-form-page .form-control:focus,
    .artist-form-page .form-select:focus {
        border-color: #D92727;
        box-shadow: 0 0 0 .15rem rgba(217, 39, 39, .12);
    }

    .artist-image-preview {
        width: 100%;
        max-height: 180px;
        object-fit: cover;
        display: block;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const input = document.getElementById('artist-genres');
        const container = document.getElementById('artist-genres-container');

        function renderGenres() {
            container.innerHTML = '';

            input.value.split(',').map(value => value.trim()).filter(Boolean).forEach(genre => {
                const hidden = document.createElement('input');
                hidden.type = 'hidden';
                hidden.name = 'genres[]';
                hidden.value = genre;
                container.appendChild(hidden);
            });
        }

        input.addEventListener('input', renderGenres);
        renderGenres();
    });
</script>
