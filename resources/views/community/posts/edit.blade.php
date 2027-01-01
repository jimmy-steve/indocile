<x-app-layout>

    <x-slot name="header">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                    <span class="text-uppercase small fw-bold text-danger">
                        INDOCILE / COMMUNAUTÉ
                    </span>
                    <h1 class="fw-black mb-0">MODIFIER MA PUBLICATION</h1>
                    <p class="text-muted mb-0">Reprends ton texte, ajuste tes idées.</p>
                </div>

                <a href="{{ route('communaute.posts.show', $post) }}" class="btn btn-outline-dark">
                    <i class="bi bi-arrow-left me-1"></i>
                    Retour à la publication
                </a>
            </div>
        </div>
    </x-slot>

    <div class="container py-5">

        <div class="row justify-content-center">
            <div class="col-lg-9">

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

                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">

                    <div class="bg-dark text-white p-4">
                        <span class="small text-uppercase text-danger fw-bold">
                            Édition communautaire
                        </span>
                        <h2 class="h3 fw-bold mb-1">MODIFIER TON CONTENU</h2>
                        <p class="text-white-50 mb-0">
                            Tes modifications seront visibles après l'enregistrement.
                        </p>
                    </div>

                    <div class="card-body p-4 p-lg-5">

                        <form action="{{ route('community.posts.update', $post) }}" method="POST"
                            enctype="multipart/form-data">

                            @csrf
                            @method('PUT')

                            <div class="mb-4">
                                <label for="community_room_id" class="form-label fw-bold">
                                    Salon de discussion *
                                </label>

                                <select name="community_room_id" id="community_room_id"
                                    class="form-select form-select-lg" required>

                                    @foreach ($rooms as $room)
                                        <option value="{{ $room->id }}" @selected(old('community_room_id', $post->community_room_id) == $room->id)>
                                            {{ $room->name }}
                                        </option>
                                    @endforeach

                                </select>

                                @error('community_room_id')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="title" class="form-label fw-bold">
                                    Titre
                                </label>

                                <input type="text" name="title" id="title" class="form-control form-control-lg"
                                    maxlength="180" value="{{ old('title', $post->title) }}"
                                    placeholder="Titre de ta publication">

                                @error('title')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="body" class="form-label fw-bold">
                                    Ton message *
                                </label>

                                <textarea name="body" id="body" rows="8" maxlength="5000" class="form-control" required>{{ old('body', $post->body) }}</textarea>

                                @error('body')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            @if ($post->image_path)
                                <div class="mb-4">
                                    <label class="form-label fw-bold">
                                        Image actuelle
                                    </label>

                                    <div>
                                        <img src="{{ Storage::disk('public')->url($post->image_path) }}"
                                            alt="Image actuelle de la publication" class="img-fluid rounded-3"
                                            style="max-height: 280px;">

                                    </div>

                                    <div class="form-text">
                                        Choisis une nouvelle image ci-dessous pour remplacer celle-ci.
                                    </div>
                                </div>
                            @endif

                            <div class="mb-4">
                                <label for="image" class="form-label fw-bold">
                                    Remplacer l'image
                                </label>

                                <input type="file" name="image" id="image" class="form-control"
                                    accept="image/*">

                                <div class="form-text">
                                    JPG, PNG, WEBP. Maximum 5 Mo.
                                </div>

                                @error('image')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="link_url" class="form-label fw-bold">
                                    Lien externe
                                </label>

                                <input type="url" name="link_url" id="link_url" class="form-control"
                                    value="{{ old('link_url', $post->link_url) }}" placeholder="https://...">

                                @error('link_url')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="border-top pt-4 mt-4">
                                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

                                    <a href="{{ route('communaute.posts.show', $post) }}"
                                        class="btn btn-outline-secondary">
                                        Annuler
                                    </a>

                                    <button type="submit" class="btn btn-danger btn-lg px-4">
                                        <i class="bi bi-save me-2"></i>
                                        Enregistrer les modifications
                                    </button>

                                </div>
                            </div>

                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>

</x-app-layout>
