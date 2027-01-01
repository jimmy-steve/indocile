<div class="media-editor-panel">
    <h3 class="media-panel-title">INFORMATIONS DU MÉDIA</h3>

    <div class="mb-3">
        <label for="title" class="media-form-label">TITRE</label>
        <input type="text" name="title" id="title" class="form-control media-input"
            value="{{ old('title', $media->title) }}" placeholder="Donne un titre à ce média">
        @error('title')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="alt_text" class="media-form-label">TEXTE ALTERNATIF</label>
        <input type="text" name="alt_text" id="alt_text" class="form-control media-input"
            value="{{ old('alt_text', $media->alt_text) }}" placeholder="Décris l'image pour l'accessibilité">
        @error('alt_text')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="description" class="media-form-label">DESCRIPTION</label>
        <textarea name="description" id="description" rows="5" class="form-control media-input"
            placeholder="Informations complémentaires...">{{ old('description', $media->description) }}</textarea>
        @error('description')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div>
        <label class="media-form-label">CATÉGORIES</label>

        <div class="media-category-selection">
            @foreach ($categories as $category)
                <label class="media-category-option">
                    <input type="checkbox" name="category_ids[]" value="{{ $category->id }}"
                        @checked(in_array($category->id, old('category_ids', $media->categories->pluck('id')->all())))>
                    <span>
                        @if ($category->icon)
                            <i class="{{ $category->icon }}"></i>
                        @else
                            <i class="bi bi-folder2"></i>
                        @endif
                        {{ $category->name }}
                    </span>
                </label>
            @endforeach
        </div>

        @error('category_ids')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>
</div>
