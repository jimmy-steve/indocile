@php
    $currentCover = $selectedCoverMedia ?? null;
    $currentImage = $currentCover?->url ?? ($post->image_path ? asset('storage/' . $post->image_path) : null);
    $currentAlt = $currentCover?->alt_text ?? '';
@endphp

<style>
    .cp-form-kicker {
        color: #e45b36;
        font-size: .68rem;
        font-weight: 900;
        letter-spacing: .16em;
    }

    .cp-form-panel {
        background: #fff;
        border: 1px solid #e8e1d8;
        padding: 24px;
        margin-bottom: 20px;
    }

    .cp-form-heading {
        font-weight: 900;
        letter-spacing: -.035em;
    }

    .cp-form-label {
        font-size: .72rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .08em;
        margin-bottom: 8px;
    }

    .cp-cover-preview {
        width: 100%;
        max-height: 280px;
        object-fit: cover;
        background: #eee;
        border: 1px solid #ddd;
    }

    .cp-cover-empty {
        min-height: 170px;
        border: 2px dashed #ccc;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: column;
        color: #888;
    }

    .cp-media-card {
        border: 2px solid transparent;
        cursor: pointer;
        padding: 5px;
        height: 100%;
    }

    .cp-media-card:hover {
        border-color: #e45b36;
    }

    .cp-media-card.selected {
        border-color: #d83227;
        background: #fff3ef;
    }

    .cp-media-card img {
        width: 100%;
        height: 110px;
        object-fit: cover;
    }

    .cp-media-name {
        font-size: .7rem;
        display: block;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .cp-switch-card {
        border: 1px solid #e5ded5;
        padding: 15px;
        height: 100%;
    }

    .cp-required {
        color: #d83227;
    }
</style>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="cp-form-panel">
            <span class="cp-form-kicker">LE CONTENU</span>
            <h2 class="cp-form-heading h4 mt-1 mb-4">Ta publication</h2>

            <div class="mb-3">
                <label class="cp-form-label">Salon communautaire <span class="cp-required">*</span></label>
                <select name="community_room_id" class="form-select @error('community_room_id') is-invalid @enderror"
                    required>
                    <option value="">Choisir un salon</option>
                    @foreach ($rooms as $room)
                        <option value="{{ $room->id }}" @selected(old('community_room_id', $post->community_room_id) == $room->id)>
                            {{ $room->name }}
                        </option>
                    @endforeach
                </select>
                @error('community_room_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="cp-form-label">Titre de la publication</label>
                <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                    maxlength="180" value="{{ old('title', $post->title) }}" placeholder="Un titre accrocheur...">
                @error('title')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="cp-form-label">Contenu <span class="cp-required">*</span></label>
                <textarea name="body" rows="12" class="form-control @error('body') is-invalid @enderror" maxlength="5000"
                    required placeholder="Qu'est-ce qui se passe dans le quartier ?">{{ old('body', $post->body) }}</textarea>
                @error('body')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <div class="form-text">Maximum 5 000 caractères.</div>
            </div>

            <div>
                <label class="cp-form-label">Lien externe</label>
                <input type="url" name="link_url" class="form-control @error('link_url') is-invalid @enderror"
                    value="{{ old('link_url', $post->link_url) }}" placeholder="https://...">
                @error('link_url')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="cp-form-panel">
            <span class="cp-form-kicker">IMAGE DE LA PUBLICATION</span>
            <h2 class="cp-form-heading h4 mt-1 mb-3">Couverture et visuel</h2>

            <input type="hidden" name="selected_cover_media_id" id="selected_cover_media_id"
                value="{{ old('selected_cover_media_id', $currentCover?->id) }}">

            <input type="hidden" name="remove_cover_media" id="remove_cover_media" value="0">

            <div id="cp-cover-preview">
                @if ($currentImage)
                    <img src="{{ $currentImage }}" class="cp-cover-preview rounded mb-3" alt="{{ $currentAlt }}">
                @else
                    <div class="cp-cover-empty rounded mb-3">
                        <i class="bi bi-images fs-1 mb-2"></i>
                        <span>Aucune image sélectionnée</span>
                    </div>
                @endif
            </div>

            <div class="d-flex flex-wrap gap-2">
                <button type="button" class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#cpMediaModal">
                    <i class="bi bi-collection me-1"></i> Choisir dans la médiathèque
                </button>

                <button type="button" class="btn btn-outline-danger" id="cp-remove-cover">
                    <i class="bi bi-x-circle me-1"></i> Retirer l'image
                </button>
            </div>

            <div class="form-text mt-2">
                Le fichier reste dans la médiathèque même si tu le retires de cette publication.
            </div>

            @error('selected_cover_media_id')
                <div class="text-danger small mt-2">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="col-lg-4">
        <div class="cp-form-panel">
            <span class="cp-form-kicker">PUBLICATION</span>
            <h2 class="cp-form-heading h5 mt-1 mb-4">Paramètres</h2>

            <div class="mb-4">
                <label class="cp-form-label">Statut</label>
                <select name="status" class="form-select @error('status') is-invalid @enderror">
                    @foreach ($statuses as $value => $label)
                        <option value="{{ $value }}" @selected(old('status', $post->status ?: 'pending') === $value)>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
                @error('status')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="cp-switch-card mb-3">
                <div class="form-check form-switch">
                    <input type="hidden" name="is_pinned" value="0">
                    <input class="form-check-input" type="checkbox" role="switch" name="is_pinned" value="1"
                        id="is_pinned" @checked(old('is_pinned', $post->is_pinned))>
                    <label class="form-check-label fw-bold" for="is_pinned">
                        <i class="bi bi-pin-angle-fill text-danger"></i> Épingler
                    </label>
                </div>
                <small class="text-muted">Mettre cette publication en évidence.</small>
            </div>

            <div class="cp-switch-card">
                <div class="form-check form-switch">
                    <input type="hidden" name="allow_comments" value="0">
                    <input class="form-check-input" type="checkbox" role="switch" name="allow_comments"
                        value="1" id="allow_comments" @checked(old('allow_comments', $post->exists ? $post->allow_comments : true))>
                    <label class="form-check-label fw-bold" for="allow_comments">
                        <i class="bi bi-chat-dots"></i> Autoriser les commentaires
                    </label>
                </div>
                <small class="text-muted">Les membres pourront réagir à la publication.</small>
            </div>
        </div>

        <div class="cp-form-panel">
            <span class="cp-form-kicker">PRÊT À PARTIR ?</span>
            <h2 class="cp-form-heading h5 mt-1">Enregistrer</h2>
            <p class="text-muted small">Vérifie le contenu et les paramètres avant de sauvegarder.</p>

            <button type="submit" class="btn btn-danger w-100 mb-2">
                <i class="bi bi-check2-circle me-1"></i> {{ $submitLabel ?? 'Enregistrer la publication' }}
            </button>

            <a href="{{ route('admin.community-posts.index') }}" class="btn btn-outline-secondary w-100">
                Annuler
            </a>
        </div>
    </div>
</div>

{{-- Médiathèque --}}
<div class="modal fade" id="cpMediaModal" tabindex="-1" aria-labelledby="cpMediaModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-dark text-white">
                <div>
                    <span class="small text-uppercase text-warning fw-bold">INDOCILE / MÉDIATHÈQUE</span>
                    <h5 class="modal-title" id="cpMediaModalLabel">Choisir une image</h5>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                @if ($mediaLibrary->isEmpty())
                    <div class="text-center text-muted py-5">
                        <i class="bi bi-images fs-1 d-block mb-3"></i>
                        Aucune image disponible dans la médiathèque.
                    </div>
                @else
                    <div class="row g-3">
                        @foreach ($mediaLibrary as $media)
                            <div class="col-6 col-md-4 col-lg-3">
                                <button type="button" class="cp-media-card w-100 text-start bg-white"
                                    data-media-id="{{ $media->id }}" data-media-url="{{ $media->url }}"
                                    data-media-alt="{{ $media->alt_text ?? '' }}">
                                    <img src="{{ $media->url }}" alt="{{ $media->alt_text ?? $media->title }}">
                                    <span
                                        class="cp-media-name mt-2">{{ $media->title ?: $media->original_name }}</span>
                                    <small class="text-muted">{{ $media->formatted_size }}</small>
                                </button>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Fermer</button>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const mediaInput = document.getElementById('selected_cover_media_id');
        const removeInput = document.getElementById('remove_cover_media');
        const preview = document.getElementById('cp-cover-preview');
        const removeButton = document.getElementById('cp-remove-cover');

        if (!mediaInput || !preview || !removeInput) return;

        function renderPreview(url, alt) {
            preview.innerHTML = '';

            if (url) {
                const image = document.createElement('img');
                image.src = url;
                image.alt = alt || '';
                image.className = 'cp-cover-preview rounded mb-3';
                preview.appendChild(image);
            } else {
                const empty = document.createElement('div');
                empty.className = 'cp-cover-empty rounded mb-3';
                empty.innerHTML =
                '<i class="bi bi-images fs-1 mb-2"></i><span>Aucune image sélectionnée</span>';
                preview.appendChild(empty);
            }
        }

        document.querySelectorAll('.cp-media-card').forEach(function(card) {
            card.addEventListener('click', function() {
                mediaInput.value = this.dataset.mediaId;
                removeInput.value = '0';

                document.querySelectorAll('.cp-media-card').forEach(item => item.classList
                    .remove('selected'));
                this.classList.add('selected');

                renderPreview(this.dataset.mediaUrl, this.dataset.mediaAlt);

                const modalElement = document.getElementById('cpMediaModal');
                const modal = bootstrap.Modal.getInstance(modalElement);
                if (modal) modal.hide();
            });
        });

        removeButton?.addEventListener('click', function() {
            mediaInput.value = '';
            removeInput.value = '1';
            document.querySelectorAll('.cp-media-card').forEach(item => item.classList.remove(
                'selected'));
            renderPreview('', '');
        });
    });
</script>
