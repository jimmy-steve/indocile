@php
    $selectedContributorIds = old('contributors', isset($issue) ? $issue->contributors->pluck('id')->all() : []);

    $initialMediaId = old('selected_cover_media_id', $selectedCoverMedia?->id);
    $initialMedia = $mediaLibrary->firstWhere('id', $initialMediaId);
    $initialPreview = $initialMedia?->url;

    if (!$initialPreview && $issue->cover_image) {
        $initialPreview = asset('storage/' . $issue->cover_image);
    }
@endphp

<div class="ind-form-section">
    <div class="ind-section-title">01 — Identification du numéro</div>
    <p class="ind-muted mb-4">Rattache ce numéro à une publication existante.</p>

    <div class="row g-3">
        <div class="col-md-6">
            <label for="fanzine_id" class="form-label">Fanzine *</label>
            <select name="fanzine_id" id="fanzine_id" class="form-select" required>
                <option value="">Choisir un fanzine</option>
                @foreach ($fanzines as $fanzine)
                    <option value="{{ $fanzine->id }}" @selected(old('fanzine_id', $issue->fanzine_id) == $fanzine->id)>
                        {{ $fanzine->name }}
                    </option>
                @endforeach
            </select>
            @error('fanzine_id')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6">
            <label for="title" class="form-label">Titre du numéro</label>
            <input type="text" name="title" id="title" class="form-control"
                value="{{ old('title', $issue->title) }}" placeholder="Ex. : Le grand dérangement">
            @error('title')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-3">
            <label for="volume_number" class="form-label">Volume *</label>
            <input type="number" min="1" name="volume_number" id="volume_number" class="form-control"
                value="{{ old('volume_number', $issue->volume_number ?: 1) }}" required>
            @error('volume_number')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-3">
            <label for="issue_number" class="form-label">Numéro *</label>
            <input type="number" min="1" name="issue_number" id="issue_number" class="form-control"
                value="{{ old('issue_number', $issue->issue_number) }}" required>
            @error('issue_number')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6">
            <label for="slug" class="form-label">Adresse personnalisée</label>
            <input type="text" name="slug" id="slug" class="form-control"
                value="{{ old('slug', $issue->slug) }}" placeholder="Générée automatiquement si vide">
            @error('slug')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-12">
            <label for="description" class="form-label">Présentation du numéro</label>
            <textarea name="description" id="description" rows="5" class="form-control"
                placeholder="Présente le contenu, les thèmes et les particularités de ce numéro...">{{ old('description', $issue->description) }}</textarea>
            @error('description')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>
    </div>
</div>

<div class="ind-form-section">
    <div class="ind-section-title">02 — Publication et contenu</div>

    <div class="row g-3">
        <div class="col-md-4">
            <label for="published_at" class="form-label">Date de publication</label>
            <input type="date" name="published_at" id="published_at" class="form-control"
                value="{{ old('published_at', $issue->published_at?->format('Y-m-d')) }}">
            @error('published_at')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-4">
            <label for="page_count" class="form-label">Nombre de pages</label>
            <input type="number" name="page_count" id="page_count" min="1" class="form-control"
                value="{{ old('page_count', $issue->page_count) }}" placeholder="Ex. : 48">
            @error('page_count')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-4">
            <label for="status" class="form-label">Statut *</label>
            <select name="status" id="status" class="form-select" required>
                @foreach ($statuses as $value => $label)
                    <option value="{{ $value }}" @selected(old('status', $issue->status ?: 'draft') === $value)>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
            @error('status')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-12">
            <div class="form-check">
                <input type="hidden" name="is_free" value="0">
                <input type="checkbox" class="form-check-input" name="is_free" id="is_free" value="1"
                    @checked(old('is_free', $issue->is_free ?? true))>
                <label for="is_free" class="form-check-label fw-bold">
                    Numéro offert gratuitement
                </label>
            </div>
        </div>
    </div>
</div>

