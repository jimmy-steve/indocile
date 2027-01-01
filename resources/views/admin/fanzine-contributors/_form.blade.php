@php
    $selectedType = old('contributor_type', $contributor->contributor_type ?? 'author');
    $isActive = old('is_active', $contributor->exists ? $contributor->is_active : true);
@endphp

<div class="row g-4">

    <div class="col-lg-8">
        <div class="fz-panel h-100">
            <h2 class="fz-section-title">
                <i class="bi bi-person-lines-fill text-danger me-2"></i>
                Identité du collaborateur
            </h2>

            <div class="mb-3">
                <label class="form-label">Nom complet *</label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                    value="{{ old('name', $contributor->name) }}" placeholder="Ex. : Marie Tremblay" required>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Identifiant URL (slug)</label>
                <input type="text" name="slug" class="form-control @error('slug') is-invalid @enderror"
                    value="{{ old('slug', $contributor->slug) }}" placeholder="marie-tremblay">
                <div class="form-text">
                    Laisser vide pour générer automatiquement.
                </div>
                @error('slug')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Adresse courriel</label>
                    <input type="email" name="email" class="form-control"
                        value="{{ old('email', $contributor->email) }}" placeholder="contact@exemple.ca">
                    @error('email')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Site Web</label>
                    <input type="url" name="website" class="form-control"
                        value="{{ old('website', $contributor->website) }}" placeholder="https://exemple.ca">
                    @error('website')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <hr class="border-secondary my-4">

            <div class="mb-3">
                <label class="form-label">Biographie</label>
                <textarea name="biography" rows="8" class="form-control"
                    placeholder="Présente le parcours, les créations et la contribution de cette personne à la scène indépendante...">{{ old('biography', $contributor->biography) }}</textarea>
                @error('biography')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="fz-panel mb-4">
            <h2 class="fz-section-title">
                <i class="bi bi-person-bounding-box text-danger me-2"></i>
                Portrait
            </h2>

            @if ($contributor->avatar)
                <div class="text-center mb-3">
                    <img src="{{ asset('storage/' . $contributor->avatar) }}" alt="{{ $contributor->name }}"
                        class="fz-avatar-large" id="avatarPreview">
                </div>
            @else
                <div class="text-center mb-3">
                    <div class="fz-avatar-large fz-avatar-placeholder mx-auto" id="avatarPlaceholder">
                        <i class="bi bi-person-fill fs-1"></i>
                    </div>
                    <img src="" alt="Aperçu du portrait" class="fz-avatar-large d-none" id="avatarPreview">
                </div>
            @endif

            <label class="form-label">Téléverser un portrait</label>
            <input type="file" name="avatar" id="avatarInput" class="form-control"
                accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">

            <div class="form-text">
                JPG, PNG ou WebP. Maximum 5 Mo.
            </div>

            @error('avatar')
                <div class="text-danger small">{{ $message }}</div>
            @enderror

            @if ($contributor->avatar)
                <div class="form-check mt-3">
                    <input type="checkbox" name="remove_avatar" value="1" class="form-check-input"
                        id="removeAvatar">
                    <label class="form-check-label text-light small" for="removeAvatar">
                        Supprimer le portrait actuel
                    </label>
                </div>
            @endif
        </div>

        <div class="fz-panel">
            <h2 class="fz-section-title">
                <i class="bi bi-sliders text-danger me-2"></i>
                Publication
            </h2>

            <div class="mb-3">
                <label class="form-label">Spécialité *</label>
                <select name="contributor_type" class="form-select" required>
                    @foreach ($types as $value => $label)
                        <option value="{{ $value }}" @selected($selectedType === $value)>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
                @error('contributor_type')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-check form-switch mt-4">
                <input type="checkbox" name="is_active" value="1" class="form-check-input" id="isActive"
                    @checked($isActive)>
                <label class="form-check-label text-light fw-bold" for="isActive">
                    Collaborateur actif
                </label>
            </div>

            <div class="form-text mt-2">
                Un collaborateur inactif reste conservé dans les archives.
            </div>
        </div>
    </div>
</div>

<div class="d-flex justify-content-between flex-wrap gap-2 mt-4">
    <a href="{{ route('admin.fanzine-contributors.index') }}" class="fz-btn">
        <i class="bi bi-arrow-left"></i>
        Retour aux collaborateurs
    </a>

    <button type="submit" class="fz-btn fz-btn-primary">
        <i class="bi bi-check2-circle"></i>
        {{ $contributor->exists ? 'Enregistrer les modifications' : 'Créer le collaborateur' }}
    </button>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const input = document.getElementById('avatarInput');
        const preview = document.getElementById('avatarPreview');
        const placeholder = document.getElementById('avatarPlaceholder');
        const remove = document.getElementById('removeAvatar');

        if (input) {
            input.addEventListener('change', function() {
                const file = this.files[0];

                if (!file) return;

                if (!file.type.startsWith('image/')) {
                    this.value = '';
                    return;
                }

                preview.src = URL.createObjectURL(file);
                preview.classList.remove('d-none');

                if (placeholder) {
                    placeholder.classList.add('d-none');
                }

                if (remove) {
                    remove.checked = false;
                }
            });
        }

        if (remove) {
            remove.addEventListener('change', function() {
                if (this.checked && preview) {
                    preview.classList.add('opacity-50');
                } else if (preview) {
                    preview.classList.remove('opacity-50');
                }
            });
        }
    });
</script>
