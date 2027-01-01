<x-app-layout>
    <x-slot name="header">
        <div class="media-header">
            <div>
                <span class="media-kicker">INDOCILE / MÉDIATHÈQUE</span>
                <h1 class="media-page-title">IMPORTER<span>.</span></h1>
                <p class="media-header-description">Ajouter de nouvelles ressources à la bibliothèque.</p>
            </div>

            <a href="{{ route('admin.media.index') }}" class="btn media-secondary-btn">
                <i class="bi bi-arrow-left me-2"></i> RETOUR À LA MÉDIATHÈQUE
            </a>
        </div>
    </x-slot>

    <div class="container media-dashboard py-4">
        <div class="media-editor-heading mb-4">
            <span class="media-kicker">NOUVELLE COLLECTION</span>
            <h2>FAIRE ENTRER DU CONTENU.</h2>
            <p>Importe tes fichiers et organise-les dès maintenant.</p>
        </div>

        <form action="{{ route('admin.media.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="media-editor-panel">
                        <h3 class="media-panel-title">01 / FICHIERS À IMPORTER</h3>

                        <label for="media-files" class="media-upload-zone">
                            <input type="file" name="files[]" id="media-files" class="d-none" multiple
                                accept=".jpg,.jpeg,.png,.webp,.gif,.pdf,.doc,.docx,.txt,.mp4,.webm,.mp3,.wav,.ogg"
                                required>

                            <span class="media-upload-icon">
                                <i class="bi bi-cloud-arrow-up"></i>
                            </span>
                            <strong>GLISSE TES FICHIERS ICI</strong>
                            <span>ou clique pour parcourir ton ordinateur</span>
                            <small>Images, vidéos, audio et documents — maximum 50 Mo par fichier.</small>
                        </label>

                        <div id="media-file-list" class="media-selected-files mt-3">
                            <span class="text-muted small">Aucun fichier sélectionné.</span>
                        </div>

                        @error('files')
                            <div class="text-danger small mt-2">{{ $message }}</div>
                        @enderror

                        @error('files.*')
                            <div class="text-danger small mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="media-editor-panel mt-4">
                        <h3 class="media-panel-title">02 / ORGANISATION</h3>

                        <div class="mb-3">
                            <label class="media-form-label" for="title">TITRE COMMUN (FACULTATIF)</label>
                            <input type="text" name="title" id="title" value="{{ old('title') }}"
                                class="form-control media-input" placeholder="Ex. Photographies du festival...">
                            <small class="text-muted">
                                Si tu importes plusieurs fichiers, laisse ce champ vide pour conserver leurs noms
                                individuels.
                            </small>
                        </div>

                        <div>
                            <label class="media-form-label">CATÉGORIES</label>
                            <div class="media-category-selection">
                                @forelse($categories as $category)
                                    <label class="media-category-option">
                                        <input type="checkbox" name="category_ids[]" value="{{ $category->id }}"
                                            @checked(in_array($category->id, old('category_ids', [])))>
                                        <span>
                                            @if ($category->icon)
                                                <i class="{{ $category->icon }}"></i>
                                            @else
                                                <i class="bi bi-folder2"></i>
                                            @endif
                                            {{ $category->name }}
                                        </span>
                                    </label>
                                @empty
                                    <p class="text-muted mb-0">
                                        Aucune catégorie disponible. Tu pourras organiser les fichiers plus tard.
                                    </p>
                                @endforelse
                            </div>
                            @error('category_ids')
                                <div class="text-danger small mt-2">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <aside class="media-side-panel">
                        <span class="media-kicker">À SAVOIR</span>
                        <h3>UNE MÉDIATHÈQUE BIEN ORGANISÉE.</h3>
                        <p>
                            Les médias importés pourront ensuite être associés
                            à plusieurs contenus d'INDOCILE.
                        </p>

                        <ul class="media-check-list">
                            <li><i class="bi bi-check-circle"></i> Articles et publications</li>
                            <li><i class="bi bi-check-circle"></i> Artistes et albums</li>
                            <li><i class="bi bi-check-circle"></i> Événements culturels</li>
                            <li><i class="bi bi-check-circle"></i> Fanzines et répertoire</li>
                        </ul>

                        <div class="media-side-warning">
                            <i class="bi bi-info-circle"></i>
                            Les fichiers sont stockés dans le disque public de l'application.
                        </div>

                        <button type="submit" class="btn media-primary-btn w-100 mt-4">
                            <i class="bi bi-cloud-arrow-up me-2"></i>
                            LANCER L'IMPORTATION
                        </button>

                        <a href="{{ route('admin.media.index') }}" class="btn media-cancel-btn w-100 mt-2">
                            ANNULER
                        </a>
                    </aside>
                </div>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const input = document.getElementById('media-files');
            const list = document.getElementById('media-file-list');

            input.addEventListener('change', function() {
                list.innerHTML = '';

                if (!this.files.length) {
                    list.innerHTML = '<span class="text-muted small">Aucun fichier sélectionné.</span>';
                    return;
                }

                Array.from(this.files).forEach(file => {
                    const item = document.createElement('div');
                    item.className = 'media-selected-file';

                    const name = document.createElement('span');
                    name.textContent = file.name;

                    const size = document.createElement('small');
                    size.textContent = (file.size / 1024 / 1024).toFixed(2) + ' Mo';

                    item.appendChild(name);
                    item.appendChild(size);
                    list.appendChild(item);
                });
            });
        });
    </script>
</x-app-layout>