<div class="ind-form-section">
    <div class="ind-section-title">03 — Couverture</div>
    <p class="ind-muted mb-4">Choisis une image dans la médiathèque centrale.</p>

    <input type="hidden" name="selected_cover_media_id" id="selected_cover_media_id"
        value="{{ $initialMediaId }}">

    <input type="hidden" name="remove_cover_media" id="remove_cover_media" value="0">

    <div class="row g-4">
        <div class="col-md-4">
            <div class="issue-cover-preview" id="issueCoverPreview">
                @if ($initialPreview)
                    <img src="{{ $initialPreview }}" alt="Couverture">
                @else
                    <div class="issue-cover-empty">
                        <i class="bi bi-journal-richtext"></i>
                        <span>Aucune couverture sélectionnée</span>
                    </div>
                @endif
            </div>
        </div>

        <div class="col-md-8">
            <div class="d-flex flex-wrap gap-2 mb-3">
                <button type="button" class="ind-btn ind-btn-primary" data-bs-toggle="modal"
                    data-bs-target="#issueMediaModal">
                    <i class="bi bi-images"></i> Choisir une couverture
                </button>

                <button type="button" class="ind-btn" id="removeIssueCover">
                    <i class="bi bi-trash3"></i> Retirer
                </button>
            </div>

            <label for="cover_image_alt" class="form-label">Texte alternatif</label>
            <input type="text" name="cover_image_alt" id="cover_image_alt" class="form-control"
                value="{{ old('cover_image_alt', $issue->cover_image_alt) }}"
                placeholder="Description de la couverture">

            @error('selected_cover_media_id')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
            @error('cover_image_alt')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror

            <p class="form-text mt-2">
                L'image est réutilisée directement. Elle n'est pas copiée ni supprimée de la médiathèque.
            </p>
        </div>
    </div>
</div>

<div class="ind-form-section">
    <div class="ind-section-title">04 — Édition numérique</div>
    <p class="ind-muted mb-4">Ajoute le fichier PDF consultable ou téléchargeable.</p>

    @if ($issue->pdf_file)
        <div class="issue-pdf-current mb-3">
            <i class="bi bi-file-earmark-pdf"></i>
            <div>
                <strong>Un PDF est actuellement associé à ce numéro.</strong>
                <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($issue->pdf_file) }}"
                    target="_blank" rel="noopener">
                    Consulter le PDF
                </a>
            </div>
        </div>
    @endif

    <div class="row g-3">
        <div class="col-md-8">
            <label for="pdf_file" class="form-label">Fichier PDF</label>
            <input type="file" name="pdf_file" id="pdf_file" class="form-control"
                accept="application/pdf,.pdf">
            <div class="form-text">PDF uniquement. Maximum 50 Mo.</div>
            @error('pdf_file')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        @if ($issue->pdf_file)
            <div class="col-md-4 d-flex align-items-end">
                <div class="form-check mb-2">
                    <input type="hidden" name="remove_pdf_file" value="0">
                    <input type="checkbox" class="form-check-input" name="remove_pdf_file" id="remove_pdf_file"
                        value="1">
                    <label class="form-check-label" for="remove_pdf_file">
                        Retirer le PDF actuel
                    </label>
                </div>
            </div>
        @endif
    </div>
</div>

<div class="ind-form-section">
    <div class="ind-section-title">05 — Collaborateurs</div>
    <p class="ind-muted mb-4">Associe les personnes qui ont participé à ce numéro.</p>

    @if ($contributors->isNotEmpty())
        <div class="row g-2">
            @foreach ($contributors as $contributor)
                <div class="col-md-6 col-xl-4">
                    <label class="issue-contributor-option">
                        <input type="checkbox" name="contributors[]" value="{{ $contributor->id }}"
                            @checked(in_array($contributor->id, $selectedContributorIds))>
                        <span>
                            <strong>{{ $contributor->name }}</strong>
                            <small>{{ $contributor->contributor_type ?: 'Collaborateur' }}</small>
                        </span>
                    </label>
                </div>
            @endforeach
        </div>
    @else
        <div class="alert alert-dark border-secondary">
            Aucun collaborateur n'est encore enregistré.
            Tu pourras en ajouter dans le module des collaborateurs.
        </div>
    @endif

    @error('contributors')
        <div class="text-danger small mt-2">{{ $message }}</div>
    @enderror
    @error('contributors.*')
        <div class="text-danger small mt-2">{{ $message }}</div>
    @enderror
</div>

<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 pt-4">
    <a href="{{ route('admin.fanzine-issues.index') }}" class="ind-btn">
        <i class="bi bi-arrow-left"></i> Retour aux numéros
    </a>

    <button type="submit" class="ind-btn ind-btn-primary">
        <i class="bi bi-check2-circle"></i>
        {{ $issue->exists ? 'Enregistrer les modifications' : 'Créer le numéro' }}
    </button>
</div>

