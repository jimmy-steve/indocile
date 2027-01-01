<x-app-layout>

    <x-slot name="header">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                    <span class="text-uppercase small fw-bold text-danger">
                        INDOCILE / ATELIER DE PUBLICATION
                    </span>
                    <h1 class="fw-black mb-0">FAIS DU BRUIT<span class="text-danger">.</span></h1>
                    <p class="text-muted mb-0">Une idée mérite de circuler.</p>
                </div>

                <a href="{{ route('dashboard') }}" class="btn btn-outline-dark">
                    <i class="bi bi-arrow-left me-1"></i>
                    Mon espace membre
                </a>
            </div>
        </div>
    </x-slot>

    @php
        $inspirations = [
            [
                'icon' => 'bi-lightbulb',
                'category' => 'IDÉE',
                'title' => 'Une idée qui mérite mieux',
                'description' => 'Quelle idée, selon toi, devrait être davantage connue ou discutée ?',
                'prompt' => 'J’ai une idée que j’aimerais partager avec vous...',
                'body' =>
                    "J’aimerais lancer une réflexion sur...\n\nPourquoi c’est important pour moi :\n\nEt vous, qu’en pensez-vous ?",
            ],
            [
                'icon' => 'bi-compass',
                'category' => 'DÉCOUVERTE',
                'title' => 'Une belle découverte',
                'description' => 'Un artiste, un site, un livre, un lieu ou un projet indépendant à faire découvrir.',
                'prompt' => 'Je viens de découvrir quelque chose qui mérite votre attention...',
                'body' =>
                    "Je viens de découvrir :\n\nCe qui m’a accroché :\n\nPourquoi je vous le recommande :\n\nLien ou référence :",
            ],
            [
                'icon' => 'bi-chat-square-heart',
                'category' => 'DISCUSSION',
                'title' => 'Lancer une discussion',
                'description' => 'Une question ouverte qui donne envie aux autres membres de participer.',
                'prompt' => 'J’aimerais avoir votre avis sur...',
                'body' =>
                    "J’aimerais connaître votre opinion sur...\n\nDe mon côté, je pense que...\n\nEt vous, quelle est votre expérience ?",
            ],
            [
                'icon' => 'bi-megaphone',
                'category' => 'PROJET',
                'title' => 'Faire connaître un projet',
                'description' => 'Présente une initiative, une création, un événement ou une démarche.',
                'prompt' => 'Je souhaite vous présenter un projet qui me tient à cœur...',
                'body' =>
                    "Voici le projet :\n\nL’idée derrière cette initiative :\n\nOù en est le projet :\n\nComment le découvrir ou y participer :",
            ],
            [
                'icon' => 'bi-fire',
                'category' => 'OPINION',
                'title' => 'Prendre position',
                'description' => 'Exprime une opinion, défends un point de vue et ouvre le dialogue.',
                'prompt' => 'Il y a quelque chose dont j’aimerais parler franchement...',
                'body' =>
                    "Je pense que...\n\nVoici pourquoi :\n\nCe que j’aimerais voir changer :\n\nQu’en pensez-vous ?",
            ],
            [
                'icon' => 'bi-question-circle',
                'category' => 'ENTRAIDE',
                'title' => 'Demander un coup de main',
                'description' => 'Une question, un problème ou un conseil à demander à la communauté.',
                'prompt' => 'J’aurais besoin de vos conseils concernant...',
                'body' =>
                    "Voici ma situation :\n\nCe que j’ai déjà essayé :\n\nCe que je cherche :\n\nMerci pour vos pistes et vos conseils !",
            ],
        ];

        $openers = [
            'Je viens de tomber sur quelque chose qui mérite d’être partagé...',
            'Il y a une question qui me trotte dans la tête depuis quelque temps...',
            'J’aimerais vous faire découvrir une initiative indépendante...',
            'Je suis curieux de connaître votre point de vue sur...',
            'On ne parle pas assez de...',
            'Voici une découverte que je ne pouvais pas garder pour moi...',
            'J’aimerais savoir si je suis le seul à penser que...',
            'Petit partage du jour :',
        ];
    @endphp

    <div class="container py-5 ind-post-creator">

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Quelques corrections sont nécessaires :</strong>
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if ($rooms->isEmpty())

            <div class="ind-creator-empty">
                <i class="bi bi-chat-square-text"></i>
                <h2>AUCUN SALON DISPONIBLE.</h2>
                <p>Il n'y a actuellement aucun salon actif pour publier.</p>
                <a href="{{ route('communaute') }}" class="btn btn-dark">Retour à la communauté</a>
            </div>
        @else
            <div class="ind-creator-intro mb-4">
                <div>
                    <span class="ind-creator-kicker">01 / TON ESPACE D'EXPRESSION</span>
                    <h2>LES IDÉES SONT FAITES<br>POUR <span>CIRCULER.</span></h2>
                    <p>Une découverte, une opinion, une question ou un projet. Ici, tu as la parole.</p>
                </div>
                <div class="ind-creator-stamp">
                    <span>100 %</span>
                    <strong>INDÉPENDANT</strong>
                    <small>LIBRE DE PARLER</small>
                </div>
            </div>

            <div class="row g-4">

                {{-- COLONNE ÉDITION --}}
                <div class="col-lg-8">

                    <form id="indPostForm" action="{{ route('community.posts.store') }}" method="POST"
                        enctype="multipart/form-data">

                        @csrf

                        {{-- CHOISIR UNE INSPIRATION --}}
                        <section class="ind-creator-panel mb-4">
                            <div class="ind-creator-section-title">
                                <div>
                                    <span>02 / TROUVE TON ANGLE</span>
                                    <h3>DE QUOI VEUX-TU PARLER ?</h3>
                                </div>
                                <i class="bi bi-lightbulb"></i>
                            </div>

                            <p class="ind-creator-help">
                                Choisis une piste pour démarrer. Tu peux modifier tout le contenu ensuite.
                            </p>

                            <div class="row g-2">
                                @foreach ($inspirations as $index => $idea)
                                    <div class="col-md-6">
                                        <button type="button" class="ind-inspiration-card"
                                            data-title="{{ $idea['title'] }}" data-prompt="{{ $idea['prompt'] }}"
                                            data-body="{{ $idea['body'] }}" onclick="indUseInspiration(this)">

                                            <div class="ind-inspiration-icon">
                                                <i class="bi {{ $idea['icon'] }}"></i>
                                            </div>

                                            <div>
                                                <span>{{ $idea['category'] }}</span>
                                                <strong>{{ $idea['title'] }}</strong>
                                                <small>{{ $idea['description'] }}</small>
                                            </div>

                                            <i class="bi bi-arrow-up-right ind-inspiration-arrow"></i>
                                        </button>
                                    </div>
                                @endforeach
                            </div>
                        </section>

                        {{-- FORMULAIRE --}}
                        <section class="ind-creator-panel mb-4">

                            <div class="ind-creator-section-title">
                                <div>
                                    <span>03 / CONSTRUIS TA PUBLICATION</span>
                                    <h3>TON MESSAGE.</h3>
                                </div>
                                <i class="bi bi-pencil-square"></i>
                            </div>

                            <div class="mb-4">
                                <label for="community_room_id" class="form-label">
                                    SALON DE DISCUSSION <span>*</span>
                                </label>

                                <select name="community_room_id" id="community_room_id"
                                    class="form-select form-select-lg" required>
                                    <option value="">Choisir un salon</option>
                                    @foreach ($rooms as $room)
                                        <option value="{{ $room->id }}" @selected(old('community_room_id') == $room->id)>
                                            {{ $room->name }}
                                        </option>
                                    @endforeach
                                </select>

                                @error('community_room_id')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="title" class="form-label">TITRE DE TA PUBLICATION</label>

                                <input type="text" name="title" id="title" class="form-control form-control-lg"
                                    maxlength="180" value="{{ old('title') }}"
                                    placeholder="Une phrase qui donne envie de lire...">

                                <div class="ind-field-hint">
                                    Un titre clair, intriguant ou provocateur. À toi de choisir.
                                </div>
                            </div>

                            <div class="mb-3">
                                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                                    <label for="body" class="form-label mb-0">TON TEXTE <span>*</span></label>
                                    <span class="ind-writing-count"><strong id="indCharCount">0</strong> / 5000</span>
                                </div>

                                <textarea name="body" id="body" rows="12" maxlength="5000" class="form-control ind-writing-area"
                                    placeholder="Commence par une idée. Le reste viendra..." required>{{ old('body') }}</textarea>

                                <div class="ind-writing-progress">
                                    <div id="indWritingProgress"></div>
                                </div>

                                <div class="ind-writing-status" id="indWritingStatus">
                                    Ta page blanche attend ta première idée.
                                </div>

                                @error('body')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            {{-- AMORCES --}}
                            <div class="ind-writing-prompts">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <strong><i class="bi bi-chat-quote me-2"></i>UNE PISTE POUR COMMENCER</strong>
                                    <span>CLIQUE POUR UTILISER</span>
                                </div>

                                <div class="d-flex flex-wrap gap-2">
                                    @foreach ($openers as $opener)
                                        <button type="button" class="ind-opener-chip"
                                            data-opener="{{ $opener }}" onclick="indUseOpener(this)">
                                            {{ $opener }}
                                        </button>
                                    @endforeach
                                </div>
                            </div>

                        </section>

                        {{-- MÉDIAS --}}
                        <section class="ind-creator-panel mb-4">

                            <div class="ind-creator-section-title">
                                <div>
                                    <span>04 / ENRICHIS TON MESSAGE</span>
                                    <h3>IMAGE ET LIEN.</h3>
                                </div>
                                <i class="bi bi-images"></i>
                            </div>

                            <div class="ind-media-tip mb-4">
                                <i class="bi bi-camera"></i>
                                <div>
                                    <strong>Une image vaut parfois mille mots.</strong>
                                    <p>Ajoute une photo, une affiche, une illustration ou une image pertinente.</p>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="image" class="form-label">IMAGE DE LA PUBLICATION</label>

                                <input type="file" name="image" id="image" class="form-control"
                                    accept="image/*">

                                <div class="ind-field-hint">JPG, PNG ou WEBP. Maximum 5 Mo.</div>

                                <div id="indImagePreview" class="ind-image-preview d-none mt-3">
                                    <img id="indPreviewImage" src="" alt="Aperçu de l'image">
                                    <button type="button" onclick="indRemoveImage()" aria-label="Retirer l'image">
                                        <i class="bi bi-x-lg"></i>
                                    </button>
                                </div>

                                @error('image')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div>
                                <label for="link_url" class="form-label">UN LIEN À PARTAGER</label>
                                <input type="url" name="link_url" id="link_url" class="form-control"
                                    value="{{ old('link_url') }}" placeholder="https://...">
                                <div class="ind-field-hint">
                                    Un site, une vidéo, une entrevue, un projet ou une ressource.
                                </div>
                                @error('link_url')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                        </section>

                        {{-- APERÇU --}}
                        <section class="ind-creator-panel mb-4">
                            <div class="ind-creator-section-title">
                                <div>
                                    <span>05 / AVANT LA DIFFUSION</span>
                                    <h3>APERÇU DE TA PUBLICATION.</h3>
                                </div>
                                <i class="bi bi-eye"></i>
                            </div>

                            <div class="ind-post-preview">
                                <div class="ind-preview-top">
                                    <span><i class="bi bi-circle-fill"></i> APERÇU COMMUNAUTAIRE</span>
                                    <span>INDOCILE</span>
                                </div>

                                <h4 id="indPreviewTitle">Le titre de ta publication apparaîtra ici.</h4>
                                <p id="indPreviewBody">Ton texte apparaîtra ici au fur et à mesure de ta rédaction.</p>
                                <div id="indPreviewLink" class="d-none"></div>
                            </div>
                        </section>

                        {{-- ACTIONS --}}
                        <div class="ind-creator-actions">
                            <a href="{{ route('communaute') }}" class="btn btn-outline-dark">
                                <i class="bi bi-x-lg me-2"></i>ANNULER
                            </a>

                            <button type="submit" class="btn btn-danger btn-lg">
                                <i class="bi bi-megaphone-fill me-2"></i>
                                DIFFUSER MA PUBLICATION
                            </button>
                        </div>

                    </form>
                </div>

                {{-- COLONNE INSPIRATION --}}
                <aside class="col-lg-4">

                    <div class="ind-creator-sidebar">

                        <div class="ind-creator-sidebar-heading">
                            <span>TON PETIT COUP DE POUCE</span>
                            <i class="bi bi-lightning-charge-fill"></i>
                        </div>

                        <h3>LA PAGE BLANCHE<br>N'EST PAS UNE <span>IMPASSE.</span></h3>

                        <p>
                            Une bonne publication n'a pas besoin d'être parfaite.
                            Elle doit simplement avoir quelque chose à partager.
                        </p>

                        <div class="ind-idea-list">
                            <strong>QUELQUES QUESTIONS POUR T'INSPIRER</strong>

                            <div><span>01</span> Qu'as-tu découvert récemment qui t'a marqué ?</div>
                            <div><span>02</span> Quel projet indépendant mériterait plus de visibilité ?</div>
                            <div><span>03</span> Quel sujet aimerais-tu voir débattu ici ?</div>
                            <div><span>04</span> Quelle ressource aimerais-tu recommander ?</div>
                            <div><span>05</span> Quelle expérience pourrais-tu partager ?</div>
                            <div><span>06</span> De quel conseil aurais-tu besoin ?</div>
                        </div>

                        <div class="ind-creator-manifesto">
                            <span>LE RAPPEL INDOCILE</span>
                            <strong>ÉCRIS VRAI.<br>PARTAGE LIBRE.<br>RESTE INDOCILE.</strong>
                        </div>

                        <div class="ind-writing-tips">
                            <strong>AVANT DE PUBLIER</strong>
                            <p><i class="bi bi-check2"></i> Ton idée principale est-elle claire ?</p>
                            <p><i class="bi bi-check2"></i> Ton texte est-il facile à lire ?</p>
                            <p><i class="bi bi-check2"></i> Ton lien fonctionne-t-il ?</p>
                            <p><i class="bi bi-check2"></i> Ton contenu respecte-t-il les autres ?</p>
                        </div>

                    </div>

                </aside>

            </div>

        @endif

        <div class="ind-creator-footer">
            INDOCILE / LE WEB HORS DES RANGS. <span>TA VOIX A SA PLACE ICI.</span>
        </div>

    </div>

    <script>
        function indUseInspiration(button) {
            const title = document.getElementById('title');
            const body = document.getElementById('body');

            title.value = button.dataset.title;
            body.value = button.dataset.body;

            indUpdateWriting();
            indUpdatePreview();

            document.querySelectorAll('.ind-inspiration-card').forEach(card => {
                card.classList.remove('active');
            });

            button.classList.add('active');

            body.focus();
        }

        function indUseOpener(button) {
            const body = document.getElementById('body');
            const opener = button.dataset.opener;

            body.value = body.value.trim() ?
                body.value.trim() + '\n\n' + opener + '\n\n' :
                opener + '\n\n';

            indUpdateWriting();
            indUpdatePreview();
            body.focus();
        }

        function indUpdateWriting() {
            const body = document.getElementById('body');
            const count = body.value.length;
            const percentage = Math.min((count / 5000) * 100, 100);

            document.getElementById('indCharCount').textContent = count;
            document.getElementById('indWritingProgress').style.width = percentage + '%';

            let status = 'Ta page blanche attend ta première idée.';

            if (count > 0 && count < 100) status = 'C’est parti ! Développe ton idée.';
            if (count >= 100 && count < 400) status = 'Ton idée prend forme.';
            if (count >= 400 && count < 1000) status = 'Tu construis quelque chose d’intéressant.';
            if (count >= 1000) status = 'Une belle contribution prend forme !';

            document.getElementById('indWritingStatus').textContent = status;
        }

        function indUpdatePreview() {
            const title = document.getElementById('title').value.trim();
            const body = document.getElementById('body').value.trim();
            const link = document.getElementById('link_url').value.trim();

            document.getElementById('indPreviewTitle').textContent =
                title || 'Le titre de ta publication apparaîtra ici.';

            document.getElementById('indPreviewBody').textContent =
                body || 'Ton texte apparaîtra ici au fur et à mesure de ta rédaction.';

            const previewLink = document.getElementById('indPreviewLink');

            if (link) {
                previewLink.textContent = '↗ ' + link;
                previewLink.classList.remove('d-none');
            } else {
                previewLink.classList.add('d-none');
            }
        }

        document.getElementById('body')?.addEventListener('input', () => {
            indUpdateWriting();
            indUpdatePreview();
        });

        document.getElementById('title')?.addEventListener('input', indUpdatePreview);
        document.getElementById('link_url')?.addEventListener('input', indUpdatePreview);

        document.getElementById('image')?.addEventListener('change', function() {
            const file = this.files[0];

            if (!file) return;

            if (!file.type.startsWith('image/')) {
                this.value = '';
                return;
            }

            const reader = new FileReader();

            reader.onload = event => {
                document.getElementById('indPreviewImage').src = event.target.result;
                document.getElementById('indImagePreview').classList.remove('d-none');
            };

            reader.readAsDataURL(file);
        });

        function indRemoveImage() {
            document.getElementById('image').value = '';
            document.getElementById('indPreviewImage').src = '';
            document.getElementById('indImagePreview').classList.add('d-none');
        }

        indUpdateWriting();
        indUpdatePreview();
    </script>

</x-app-layout>
