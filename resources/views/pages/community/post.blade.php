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

    <main class="cm-post-page">

        <div class="cm-post-container">

            {{-- RETOUR --}}
            <a href="{{ route('communaute') }}" class="cm-back-link">
                <i class="bi bi-arrow-left"></i>
                RETOUR AU QUARTIER
            </a>

            {{-- EN-TÊTE --}}
            <header class="cm-post-page-heading">
                <span class="cm-kicker-dark">COMMUNAUTÉ / DISCUSSION</span>
                <h1>LA CONVERSATION<span>.</span></h1>
                <p>Des idées, des désaccords, des découvertes. Bref, du monde vivant.</p>
            </header>

            {{-- PUBLICATION PRINCIPALE --}}
            <article class="cm-post-detail">

                <div class="cm-post-detail-avatar">
                    {{ mb_strtoupper(mb_substr($post->user?->name ?? 'I', 0, 2)) }}
                </div>

                <div class="cm-post-detail-main">

                    <div class="cm-post-detail-meta">
                        <div>
                            <strong>{{ $post->user?->name ?? 'Membre indocile' }}</strong>
                            <span>{{ $post->created_at->diffForHumans() }}</span>
                        </div>

                        @if ($post->is_pinned)
                            <span class="cm-pinned-label">
                                <i class="bi bi-pin-angle-fill"></i> ÉPINGLÉE
                            </span>
                        @endif
                    </div>

                    @if ($post->room)
                        <div class="cm-post-detail-room">
                            <i class="bi bi-hash"></i>
                            {{ $post->room->name }}
                        </div>
                    @endif

                    <h2 class="cm-post-detail-title">
                        {{ $post->title ?: 'Discussion sans titre' }}
                    </h2>

                    <div class="cm-post-detail-body">
                        {{ $post->body }}
                    </div>

                    @if ($post->image_path)
                        <div class="cm-post-detail-image">
                            <img src="{{ asset('storage/' . $post->image_path) }}"
                                alt="Image partagée par {{ $post->user?->name ?? 'un membre' }}">
                        </div>
                    @endif

                    @if ($post->link_url)
                        <a href="{{ $post->link_url }}" target="_blank" rel="noopener noreferrer"
                            class="cm-shared-link">
                            <i class="bi bi-link-45deg"></i>
                            OUVRIR LE LIEN PARTAGÉ
                            <i class="bi bi-arrow-up-right ms-auto"></i>
                        </a>
                    @endif

                    <div class="cm-post-detail-footer">
                        <span>
                            <i class="bi bi-chat-left-text"></i>
                            {{ $post->published_comments_count }} commentaire(s)
                        </span>

                        <span>
                            <i class="bi bi-heart"></i>
                            {{ $post->reactions_count }} réaction(s)
                        </span>
                    </div>

                    {{-- RÉACTIONS --}}
                    @auth
                        <div class="cm-reaction-area">
                            <span class="cm-reaction-label">AJOUTER UNE RÉACTION</span>

                            <div class="cm-reaction-list">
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
                                            class="cm-reaction-button {{ $userReaction?->type === $type ? 'is-active' : '' }}"
                                            aria-label="Réagir avec {{ $type }}">
                                            {{ $emoji }}
                                        </button>
                                    </form>
                                @endforeach
                            </div>
                        </div>
                    @else
                        <p class="cm-login-notice">
                            <a href="{{ route('login') }}">Connecte-toi</a>
                            pour réagir à cette publication.
                        </p>
                    @endauth

                    {{-- ACTIONS AUTEUR --}}
                    @auth
                        @if (auth()->id() === $post->user_id || auth()->user()->hasRole('admin', 'editor'))
                            <div class="cm-post-owner-actions">
                                <span>GESTION DE LA PUBLICATION</span>

                                <form method="POST" action="{{ route('community.posts.destroy', $post) }}"
                                    onsubmit="return confirm('Supprimer définitivement cette publication ?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit">
                                        <i class="bi bi-trash3"></i>
                                        SUPPRIMER LA PUBLICATION
                                    </button>
                                </form>
                            </div>
                        @endif
                    @endauth

                </div>
            </article>

            {{-- CONVERSATION --}}
            <section class="cm-discussion-section">

                <div class="cm-discussion-heading">
                    <div>
                        <span class="cm-kicker-dark">LE QUARTIER PREND LA PAROLE</span>
                        <h2>LES RÉPONSES<span>.</span></h2>
                    </div>

                    <span class="cm-comment-count">
                        {{ $post->published_comments_count }} COMMENTAIRE(S)
                    </span>
                </div>

                {{-- NOUVEAU COMMENTAIRE --}}
                @auth
                    @if ($post->allow_comments)
                        <form method="POST" action="{{ route('community.comments.store', $post) }}"
                            class="cm-comment-form">

                            @csrf

                            <label for="comment-body">
                                TON MOT À DIRE ?
                            </label>

                            <textarea id="comment-body" name="body" rows="4" maxlength="2000" required
                                placeholder="Écris quelque chose. On t'écoute...">{{ old('body') }}</textarea>

                            @error('body')
                                <p class="cm-form-error">{{ $message }}</p>
                            @enderror

                            <button type="submit" class="cm-comment-submit">
                                PUBLIER LE COMMENTAIRE
                                <i class="bi bi-arrow-up-right"></i>
                            </button>

                        </form>
                    @else
                        <div class="cm-login-notice">
                            <i class="bi bi-lock"></i>
                            Les commentaires sont fermés pour cette publication.
                        </div>
                    @endif
                @else
                    <div class="cm-login-notice">
                        <p>Tu as quelque chose à dire ?</p>
                        <a href="{{ route('login') }}" class="cm-comment-submit">
                            SE CONNECTER POUR PARTICIPER
                            <i class="bi bi-arrow-up-right"></i>
                        </a>
                    </div>
                @endauth

                {{-- LISTE DES COMMENTAIRES --}}
                <div class="cm-comments-list">

                    @forelse ($post->comments as $comment)

                        <article class="cm-comment" id="comment-{{ $comment->id }}">

                            <div class="cm-comment-avatar">
                                {{ mb_strtoupper(mb_substr($comment->user?->name ?? 'I', 0, 2)) }}
                            </div>

                            <div class="cm-comment-main">

                                <div class="cm-comment-meta">
                                    <strong>{{ $comment->user?->name ?? 'Membre indocile' }}</strong>
                                    <span>{{ $comment->created_at->diffForHumans() }}</span>
                                </div>

                                <div class="cm-comment-body">
                                    {{ $comment->body }}
                                </div>

                                {{-- RÉPONSES --}}
                                @foreach ($comment->replies as $reply)
                                    <div class="cm-comment-reply">

                                        <div class="cm-comment-avatar cm-comment-avatar-reply">
                                            {{ mb_strtoupper(mb_substr($reply->user?->name ?? 'I', 0, 2)) }}
                                        </div>

                                        <div class="cm-comment-reply" id="comment-{{ $reply->id }}">
                                            <div class="cm-comment-meta">
                                                <strong>{{ $reply->user?->name ?? 'Membre indocile' }}</strong>
                                                <span>{{ $reply->created_at->diffForHumans() }}</span>
                                            </div>

                                            <p>{{ $reply->body }}</p>

                                            @auth
                                                @if (auth()->id() === $reply->user_id || auth()->user()->hasRole('admin', 'editor'))
                                                    <form method="POST"
                                                        action="{{ route('community.comments.destroy', $reply) }}"
                                                        onsubmit="return confirm('Supprimer cette réponse ?')">
                                                        @csrf
                                                        @method('DELETE')

                                                        <button type="submit" class="cm-comment-delete">
                                                            SUPPRIMER
                                                        </button>
                                                    </form>
                                                @endif
                                            @endauth
                                        </div>

                                    </div>
                                @endforeach

                                {{-- RÉPONDRE --}}
                                @auth
                                    @if ($post->allow_comments)
                                        <details class="cm-reply-toggle">
                                            <summary>
                                                <i class="bi bi-reply"></i>
                                                RÉPONDRE
                                            </summary>

                                            <form method="POST" action="{{ route('community.comments.store', $post) }}"
                                                class="cm-reply-form">
                                                @csrf

                                                <input type="hidden" name="parent_id" value="{{ $comment->id }}">

                                                <textarea name="body" rows="2" maxlength="2000" required placeholder="Écris ta réponse..."></textarea>

                                                <button type="submit">
                                                    ENVOYER LA RÉPONSE
                                                    <i class="bi bi-arrow-up-right"></i>
                                                </button>
                                            </form>
                                        </details>
                                    @endif
                                @endauth

                                {{-- SUPPRIMER COMMENTAIRE --}}
                                @auth
                                    @if (auth()->id() === $comment->user_id || auth()->user()->hasRole('admin', 'editor'))
                                        <form method="POST" action="{{ route('community.comments.destroy', $comment) }}"
                                            class="mt-2" onsubmit="return confirm('Supprimer ce commentaire ?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="cm-comment-delete">
                                                <i class="bi bi-trash3"></i>
                                                SUPPRIMER
                                            </button>
                                        </form>
                                    @endif
                                @endauth

                            </div>
                        </article>

                    @empty

                        <div class="cm-empty-comments">
                            <span class="cm-empty-symbol">?</span>
                            <h3>PERSONNE N'A ENCORE RÉPONDU.</h3>
                            <p>La conversation commence quelque part. Pourquoi pas ici ?</p>
                        </div>

                    @endforelse

                </div>

            </section>

            <a href="{{ route('communaute') }}" class="cm-bottom-back">
                <i class="bi bi-arrow-left"></i>
                RETOUR À LA COMMUNAUTÉ
            </a>

        </div>

    </main>

    <style>
        .cm-post-page {
            background: #e8e3d5;
            min-height: 100vh;
            padding: 55px 20px 90px;
            color: #171717;
        }

        .cm-post-container {
            max-width: 950px;
            margin: 0 auto;
        }

        .cm-back-link,
        .cm-bottom-back {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            color: #171717;
            font-size: 11px;
            font-weight: 900;
            letter-spacing: 1.5px;
            text-decoration: none;
            border-bottom: 2px solid #d92727;
            padding-bottom: 7px;
            transition: .2s ease;
        }

        .cm-back-link:hover,
        .cm-bottom-back:hover {
            color: #d92727;
            transform: translateX(-3px);
        }

        .cm-post-page-heading {
            margin: 48px 0 30px;
            border-left: 7px solid #d92727;
            padding-left: 22px;
        }

        .cm-kicker-dark {
            display: block;
            font-size: 10px;
            font-weight: 900;
            letter-spacing: 2px;
            color: #777268;
        }

        .cm-post-page-heading h1,
        .cm-discussion-heading h2 {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: clamp(42px, 7vw, 68px);
            font-weight: 900;
            line-height: .95;
            margin: 10px 0;
            text-transform: uppercase;
        }

        .cm-post-page-heading h1 span,
        .cm-discussion-heading h2 span {
            color: #d92727;
        }

        .cm-post-page-heading p {
            margin: 12px 0 0;
            color: #666157;
            font-size: 14px;
        }

        .cm-post-detail {
            display: flex;
            gap: 22px;
            padding: 32px;
            background: #f5f2e9;
            border: 1px solid #d1cbbb;
            border-top: 6px solid #171717;
            box-shadow: 7px 7px 0 rgba(23, 23, 23, .12);
        }

        .cm-post-detail-avatar,
        .cm-comment-avatar {
            width: 48px;
            height: 48px;
            min-width: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #d92727;
            color: #fff;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 20px;
            font-weight: 900;
            transform: rotate(-3deg);
        }

        .cm-post-detail-main {
            flex: 1;
            min-width: 0;
        }

        .cm-post-detail-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }

        .cm-post-detail-meta strong,
        .cm-comment-meta strong {
            display: block;
            font-size: 14px;
            font-weight: 900;
        }

        .cm-post-detail-meta>div>span,
        .cm-comment-meta span {
            display: block;
            color: #827d72;
            font-size: 11px;
            margin-top: 3px;
        }

        .cm-pinned-label {
            color: #d92727;
            font-size: 10px;
            font-weight: 900;
            letter-spacing: 1px;
        }

        .cm-post-detail-room {
            display: inline-block;
            margin-top: 22px;
            padding: 5px 10px;
            background: #e8e3d5;
            color: #d92727;
            font-size: 11px;
            font-weight: 900;
            text-transform: uppercase;
        }

        .cm-post-detail-title {
            margin: 18px 0;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: clamp(30px, 5vw, 43px);
            font-weight: 900;
            line-height: 1.05;
            text-transform: uppercase;
        }

        .cm-post-detail-body {
            font-size: 15px;
            line-height: 1.9;
            white-space: pre-line;
            overflow-wrap: anywhere;
        }

        .cm-post-detail-image {
            margin-top: 25px;
        }

        .cm-post-detail-image img {
            display: block;
            width: 100%;
            max-height: 600px;
            object-fit: cover;
            border: 1px solid #d1cbbb;
        }

        .cm-shared-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 15px;
            margin-top: 20px;
            border: 1px solid #d1cbbb;
            color: #171717;
            font-size: 11px;
            font-weight: 900;
            letter-spacing: 1px;
            text-decoration: none;
            overflow-wrap: anywhere;
        }

        .cm-shared-link:hover {
            background: #171717;
            color: #fff;
        }

        .cm-post-detail-footer {
            display: flex;
            flex-wrap: wrap;
            gap: 25px;
            margin-top: 28px;
            padding-top: 17px;
            border-top: 1px solid #d1cbbb;
            color: #777268;
            font-size: 11px;
            font-weight: 800;
        }

        .cm-post-detail-footer i {
            color: #d92727;
            margin-right: 5px;
        }

        .cm-reaction-area {
            margin-top: 22px;
        }

        .cm-reaction-label {
            display: block;
            margin-bottom: 10px;
            color: #777268;
            font-size: 10px;
            font-weight: 900;
            letter-spacing: 1px;
        }

        .cm-reaction-list {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .cm-reaction-button {
            min-width: 43px;
            height: 39px;
            border: 1px solid #c8c1b3;
            background: transparent;
            font-size: 19px;
            transition: .2s ease;
        }

        .cm-reaction-button:hover {
            transform: translateY(-3px) rotate(-4deg);
            border-color: #d92727;
        }

        .cm-reaction-button.is-active {
            background: #d92727;
            border-color: #d92727;
            box-shadow: 3px 3px 0 #171717;
        }

        .cm-post-owner-actions {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 25px;
            padding-top: 15px;
            border-top: 1px dashed #c8c1b3;
        }

        .cm-post-owner-actions>span {
            color: #777268;
            font-size: 9px;
            font-weight: 900;
            letter-spacing: 1px;
        }

        .cm-post-owner-actions button,
        .cm-comment-delete {
            border: 0;
            background: none;
            color: #b52222;
            font-size: 10px;
            font-weight: 900;
            letter-spacing: .5px;
        }

        .cm-discussion-section {
            margin-top: 65px;
        }

        .cm-discussion-heading {
            display: flex;
            align-items: end;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 25px;
            padding-bottom: 18px;
            border-bottom: 3px solid #171717;
        }

        .cm-discussion-heading h2 {
            font-size: clamp(35px, 5vw, 48px);
            margin-bottom: 0;
        }

        .cm-comment-count {
            padding: 7px 10px;
            background: #171717;
            color: #fff;
            font-size: 10px;
            font-weight: 900;
            letter-spacing: 1px;
        }

        .cm-comment-form,
        .cm-login-notice {
            padding: 25px;
            margin-bottom: 30px;
            background: #f5f2e9;
            border: 1px solid #d1cbbb;
            border-left: 5px solid #d92727;
        }

        .cm-comment-form label {
            display: block;
            margin-bottom: 12px;
            font-size: 11px;
            font-weight: 900;
            letter-spacing: 1px;
        }

        .cm-comment-form textarea,
        .cm-reply-form textarea {
            width: 100%;
            padding: 13px;
            background: #fffdf8;
            border: 1px solid #c8c1b3;
            border-radius: 0;
            color: #171717;
            font-size: 14px;
            resize: vertical;
        }

        .cm-comment-form textarea:focus,
        .cm-reply-form textarea:focus {
            outline: none;
            border-color: #d92727;
            box-shadow: 0 0 0 2px rgba(217, 39, 39, .12);
        }

        .cm-comment-submit,
        .cm-reply-form button {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            margin-top: 15px;
            padding: 13px 17px;
            border: 0;
            background: #d92727;
            color: #fff;
            font-size: 10px;
            font-weight: 900;
            letter-spacing: 1px;
            text-decoration: none;
            transition: .2s ease;
        }

        .cm-comment-submit:hover,
        .cm-reply-form button:hover {
            background: #171717;
            color: #fff;
            transform: translateY(-2px);
        }

        .cm-form-error {
            margin-top: 8px;
            color: #b52222;
            font-size: 12px;
        }

        .cm-comments-list {
            display: grid;
            gap: 15px;
        }

        .cm-comment {
            display: flex;
            align-items: flex-start;
            gap: 17px;
            padding: 23px;
            background: #f5f2e9;
            border: 1px solid #d1cbbb;
        }

        .cm-comment-avatar {
            width: 40px;
            height: 40px;
            min-width: 40px;
            background: #171717;
            font-size: 16px;
        }

        .cm-comment-main {
            flex: 1;
            min-width: 0;
        }

        .cm-comment-meta {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 12px;
        }

        .cm-comment-body {
            margin-top: 13px;
            font-size: 14px;
            line-height: 1.8;
            white-space: pre-line;
            overflow-wrap: anywhere;
        }

        .cm-reply-toggle {
            margin-top: 15px;
        }

        .cm-reply-toggle summary {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            cursor: pointer;
            color: #d92727;
            font-size: 10px;
            font-weight: 900;
            letter-spacing: 1px;
            list-style: none;
        }

        .cm-reply-toggle summary::-webkit-details-marker {
            display: none;
        }

        .cm-reply-form {
            margin-top: 13px;
            padding: 15px;
            background: #e8e3d5;
        }

        .cm-reply-form button {
            margin-top: 10px;
        }

        .cm-comment-reply {
            display: flex;
            gap: 12px;
            margin-top: 20px;
            padding: 15px;
            background: #e8e3d5;
            border-left: 3px solid #d92727;
        }

        .cm-comment-avatar-reply {
            width: 32px;
            height: 32px;
            min-width: 32px;
            font-size: 13px;
            background: #777268;
        }

        .cm-comment-reply-content {
            flex: 1;
            min-width: 0;
        }

        .cm-comment-reply-content p {
            margin: 10px 0 0;
            font-size: 13px;
            line-height: 1.7;
            white-space: pre-line;
            overflow-wrap: anywhere;
        }

        .cm-comment-delete {
            padding: 0;
            margin-top: 10px;
            cursor: pointer;
        }

        .cm-empty-comments {
            padding: 45px 20px;
            background: #f5f2e9;
            border: 1px dashed #bdb6a7;
            text-align: center;
        }

        .cm-empty-symbol {
            display: block;
            color: #d92727;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 60px;
            font-weight: 900;
        }

        .cm-empty-comments h3 {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 25px;
            font-weight: 900;
        }

        .cm-empty-comments p {
            margin: 8px 0 0;
            color: #777268;
            font-size: 13px;
        }

        .cm-login-notice {
            font-size: 13px;
        }

        .cm-login-notice a:not(.cm-comment-submit) {
            color: #d92727;
            font-weight: 900;
        }

        .cm-bottom-back {
            margin-top: 45px;
        }

        @media (max-width: 600px) {
            .cm-post-page {
                padding: 35px 12px 60px;
            }

            .cm-post-detail {
                gap: 13px;
                padding: 20px 15px;
            }

            .cm-post-detail-avatar {
                width: 37px;
                height: 37px;
                min-width: 37px;
                font-size: 15px;
            }

            .cm-comment {
                gap: 12px;
                padding: 17px 12px;
            }

            .cm-comment-avatar {
                width: 32px;
                height: 32px;
                min-width: 32px;
                font-size: 13px;
            }

            .cm-comment-form {
                padding: 17px;
            }

            .cm-discussion-heading {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>

</x-app-layout>