{{-- MODALE MÉDIATHÈQUE --}}
<div class="modal fade" id="issueMediaModal" tabindex="-1" aria-labelledby="issueMediaModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content issue-media-modal">
            <div class="modal-header">
                <div>
                    <div class="issue-kicker">INDOCILE / MÉDIATHÈQUE</div>
                    <h5 class="modal-title" id="issueMediaModalLabel">Choisir une couverture</h5>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                @forelse($mediaLibrary as $media)
                    @if ($loop->first)
                        <div class="row g-3">
                    @endif

                    <div class="col-6 col-md-4 col-lg-3">
                        <button type="button" class="issue-media-item w-100" data-id="{{ $media->id }}"
                            data-url="{{ $media->url }}" data-alt="{{ $media->alt_text ?: $media->title }}">
                            <div class="issue-media-thumb">
                                <img src="{{ $media->url }}" alt="{{ $media->alt_text ?: $media->title }}">
                            </div>
                            <div class="p-2 text-start">
                                <strong class="d-block small text-truncate">{{ $media->title }}</strong>
                                <small class="text-secondary">{{ $media->formatted_size }}</small>
                            </div>
                        </button>
                    </div>

                    @if ($loop->last)
            </div>
            @endif
        @empty
            <div class="text-center py-5">
                <i class="bi bi-images display-3 text-secondary"></i>
                <h5 class="mt-3">Aucune image disponible</h5>
                <a href="{{ route('admin.media.index') }}" class="ind-btn ind-btn-primary mt-2">
                    Ouvrir la médiathèque
                </a>
            </div>
            @endforelse
        </div>

        <div class="modal-footer">
            <a href="{{ route('admin.media.index') }}" class="ind-btn me-auto">
                Gérer les médias
            </a>
            <button type="button" class="ind-btn" data-bs-dismiss="modal">Fermer</button>
        </div>
    </div>
</div>
</div>

<style>
    .issue-cover-preview {
        aspect-ratio: 3/4;
        max-width: 300px;
        background: #151515;
        border: 1px solid #444;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden
    }

    .issue-cover-preview img {
        width: 100%;
        height: 100%;
        object-fit: contain
    }

    .issue-cover-empty {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 12px;
        color: #999;
        text-align: center;
        padding: 20px
    }

    .issue-cover-empty i {
        font-size: 3rem;
        color: #d73535
    }

    .issue-media-modal {
        background: #191919;
        color: #fff;
        border: 1px solid #444
    }

    .issue-media-modal .modal-header,
    .issue-media-modal .modal-footer {
        border-color: #444
    }

    .issue-media-item {
        padding: 0;
        background: #242424;
        color: #fff;
        border: 1px solid #444;
        text-align: left
    }

    .issue-media-item:hover,
    .issue-media-item.is-selected {
        border-color: #dc3545
    }

    .issue-media-thumb {
        aspect-ratio: 1;
        background: #111;
        overflow: hidden
    }

    .issue-media-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover
    }

    .issue-contributor-option {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 13px;
        background: #222;
        border: 1px solid #414141;
        cursor: pointer;
        height: 100%
    }

    .issue-contributor-option:has(input:checked) {
        border-color: #d73535;
        background: #2c2020
    }

    .issue-contributor-option span,
    .issue-contributor-option small {
        display: block
    }

    .issue-contributor-option small {
        color: #aaa;
        font-size: 11px
    }

    .issue-pdf-current {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 15px;
        background: #222;
        border: 1px solid #444
    }

    .issue-pdf-current>i {
        font-size: 30px;
        color: #e34b4b
    }

    .issue-pdf-current a {
        display: block;
        color: #f08080
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const selected = document.getElementById('selected_cover_media_id');
        const remove = document.getElementById('remove_cover_media');
        const preview = document.getElementById('issueCoverPreview');
        const alt = document.getElementById('cover_image_alt');
        const removeButton = document.getElementById('removeIssueCover');

        if (!selected || !preview) return;

        function showImage(url, description) {
            preview.innerHTML = '';
            const image = document.createElement('img');
            image.src = url;
            image.alt = description || 'Couverture du numéro';
            preview.appendChild(image);
        }

        function showEmpty() {
            preview.innerHTML =
                '<div class="issue-cover-empty"><i class="bi bi-journal-richtext"></i><span>Aucune couverture sélectionnée</span></div>';
        }

        document.querySelectorAll('.issue-media-item').forEach(function(item) {
            item.addEventListener('click', function() {
                selected.value = this.dataset.id;
                remove.value = '0';

                showImage(this.dataset.url, this.dataset.alt);

                if (alt && !alt.value) alt.value = this.dataset.alt || '';

                document.querySelectorAll('.issue-media-item').forEach(el => el.classList
                    .remove('is-selected'));
                this.classList.add('is-selected');

                bootstrap.Modal.getInstance(document.getElementById('issueMediaModal'))?.hide();
            });
        });

        removeButton?.addEventListener('click', function() {
            selected.value = '';
            remove.value = '1';
            showEmpty();
            if (alt) alt.value = '';
            document.querySelectorAll('.issue-media-item').forEach(el => el.classList.remove(
                'is-selected'));
        });

        if (selected.value) {
            document.querySelector('.issue-media-item[data-id="' + selected.value + '"]')?.classList.add(
                'is-selected');
        }
    });
</script>
