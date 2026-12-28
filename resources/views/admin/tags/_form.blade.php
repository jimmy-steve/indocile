@php
    $editing = isset($tag);
@endphp

@include('admin.partials.form-errors')

<div class="ind-admin-panel">
    <div class="ind-admin-panel-heading">INFORMATIONS DE L'ÉTIQUETTE</div>

    <div class="p-4">

        <div class="mb-3">
            <label class="form-label fw-bold">Nom *</label>
            <input type="text" name="name" class="form-control" required value="{{ old('name', $tag->name ?? '') }}"
                placeholder="Ex. Punk">
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Slug</label>
            <input type="text" name="slug" class="form-control" value="{{ old('slug', $tag->slug ?? '') }}"
                placeholder="punk">
            <div class="form-text">Laisse vide pour générer automatiquement.</div>
        </div>

        <div class="mb-4">
            <label class="form-label fw-bold">Description</label>
            <textarea name="description" class="form-control" rows="4">{{ old('description', $tag->description ?? '') }}</textarea>
        </div>

        <div class="d-flex justify-content-between">
            <a href="{{ route('admin.tags.index') }}" class="btn btn-outline-secondary">
                Retour
            </a>

            <button class="btn btn-danger">
                <i class="bi bi-save me-1"></i>
                {{ $editing ? 'Enregistrer' : 'Créer l’étiquette' }}
            </button>
        </div>

    </div>
</div>
