<x-app-layout>

    <x-slot name="header">
        <div class="cm-topbar">
            <div class="cm-topbar-brand">
                <span class="cm-status-dot"></span>
                INDOCILE / RÉSEAU INDÉPENDANT
            </div>

            <span>UNE VOIX DE PLUS.</span>
        </div>
    </x-slot>

    <main class="cm-page py-5">

        <div class="container" style="max-width: 950px;">

            <a href="{{ route('communaute') }}" class="cm-hero-link text-dark">
                <i class="bi bi-arrow-left"></i>
                RETOUR AU QUARTIER
            </a>

            <div class="cm-feed-heading mt-4">
                <div>
                    <span class="cm-kicker-dark">DISCUSSION / INDOCILE</span>
                    <h2>LA CONVERSATION<span>.</span></h2>
                </div>
            </div>

            <article class="cm-post">

                <div class="cm-post-avatar cm-avatar-red">
                    {{ mb_strtoupper(mb_substr($post->user?->name ?? 'I', 0, 2)) }}
                </div>

                <div class="cm-post-content">

                    <div class="cm-post-meta">
                        <strong>{{ $post->user?->name ?? 'Membre indocile' }}</strong>
                        <span>{{ $post->created_at->diffForHumans() }}</span>
                    </div>

                    @if ($post->room)
                        <p class="small text-muted mt-3 mb-0">
                            <i class="bi bi-hash"></i>
                            {{ $post->room->name }}
                        </p>
                    @endif

                    <h1 class="mt-3">
                        {{ $post->title ?: 'Discussion sans titre' }}
                    </h1>

                    <div class="my-4" style="line-height: 1.9; white-space: pre-line;">
                        {{ $post->body }}
                    </div>

                    @if ($post->image_path)
                        <img src="{{ asset('storage/' . $post->image_path) }}" alt="Image de la publication"
                            class="img-fluid mb-4">
                    @endif

                    @if ($post->link_url)
                        <p>
                            <a href="{{ $post->link_url }}" target="_blank" rel="noopener noreferrer">
                                <i class="bi bi-link-45deg"></i>
                                OUVRIR LE LIEN PARTAGÉ
                            </a>
                        </p>
                    @endif

                    <div class="cm-post-actions">
                        <span>
                            <i class="bi bi-chat"></i>
                            {{ $post->published_comments_count }} commentaire(s)
                        </span>

                        <span>
                            <i class="bi bi-heart"></i>
                            {{ $post->reactions_count }} réaction(s)
                        </span>
                    </div>

                    @auth
                        <div class="d-flex flex-wrap gap-2 mt-3">
                            @foreach ([
            'like' => '👍',
            'love' => '❤️',
            'fire' => '🔥',
            'idea' => '💡',
        ] as $type => $emoji)
                                <form method="POST" action="{{ route('community.reactions.toggle', $post) }}">
                                    @csrf

                                    <input type="hidden" name="type" value="{{ $type }}">

                                    <button type="submit"
                                        class="btn btn-sm {{ $userReaction?->type === $type ? 'btn-danger' : 'btn-outline-dark' }}">
                                        {{ $emoji }}
                                    </button>
                                </form>
                            @endforeach
                        </div>
                    @endauth

                </div>
            </article>

            {{-- COMMENTAIRES --}}

            <div class="cm-section-heading mt-5">
                <h3>LES <span>RÉPONSES</span></h3>
                <span>{{ $post->published_comments_count }} COMMENTAIRE(S)</span>
            </div>

            @auth
                @if ($post->allow_comments)
                    <form method="POST" action="{{ route('community.comments.store', $post) }}"
                        class="cm-right-widget mb-4">

                        @csrf

                        <label class="form-label fw-bold">
                            AJOUTER À LA CONVERSATION
                        </label>

                        <textarea name="body" class="form-control rounded-0" rows="4" maxlength="2000" required
                            placeholder="Écris quelque chose...">{{ old('body') }}</textarea>

                        @error('body')
                            <div class="text-danger small mt-2">{{ $message }}</div>
                        @enderror

                        <button class="cm-button cm-button-red border-0 mt-3">
                            PUBLIER LE COMMENTAIRE
                            <i class="bi bi-arrow-up-right"></i>
                        </button>
                    </form>
                @endif
            @else
                <div class="cm-right-widget mb-4">
                    <p>Connecte-toi pour participer à la discussion.</p>
                    <a href="{{ route('login') }}" class="cm-button cm-button-red">
                        SE CONNECTER ↗
                    </a>
                </div>
            @endauth

            @forelse ($post->comments as $comment)

                <article class="cm-post">

                    <div class="cm-post-avatar cm-avatar-yellow">
                        {{ mb_strtoupper(mb_substr($comment->user?->name ?? 'I', 0, 2)) }}
                    </div>

                    <div class="cm-post-content">

                        <div class="cm-post-meta">
                            <strong>{{ $comment->user?->name ?? 'Membre indocile' }}</strong>
                            <span>{{ $comment->created_at->diffForHumans() }}</span>
                        </div>

                        <p class="mt-3 mb-0">
                            {{ $comment->body }}
                        </p>

                        @foreach ($comment->replies as $reply)
                            <div class="cm-right-widget mt-3">
                                <div class="cm-post-meta">
                                    <strong>{{ $reply->user?->name ?? 'Membre indocile' }}</strong>
                                    <span>{{ $reply->created_at->diffForHumans() }}</span>
                                </div>

                                <p class="mt-2 mb-0">{{ $reply->body }}</p>
                            </div>
                        @endforeach

                        @auth
                            @if (auth()->id() === $comment->user_id || auth()->user()->hasRole('admin', 'editor'))
                                <form method="POST" action="{{ route('community.comments.destroy', $comment) }}"
                                    class="mt-2" onsubmit="return confirm('Supprimer ce commentaire ?')">
                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-sm btn-link text-danger p-0">
                                        Supprimer
                                    </button>
                                </form>
                            @endif
                        @endauth

                    </div>

                </article>

            @empty
                <div class="cm-welcome-card">
                    <h3>Pas encore de réponse.</h3>
                    <p>La première réaction pourrait venir de toi.</p>
                </div>
            @endforelse

        </div>

    </main>

</x-app-layout>
