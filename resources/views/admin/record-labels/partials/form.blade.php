<div class="bg-white border p-4">

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Certains champs nécessitent une correction.</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="text-danger small fw-bold mb-3">
        IDENTITÉ DU LABEL
    </div>

    <div class="row g-3">

        <div class="col-md-6">
            <label class="form-label fw-bold">NOM DE LA MAISON DE DISQUES *</label>
            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                value="{{ old('name', $label->name) }}" required>
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6">
            <label class="form-label fw-bold">SLUG</label>
            <input type="text" name="slug" class="form-control @error('slug') is-invalid @enderror"
                value="{{ old('slug', $label->slug) }}" placeholder="Généré automatiquement si vide">
            @error('slug')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-12">
            <label class="form-label fw-bold">DESCRIPTION</label>
            <textarea name="description" rows="4" class="form-control"
                placeholder="Présentez l'histoire et la démarche du label...">{{ old('description', $label->description) }}</textarea>
        </div>

        <div class="col-md-6">
            <label class="form-label fw-bold">LOGO</label>
            <input type="file" name="logo" class="form-control @error('logo') is-invalid @enderror"
                accept=".jpg,.jpeg,.png,.webp">
            @error('logo')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror

            @if ($label->logo)
                <div class="mt-3">
                    <img src="{{ asset('storage/' . $label->logo) }}" alt="Logo {{ $label->name }}"
                        style="max-width:180px;max-height:130px;object-fit:contain">
                </div>
            @endif
        </div>

        <div class="col-md-6">
            <label class="form-label fw-bold">SITE WEB</label>
            <input type="url" name="website" class="form-control @error('website') is-invalid @enderror"
                value="{{ old('website', $label->website) }}" placeholder="https://exemple.com">
            @error('website')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <hr class="my-4">

        <div class="col-12">
            <div class="text-danger small fw-bold mb-2">COORDONNÉES</div>
        </div>

        <div class="col-md-6">
            <label class="form-label fw-bold">COURRIEL</label>
            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                value="{{ old('email', $label->email) }}">
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6">
            <label class="form-label fw-bold">VILLE</label>
            <input type="text" name="city" class="form-control" value="{{ old('city', $label->city) }}">
        </div>

        <div class="col-md-6">
            <label class="form-label fw-bold">RÉGION / PROVINCE</label>
            <input type="text" name="region" class="form-control" value="{{ old('region', $label->region) }}">
        </div>

        <div class="col-md-6">
            <label class="form-label fw-bold">PAYS</label>
            <input type="text" name="country" class="form-control"
                value="{{ old('country', $label->country ?? 'Canada') }}">
        </div>

        <hr class="my-4">

        <div class="col-12">
            <div class="text-danger small fw-bold mb-2">PUBLICATION</div>
        </div>

        <div class="col-md-6">
            <label class="form-label fw-bold">STATUT *</label>
            <select name="status" class="form-select" required>
                @foreach (\App\Models\RecordLabel::statuses() as $value => $statusLabel)
                    <option value="{{ $value }}" @selected(old('status', $label->status ?? 'draft') === $value)>
                        {{ $statusLabel }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-6 d-flex align-items-center">
            <div class="form-check mt-4">
                <input type="hidden" name="is_featured" value="0">

                <input type="checkbox" name="is_featured" value="1" class="form-check-input" id="is_featured"
                    @checked(old('is_featured', $label->is_featured ?? false))>

                <label class="form-check-label fw-bold" for="is_featured">
                    METTRE EN VEDETTE
                </label>
            </div>
        </div>

    </div>
</div>
