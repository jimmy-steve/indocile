<div class="bg-white border p-4">

    <div class="genre-kicker mb-3">IDENTITÉ DU GENRE</div>

    <div class="row g-3">

        <div class="col-md-6">
            <label class="form-label fw-bold">NOM DU GENRE *</label>
            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                value="{{ old('name', $genre->name) }}" required>
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6">
            <label class="form-label fw-bold">SLUG</label>
            <input type="text" name="slug" class="form-control @error('slug') is-invalid @enderror"
                value="{{ old('slug', $genre->slug) }}" placeholder="Généré automatiquement si vide">
            @error('slug')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6">
            <label class="form-label fw-bold">GENRE PARENT</label>
            <select name="parent_id" class="form-select @error('parent_id') is-invalid @enderror">
                <option value="">Aucun — genre principal</option>
                @foreach ($parents as $parent)
                    <option value="{{ $parent->id }}" @selected((string) old('parent_id', $genre->parent_id) === (string) $parent->id)>
                        {{ $parent->name }}
                    </option>
                @endforeach
            </select>
            @error('parent_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6">
            <label class="form-label fw-bold">ORDRE D'AFFICHAGE</label>
            <input type="number" name="sort_order" min="0" class="form-control"
                value="{{ old('sort_order', $genre->sort_order ?? 0) }}">
        </div>

        <div class="col-12">
            <label class="form-label fw-bold">DESCRIPTION</label>
            <textarea name="description" rows="4" class="form-control">{{ old('description', $genre->description) }}</textarea>
        </div>

        <div class="col-md-6">
            <label class="form-label fw-bold">IMAGE DU GENRE</label>
            <input type="file" name="image" class="form-control @error('image') is-invalid @enderror"
                accept=".jpg,.jpeg,.png,.webp">
            @error('image')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror

            @if ($genre->image)
                <img src="{{ asset('storage/' . $genre->image) }}" alt="{{ $genre->name }}" class="mt-3"
                    style="max-width:160px;max-height:120px;object-fit:cover">
            @endif
        </div>

        <div class="col-md-6 d-flex align-items-center">
            <div class="form-check mt-4">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" class="form-check-input" id="is_active"
                    @checked(old('is_active', $genre->exists ? $genre->is_active : true))>
                <label class="form-check-label fw-bold" for="is_active">
                    GENRE ACTIF
                </label>
            </div>
        </div>

    </div>
</div>
