@php
    $isEdit = isset($event) && $event->exists;

    $selectedCategories = old('category_ids', $isEdit ? $event->categories->pluck('id')->all() : []);

    $selectedArtists = old('artist_ids', $isEdit ? $event->artists->pluck('id')->all() : []);

    $timezone = old('timezone', $event->timezone ?? 'America/Toronto');

    $startValue = old(
        'starts_at',
        $isEdit && $event->starts_at
            ? $event->starts_at->copy()->timezone($timezone)->format('Y-m-d\TH:i')
            : now($timezone)->format('Y-m-d\TH:i'),
    );

    $endValue = old(
        'ends_at',
        $isEdit && $event->ends_at ? $event->ends_at->copy()->timezone($timezone)->format('Y-m-d\TH:i') : '',
    );
@endphp

<form method="POST" action="{{ $isEdit ? route('admin.events.update', $event) : route('admin.events.store') }}"
    enctype="multipart/form-data">

    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Certains champs doivent être corrigés :</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- IDENTITÉ --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <strong><i class="bi bi-card-heading text-danger me-2"></i>IDENTITÉ DE L'ÉVÉNEMENT</strong>
        </div>

        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label fw-bold">Nom de l'événement *</label>
                    <input type="text" name="name" class="form-control"
                        value="{{ old('name', $event->name ?? '') }}" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-bold">Slug URL</label>
                    <input type="text" name="slug" class="form-control"
                        value="{{ old('slug', $event->slug ?? '') }}" placeholder="Généré automatiquement si vide">
                </div>

                <div class="col-12">
                    <label class="form-label fw-bold">Sous-titre</label>
                    <input type="text" name="subtitle" class="form-control"
                        value="{{ old('subtitle', $event->subtitle ?? '') }}">
                </div>

                <div class="col-12">
                    <label class="form-label fw-bold">Description</label>
                    <textarea name="description" rows="7" class="form-control"
                        placeholder="Présente l'événement, sa programmation et son contexte...">{{ old('description', $event->description ?? '') }}</textarea>
                </div>
            </div>
        </div>
    </div>

    {{-- DATES --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <strong><i class="bi bi-clock text-danger me-2"></i>DATE ET HORAIRE</strong>
        </div>

        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-bold">Début *</label>
                    <input type="datetime-local" name="starts_at" class="form-control" value="{{ $startValue }}"
                        required>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-bold">Fin</label>
                    <input type="datetime-local" name="ends_at" class="form-control" value="{{ $endValue }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-bold">Fuseau horaire *</label>
                    <select name="timezone" class="form-select" required>
                        <option value="America/Toronto" @selected($timezone === 'America/Toronto')>
                            Heure de l'Est — Québec / Montréal
                        </option>
                        <option value="America/Vancouver" @selected($timezone === 'America/Vancouver')>
                            Heure du Pacifique
                        </option>
                        <option value="America/Edmonton" @selected($timezone === 'America/Edmonton')>
                            Heure des Rocheuses
                        </option>
                        <option value="America/Winnipeg" @selected($timezone === 'America/Winnipeg')>
                            Heure du Centre
                        </option>
                        <option value="America/Halifax" @selected($timezone === 'America/Halifax')>
                            Heure de l'Atlantique
                        </option>
                        <option value="UTC" @selected($timezone === 'UTC')>
                            UTC
                        </option>
                    </select>
                </div>

                <div class="col-md-6 d-flex align-items-end">
                    <div class="form-check form-switch mb-2">
                        <input type="hidden" name="is_all_day" value="0">
                        <input type="checkbox" name="is_all_day" value="1" class="form-check-input" id="is_all_day"
                            @checked(old('is_all_day', $event->is_all_day ?? false))>
                        <label class="form-check-label fw-bold" for="is_all_day">
                            Événement toute la journée
                        </label>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- LIEU --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <strong><i class="bi bi-geo-alt text-danger me-2"></i>LIEU ET LOCALISATION</strong>
        </div>

        <div class="card-body">
            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label fw-bold">Lieu du répertoire indépendant</label>
                    <select name="directory_entry_id" class="form-select">
                        <option value="">Aucun lieu associé — saisie manuelle</option>
                        @foreach ($venues as $venue)
                            <option value="{{ $venue->id }}" @selected(old('directory_entry_id', $event->directory_entry_id ?? '') == $venue->id)>
                                {{ $venue->name }} — {{ $venue->city }}
                            </option>
                        @endforeach
                    </select>
                    <div class="form-text">
                        Si un lieu est sélectionné, ses coordonnées seront copiées dans l'événement.
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-bold">Nom du lieu</label>
                    <input type="text" name="venue_name" class="form-control"
                        value="{{ old('venue_name', $event->venue_name ?? '') }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-bold">Adresse</label>
                    <input type="text" name="venue_address" class="form-control"
                        value="{{ old('venue_address', $event->venue_address ?? '') }}">
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-bold">Ville</label>
                    <input type="text" name="city" class="form-control"
                        value="{{ old('city', $event->city ?? '') }}">
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-bold">Région</label>
                    <input type="text" name="region" class="form-control"
                        value="{{ old('region', $event->region ?? 'Québec') }}">
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-bold">Pays *</label>
                    <input type="text" name="country" class="form-control"
                        value="{{ old('country', $event->country ?? 'Canada') }}" required>
                </div>
            </div>
        </div>
    </div>

    {{-- PROGRAMMATION --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <strong><i class="bi bi-music-note-list text-danger me-2"></i>PROGRAMMATION ET CATÉGORIES</strong>
        </div>

        <div class="card-body">
            <div class="mb-4">
                <label class="form-label fw-bold">Catégories</label>
                <div class="row g-2">
                    @forelse($categories as $category)
                        <div class="col-md-4 col-lg-3">
                            <label class="border rounded p-2 w-100 h-100">
                                <input type="checkbox" name="category_ids[]" value="{{ $category->id }}"
                                    @checked(in_array($category->id, $selectedCategories))>
                                <span class="ms-1">{{ $category->name }}</span>
                            </label>
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="alert alert-warning mb-0">
                                Aucune catégorie disponible. Il faudra créer les catégories avant de les associer.
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>

            <hr>

            <div>
                <label class="form-label fw-bold">Artistes et groupes participants</label>
                <select name="artist_ids[]" class="form-select" multiple size="7">
                    @foreach ($artists as $artist)
                        <option value="{{ $artist->id }}" @selected(in_array($artist->id, $selectedArtists))>
                            {{ $artist->name }}
                        </option>
                    @endforeach
                </select>
                <div class="form-text">
                    Maintiens Ctrl (Windows) ou Cmd (Mac) pour sélectionner plusieurs artistes.
                </div>
            </div>
        </div>
    </div>

    {{-- ADMISSION --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <strong><i class="bi bi-ticket-perforated text-danger me-2"></i>ADMISSION ET BILLETTERIE</strong>
        </div>

        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label fw-bold">Type d'admission *</label>
                    <select name="admission_type" id="admission_type" class="form-select" required>
                        <option value="free" @selected(old('admission_type', $event->admission_type ?? 'free') === 'free')>
                            Gratuit
                        </option>
                        <option value="paid" @selected(old('admission_type', $event->admission_type ?? '') === 'paid')>
                            Payant
                        </option>
                        <option value="donation" @selected(old('admission_type', $event->admission_type ?? '') === 'donation')>
                            Contribution volontaire
                        </option>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-bold">Prix ($ CAD)</label>
                    <input type="number" name="price" class="form-control" min="0" step="0.01"
                        value="{{ old('price', $event->price ?? '') }}" placeholder="Ex. : 25.00">
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-bold">Devise</label>
                    <input type="text" name="currency" class="form-control" maxlength="3"
                        value="{{ old('currency', $event->currency ?? 'CAD') }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-bold">Lien de billetterie</label>
                    <input type="url" name="ticket_url" class="form-control"
                        value="{{ old('ticket_url', $event->ticket_url ?? '') }}" placeholder="https://...">
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-bold">Site Web de l'événement</label>
                    <input type="url" name="website" class="form-control"
                        value="{{ old('website', $event->website ?? '') }}" placeholder="https://...">
                </div>
            </div>
        </div>
    </div>

    {{-- IMAGES --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <strong><i class="bi bi-images text-danger me-2"></i>IMAGES ET AFFICHAGE</strong>
        </div>

        <div class="card-body">
            <div class="row g-4">
                <div class="col-md-6">
                    <label class="form-label fw-bold">Affiche de l'événement</label>
                    <input type="file" name="poster" class="form-control" accept="image/*">
                    @if ($isEdit && $event->poster)
                        <img src="{{ Storage::disk('public')->url($event->poster) }}" class="img-thumbnail mt-2"
                            style="max-height:180px" alt="Affiche actuelle">
                    @endif
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-bold">Image de couverture</label>
                    <input type="file" name="cover_image" class="form-control" accept="image/*">
                    @if ($isEdit && $event->cover_image)
                        <img src="{{ Storage::disk('public')->url($event->cover_image) }}" class="img-thumbnail mt-2"
                            style="max-height:180px" alt="Couverture actuelle">
                    @endif
                </div>

                <div class="col-12">
                    <label class="form-label fw-bold">Texte alternatif de l'image</label>
                    <input type="text" name="cover_image_alt" class="form-control"
                        value="{{ old('cover_image_alt', $event->cover_image_alt ?? '') }}">
                </div>
            </div>
        </div>
    </div>

    {{-- PUBLICATION --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <strong><i class="bi bi-broadcast text-danger me-2"></i>PUBLICATION</strong>
        </div>

        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-bold">Statut *</label>
                    <select name="status" class="form-select" required>
                        <option value="draft" @selected(old('status', $event->status ?? 'draft') === 'draft')>
                            Brouillon
                        </option>
                        <option value="published" @selected(old('status', $event->status ?? '') === 'published')>
                            Publié
                        </option>
                        <option value="cancelled" @selected(old('status', $event->status ?? '') === 'cancelled')>
                            Annulé
                        </option>
                        <option value="archived" @selected(old('status', $event->status ?? '') === 'archived')>
                            Archivé
                        </option>
                    </select>
                </div>

                <div class="col-md-6 d-flex align-items-end">
                    <div class="form-check form-switch mb-2">
                        <input type="hidden" name="is_featured" value="0">
                        <input type="checkbox" name="is_featured" value="1" class="form-check-input"
                            id="is_featured" @checked(old('is_featured', $event->is_featured ?? false))>
                        <label class="form-check-label fw-bold" for="is_featured">
                            Mettre cet événement à la une
                        </label>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-between flex-wrap gap-2 mb-5">
        <a href="{{ route('admin.events.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Retour
        </a>

        <button type="submit" class="btn btn-danger fw-bold px-4">
            <i class="bi bi-check-lg me-1"></i>
            {{ $isEdit ? 'ENREGISTRER LES MODIFICATIONS' : 'CRÉER L’ÉVÉNEMENT' }}
        </button>
    </div>
</form>
