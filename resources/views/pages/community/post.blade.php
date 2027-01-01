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

    @php
        $reactionTypes = [
            'like' => ['emoji' => '👍', 'label' => 'J’aime'],
            'love' => ['emoji' => '❤️', 'label' => 'J’adore'],
            'fire' => ['emoji' => '🔥', 'label' => 'Ça brûle'],
            'idea' => ['emoji' => '💡', 'label' => 'Bonne idée'],
        ];

        $isOwner = auth()->check() && auth()->id() === $post->user_id;
        $isModerator = auth()->check() && auth()->user()->hasRole('admin', 'editor');
        $canManage = $isOwner || $isModerator;

        $totalReactions = $reactionCounts->sum();
        $totalComments = $post->published_comments_count ?? 0;
    @endphp

    <main class="cm-post-page">

        <div class="cm-post-container">

            <a href="{{ route('communaute') }}" class="cm-back-link">
                <i class="bi bi-arrow-left"></i>
                RETOUR AU QUARTIER
            </a>

            {{-- EN-TÊTE --}}
            <header class="cm-post-page-heading">
                <div class="cm-heading-topline">
                    <span class="cm-kicker-dark">INDOCILE / ESPACE COMMUNAUTAIRE</span>
                    <span class="cm-edition-number">DISCUSSION Nº {{ str_pad($post->id, 4, '0', STR_PAD_LEFT) }}</span>
                </div>

                <h1>LA CONVERSATION<span>.</span></h1>

                <p>
                    Des idées, des désaccords, des découvertes.
                    Ici, les voix indépendantes se rencontrent.
                </p>
            </header>

            {{-- PUBLICATION --}}
            <article class="cm-post-detail">

                <div class="cm-post-accent"></div>

                <div class="cm-post-detail-content">

                    <div class="cm-post-detail-meta">

                        <div class="cm-author">
                            <div class="cm-post-detail-avatar">
                                {{ mb_strtoupper(mb_substr($post->user?->name ?? 'I', 0, 2)) }}
                            </div>

                            <div>
                                <strong>{{ $post->user?->name ?? 'Membre indocile' }}</strong>
                                <span>
                                    Publié {{ $post->created_at->diffForHumans() }}
                                </span>
                            </div>
                        </div>

                        <div class="cm-post-badges">
                            @if ($post->is_pinned)
                                <span class="cm-pinned-label">
                                    <i class="bi bi-pin-angle-fill"></i>
                                    ÉPINGLÉE
                                </span>
                            @endif

                            @if ($post->room)
                                <span class="cm-room-label">
                                    <i class="bi bi-hash"></i>
                                    {{ $post->room->name }}
                                </span>
                            @endif
                        </div>

                    </div>

                    <div class="cm-post-editorial">
                        <span class="cm-post-eyebrow">UNE PUBLICATION DU QUARTIER</span>

                        <h2 class="cm-post-detail-title">
                            {{ $post->title ?: 'Discussion sans titre' }}
                        </h2>

                        <div class="cm-post-detail-body">{{ $post->body }}</div>
                    </div>

                    @if ($post->image_path)
                        <figure class="cm-post-detail-image">
                            <img src="{{ asset('storage/' . $post->image_path) }}"
                                alt="Image partagée par {{ $post->user?->name ?? 'un membre' }}" loading="lazy">
                            <figcaption>
                                <i class="bi bi-camera"></i>
                                IMAGE PARTAGÉE DANS LA COMMUNAUTÉ
                            </figcaption>
                        </figure>
                    @endif

                    @if ($post->link_url)
                        <a href="{{ $post->link_url }}" target="_blank" rel="noopener noreferrer"
                            class="cm-shared-link">
                            <span class="cm-link-icon">
                                <i class="bi bi-link-45deg"></i>
                            </span>

                            <span>
                                <small>RESSOURCE PARTAGÉE</small>
                                <strong>OUVRIR LE LIEN EXTERNE</strong>
                            </span>

                            <i class="bi bi-arrow-up-right cm-link-arrow"></i>
                        </a>
                    @endif

                    {{-- STATISTIQUES --}}
                    <div class="cm-post-statistics">
                        <div>
                            <strong>{{ $totalComments }}</strong>
                            <span>COMMENTAIRES</span>
                        </div>

                        <div>
                            <strong>{{ $totalReactions }}</strong>
                            <span>RÉACTIONS</span>
                        </div>

                        <div>
                            <strong>{{ $post->created_at->format('d.m.Y') }}</strong>
                            <span>DATE DE PUBLICATION</span>
                        </div>
                    </div>

                    {{-- RÉACTIONS --}}
                    <div class="cm-reaction-area">

                        <div class="cm-reaction-heading">
                            <span>FAIS ENTENDRE TA RÉACTION</span>
                            <small>Chaque voix compte.</small>
                        </div>

                        <div class="cm-reaction-list">

                            @foreach ($reactionTypes as $type => $reaction)
                                @php
                                    $count = (int) $reactionCounts->get($type, 0);
                                    $isActive = $userReaction?->type === $type;
                                @endphp

                                @auth
                                    <form method="POST" action="{{ route('community.reactions.toggle', $post) }}">
                                        @csrf

                                        <input type="hidden" name="type" value="{{ $type }}">

                                        <button type="submit"
                                            class="cm-reaction-button {{ $isActive ? 'is-active' : '' }}"
                                            aria-label="{{ $reaction['label'] }}"
                                            aria-pressed="{{ $isActive ? 'true' : 'false' }}"
                                            title="{{ $reaction['label'] }}">
                                            <span class="cm-reaction-emoji">{{ $reaction['emoji'] }}</span>
                                            <span class="cm-reaction-count">{{ $count }}</span>
                                        </button>
                                    </form>
                                @else
                                    <a href="{{ route('login') }}" class="cm-reaction-button"
                                        title="Connecte-toi pour réagir">
                                        <span class="cm-reaction-emoji">{{ $reaction['emoji'] }}</span>
                                        <span class="cm-reaction-count">{{ $count }}</span>
                                    </a>
                                @endauth
                            @endforeach

                        </div>
                    </div>

                    {{-- ACTIONS DE GESTION --}}
                    @if ($canManage)
                        <div class="cm-post-owner-actions">
                            <div>
                                <span class="cm-owner-kicker">ESPACE DE GESTION</span>
                                <strong>Cette publication est sous ta responsabilité.</strong>
                            </div>

                            <form method="POST" action="{{ route('community.posts.destroy', $post) }}"
                                onsubmit="return confirm('Supprimer définitivement cette publication ?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit">
                                    <i class="bi bi-trash3"></i>
                                    SUPPRIMER
                                </button>
                            </form>
                        </div>
                    @endif

                </div>
            </article>

            {{-- CONVERSATION --}}
            <section class="cm-discussion-section" id="discussion">

                <div class="cm-discussion-heading">
                    <div>
                        <span class="cm-kicker-dark">LE QUARTIER PREND LA PAROLE</span>
                        <h2>LES RÉPONSES<span>.</span></h2>
                        <p>Une conversation ouverte. Des idées qui circulent.</p>
                    </div>

                    <div class="cm-discussion-total">
                        <strong>{{ $totalComments }}</strong>
                        <span>COMMENTAIRE(S)</span>
                    </div>
                </div>

                {{-- FORMULAIRE COMMENTAIRE --}}
                @auth

                    @if ($post->allow_comments)
                        <form method="POST" action="{{ route('community.comments.store', $post) }}"
                            class="cm-comment-form">
                            @csrf

                            <div class="cm-form-header">
                                <div class="cm-form-avatar">
                                    {{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 2)) }}
                                </div>

                                <div>
                                    <strong>À TON TOUR DE PARLER.</strong>
                                    <span>Ton commentaire enrichit la conversation.</span>
                                </div>
                            </div>

                            <label for="comment-body">TON COMMENTAIRE</label>

                            <textarea id="comment-body" name="body" rows="4" maxlength="2000" required
                                placeholder="Écris quelque chose. On t'écoute...">{{ old('body') }}</textarea>

                            @error('body')
                                <p class="cm-form-error">{{ $message }}</p>
                            @enderror

                            <div class="cm-form-footer">
                                <span>MAXIMUM 2 000 CARACTÈRES</span>

                                <button type="submit" class="cm-comment-submit">
                                    PUBLIER MON COMMENTAIRE
                                    <i class="bi bi-arrow-up-right"></i>
                                </button>
                            </div>

                        </form>
                    @else
                        <div class="cm-comments-closed">
                            <i class="bi bi-lock"></i>
                            <div>
                                <strong>DISCUSSION FERMÉE</strong>
                                <span>Les commentaires ne sont plus autorisés sur cette publication.</span>
                            </div>
                        </div>
                    @endif
                @else
                    <div class="cm-login-notice">
                        <div>
                            <span class="cm-kicker-dark">TU AS QUELQUE CHOSE À DIRE ?</span>
                            <strong>La conversation a besoin de toi.</strong>
                            <p>Connecte-toi pour commenter et participer au quartier.</p>
                        </div>

                        <a href="{{ route('login') }}" class="cm-comment-submit">
                            SE CONNECTER
                            <i class="bi bi-arrow-up-right"></i>
                        </a>
                    </div>

                @endauth

                {{-- COMMENTAIRES --}}
                <div class="cm-comments-list">

                    @forelse ($post->comments as $comment)

                        <article class="cm-comment" id="comment-{{ $comment->id }}">

                            <div class="cm-comment-avatar">
                                {{ mb_strtoupper(mb_substr($comment->user?->name ?? 'I', 0, 2)) }}
                            </div>

                            <div class="cm-comment-main">

                                <div class="cm-comment-meta">
                                    <div>
                                        <strong>{{ $comment->user?->name ?? 'Membre indocile' }}</strong>
                                        <span>{{ $comment->created_at->diffForHumans() }}</span>
                                    </div>

                                    @if ($comment->replies->count())
                                        <span class="cm-reply-counter">
                                            {{ $comment->replies->count() }}
                                            {{ $comment->replies->count() > 1 ? 'RÉPONSES' : 'RÉPONSE' }}
                                        </span>
                                    @endif
                                </div>

                                <div class="cm-comment-body">{{ $comment->body }}</div>

                                {{-- RÉPONSES --}}
                                @if ($comment->replies->count())
                                    <div class="cm-replies-list">

                                        @foreach ($comment->replies as $reply)
                                            <div class="cm-comment-reply" id="comment-{{ $reply->id }}">

                                                <div class="cm-comment-avatar cm-comment-avatar-reply">
                                                    {{ mb_strtoupper(mb_substr($reply->user?->name ?? 'I', 0, 2)) }}
                                                </div>

                                                <div class="cm-comment-reply-content">

                                                    <div class="cm-comment-meta">
                                                        <div>
                                                            <strong>{{ $reply->user?->name ?? 'Membre indocile' }}</strong>
                                                            <span>{{ $reply->created_at->diffForHumans() }}</span>
                                                        </div>
                                                    </div>

                                                    <p>{{ $reply->body }}</p>

                                                    @auth
                                                        @if (auth()->id() === $reply->user_id || $isModerator)
                                                            <form method="POST"
                                                                action="{{ route('community.comments.destroy', $reply) }}"
                                                                onsubmit="return confirm('Supprimer cette réponse ?')">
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
                                            </div>
                                        @endforeach

                                    </div>
                                @endif

                                {{-- RÉPONDRE --}}
                                @auth
                                    @if ($post->allow_comments)
                                        <details class="cm-reply-toggle">
                                            <summary>
                                                <i class="bi bi-reply"></i>
                                                RÉPONDRE À CE COMMENTAIRE
                                            </summary>

                                            <form method="POST" action="{{ route('community.comments.store', $post) }}"
                                                class="cm-reply-form">
                                                @csrf

                                                <input type="hidden" name="parent_id" value="{{ $comment->id }}">

                                                <textarea name="body" rows="2" maxlength="2000" required placeholder="Écris ta réponse..."></textarea>

                                                <button type="submit">
                                                    ENVOYER MA RÉPONSE
                                                    <i class="bi bi-arrow-up-right"></i>
                                                </button>
                                            </form>
                                        </details>
                                    @endif
                                @endauth

                                {{-- SUPPRIMER COMMENTAIRE --}}
                                @auth
                                    @if (auth()->id() === $comment->user_id || $isModerator)
                                        <form method="POST" action="{{ route('community.comments.destroy', $comment) }}"
                                            class="cm-delete-comment-form"
                                            onsubmit="return confirm('Supprimer ce commentaire ?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="cm-comment-delete">
                                                <i class="bi bi-trash3"></i>
                                                SUPPRIMER CE COMMENTAIRE
                                            </button>
                                        </form>
                                    @endif
                                @endauth

                            </div>
                        </article>

                    @empty

                        <div class="cm-empty-comments">
                            <span class="cm-empty-symbol">?</span>
                            <span class="cm-kicker-dark">LE PREMIER MOT RESTE À ÉCRIRE</span>
                            <h3 class="text-primary">PERSONNE N'A ENCORE RÉPONDU.</h3>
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
            --cm-red: #d92727;
            --cm-black: #171717;
            --cm-paper: #f5f2e9;
            --cm-background: #e8e3d5;
            --cm-border: #d1cbbb;
            background: var(--cm-background);
            min-height: 100vh;
            padding: 55px 20px 90px;
            color: var(--cm-black);
        }

        .cm-post-container {
            max-width: 1000px;
            margin: 0 auto;
        }

        .cm-back-link,
        .cm-bottom-back {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-size: 11px;
            font-weight: 900;
            letter-spacing: 1.5px;
            text-decoration: none;
            border-bottom: 2px solid var(--cm-red);
            padding-bottom: 7px;
            transition: .2s ease;
        }

        .cm-back-link:hover,
        .cm-bottom-back:hover {
            color: var(--cm-red);
            transform: translateX(-3px);
        }

        .cm-post-page-heading {
            margin: 48px 0 32px;
            border-left: 7px solid var(--cm-red);
            padding-left: 22px;
        }

        .cm-heading-topline {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }

        .cm-kicker-dark {
            display: block;
            font-size: 10px;
            font-weight: 900;
            letter-spacing: 2px;
            color: #777268;
        }

        .cm-edition-number {
            color: #8d877b;
            font-size: 9px;
            font-weight: 900;
            letter-spacing: 1px;
        }

        .cm-post-page-heading h1,
        .cm-discussion-heading h2 {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: clamp(45px, 8vw, 76px);
            font-weight: 900;
            line-height: .92;
            margin: 12px 0;
            text-transform: uppercase;
            letter-spacing: -1px;
        }

        .cm-post-page-heading h1 span,
        .cm-discussion-heading h2 span {
            color: var(--cm-red);
        }

        .cm-post-page-heading p {
            margin: 12px 0 0;
            color: #666157;
            font-size: 14px;
            line-height: 1.7;
        }

        /* PUBLICATION */

        .cm-post-detail {
            position: relative;
            display: flex;
            background: var(--cm-paper);
            border: 1px solid var(--cm-border);
            box-shadow: 8px 8px 0 rgba(23, 23, 23, .12);
            overflow: hidden;
        }

        .cm-post-accent {
            width: 7px;
            flex: 0 0 7px;
            background: var(--cm-black);
        }

        .cm-post-detail-content {
            flex: 1;
            min-width: 0;
            padding: 32px;
        }

        .cm-post-detail-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 18px;
            padding-bottom: 24px;
            border-bottom: 1px solid var(--cm-border);
        }

        .cm-author {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .cm-post-detail-avatar,
        .cm-comment-avatar,
        .cm-form-avatar {
            width: 46px;
            height: 46px;
            min-width: 46px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--cm-red);
            color: #fff;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 19px;
            font-weight: 900;
            transform: rotate(-3deg);
        }

        .cm-author strong,
        .cm-comment-meta strong {
            display: block;
            font-size: 14px;
            font-weight: 900;
        }

        .cm-author span,
        .cm-comment-meta span {
            display: block;
            color: #827d72;
            font-size: 11px;
            margin-top: 4px;
        }

        .cm-post-badges {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
        }

        .cm-pinned-label,
        .cm-room-label {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 10px;
            font-size: 9px;
            font-weight: 900;
            letter-spacing: .8px;
        }

        .cm-pinned-label {
            background: var(--cm-red);
            color: #fff;
        }

        .cm-room-label {
            background: #e8e3d5;
            color: var(--cm-black);
            text-transform: uppercase;
        }

        .cm-post-editorial {
            padding: 35px 0 10px;
        }

        .cm-post-eyebrow {
            color: var(--cm-red);
            font-size: 9px;
            font-weight: 900;
            letter-spacing: 1.8px;
        }

        .cm-post-detail-title {
            max-width: 850px;
            margin: 13px 0 20px;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: clamp(34px, 5vw, 54px);
            font-weight: 900;
            line-height: .98;
            text-transform: uppercase;
            overflow-wrap: anywhere;
        }

        .cm-post-detail-body {
            max-width: 820px;
            font-size: 15px;
            line-height: 1.95;
            white-space: pre-line;
            overflow-wrap: anywhere;
        }

        .cm-post-detail-image {
            margin: 25px 0 0;
        }

        .cm-post-detail-image img {
            display: block;
            width: 100%;
            max-height: 620px;
            object-fit: contain;
            background: #ded8ca;
            border: 1px solid var(--cm-border);
        }

        .cm-post-detail-image figcaption {
            display: flex;
            align-items: center;
            gap: 7px;
            padding-top: 9px;
            color: #888174;
            font-size: 9px;
            font-weight: 900;
            letter-spacing: 1px;
        }

        .cm-shared-link {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 15px;
            margin-top: 22px;
            border: 1px solid var(--cm-border);
            color: var(--cm-black);
            text-decoration: none;
            transition: .2s ease;
            overflow-wrap: anywhere;
        }

        .cm-shared-link:hover {
            background: var(--cm-black);
            color: #fff;
        }

        .cm-link-icon {
            width: 42px;
            height: 42px;
            display: grid;
            place-items: center;
            background: var(--cm-red);
            color: white;
            font-size: 22px;
        }

        .cm-shared-link small,
        .cm-shared-link strong {
            display: block;
        }

        .cm-shared-link small {
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 1px;
            opacity: .65;
        }

        .cm-shared-link strong {
            margin-top: 4px;
            font-size: 11px;
            letter-spacing: .7px;
        }

        .cm-link-arrow {
            margin-left: auto;
            font-size: 20px;
        }

        /* STATISTIQUES */

        .cm-post-statistics {
            display: flex;
            flex-wrap: wrap;
            gap: 0;
            margin-top: 30px;
            padding: 20px 0;
            border-top: 1px solid var(--cm-border);
            border-bottom: 1px solid var(--cm-border);
        }

        .cm-post-statistics>div {
            flex: 1;
            min-width: 120px;
            padding: 0 20px;
            border-right: 1px solid var(--cm-border);
        }

        .cm-post-statistics>div:first-child {
            padding-left: 0;
        }

        .cm-post-statistics>div:last-child {
            border-right: 0;
        }

        .cm-post-statistics strong,
        .cm-post-statistics span {
            display: block;
        }

        .cm-post-statistics strong {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 28px;
            font-weight: 900;
        }

        .cm-post-statistics span {
            margin-top: 3px;
            color: #888174;
            font-size: 9px;
            font-weight: 900;
            letter-spacing: 1px;
        }

        /* RÉACTIONS */

        .cm-reaction-area {
            padding-top: 24px;
        }

        .cm-reaction-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 13px;
        }

        .cm-reaction-heading>span {
            font-size: 10px;
            font-weight: 900;
            letter-spacing: 1.2px;
        }

        .cm-reaction-heading small {
            color: #888174;
            font-size: 11px;
        }

        .cm-reaction-list {
            display: flex;
            flex-wrap: wrap;
            gap: 9px;
        }

        .cm-reaction-list form {
            margin: 0;
        }

        .cm-reaction-button {
            min-height: 43px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 7px 13px;
            border: 1px solid #c8c1b3;
            background: transparent;
            color: var(--cm-black);
            text-decoration: none;
            font-size: 16px;
            transition: .2s ease;
            cursor: pointer;
        }

        .cm-reaction-button:hover {
            transform: translateY(-3px);
            border-color: var(--cm-red);
        }

        .cm-reaction-button.is-active {
            background: var(--cm-red);
            color: #fff;
            border-color: var(--cm-red);
            box-shadow: 3px 3px 0 var(--cm-black);
        }

        .cm-reaction-count {
            font-size: 11px;
            font-weight: 900;
        }

        /* GESTION */

        .cm-post-owner-actions {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
            margin-top: 30px;
            padding-top: 18px;
            border-top: 1px dashed #c8c1b3;
        }

        .cm-owner-kicker {
            display: block;
            margin-bottom: 4px;
            color: #888174;
            font-size: 9px;
            font-weight: 900;
            letter-spacing: 1px;
        }

        .cm-post-owner-actions strong {
            font-size: 11px;
        }

        .cm-post-owner-actions button,
        .cm-comment-delete {
            border: 0;
            background: none;
            color: #b52222;
            font-size: 10px;
            font-weight: 900;
            letter-spacing: .5px;
            cursor: pointer;
        }

        /* CONVERSATION */

        .cm-discussion-section {
            margin-top: 75px;
        }

        .cm-discussion-heading {
            display: flex;
            align-items: end;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 27px;
            padding-bottom: 18px;
            border-bottom: 3px solid var(--cm-black);
        }

        .cm-discussion-heading h2 {
            font-size: clamp(38px, 5vw, 53px);
            margin: 8px 0;
        }

        .cm-discussion-heading p {
            margin: 0;
            color: #777268;
            font-size: 12px;
        }

        .cm-discussion-total {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-width: 95px;
            padding: 10px 15px;
            background: var(--cm-black);
            color: #fff;
        }

        .cm-discussion-total strong {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 30px;
            line-height: 1;
        }

        .cm-discussion-total span {
            margin-top: 5px;
            font-size: 8px;
            font-weight: 900;
            letter-spacing: 1px;
        }

        /* FORMULAIRE */

        .cm-comment-form,
        .cm-login-notice,
        .cm-comments-closed {
            padding: 25px;
            margin-bottom: 30px;
            background: var(--cm-paper);
            border: 1px solid var(--cm-border);
            border-left: 5px solid var(--cm-red);
        }

        .cm-form-header {
            display: flex;
            align-items: center;
            gap: 13px;
            margin-bottom: 23px;
        }

        .cm-form-avatar {
            width: 38px;
            height: 38px;
            min-width: 38px;
            font-size: 15px;
        }

        .cm-form-header strong,
        .cm-form-header span {
            display: block;
        }

        .cm-form-header strong {
            font-size: 12px;
            font-weight: 900;
        }

        .cm-form-header span {
            margin-top: 4px;
            color: #888174;
            font-size: 11px;
        }

        .cm-comment-form label {
            display: block;
            margin-bottom: 10px;
            font-size: 10px;
            font-weight: 900;
            letter-spacing: 1px;
            color: #888174;
        }

        .cm-comment-form textarea,
        .cm-reply-form textarea {
            width: 100%;
            padding: 14px;
            background: #fffdf8;
            border: 1px solid #c8c1b3;
            border-radius: 0;
            color: var(--cm-black);
            font-size: 14px;
            line-height: 1.7;
            resize: vertical;
        }

        .cm-comment-form textarea:focus,
        .cm-reply-form textarea:focus {
            outline: none;
            border-color: var(--cm-red);
            box-shadow: 0 0 0 3px rgba(217, 39, 39, .10);
        }

        .cm-form-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 12px;
        }

        .cm-form-footer>span {
            color: #999184;
            font-size: 9px;
            font-weight: 800;
            letter-spacing: .7px;
        }

        .cm-comment-submit,
        .cm-reply-form button {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            padding: 13px 17px;
            border: 0;
            background: var(--cm-red);
            color: #fff;
            font-size: 10px;
            font-weight: 900;
            letter-spacing: 1px;
            text-decoration: none;
            transition: .2s ease;
            cursor: pointer;
        }

        .cm-comment-submit:hover,
        .cm-reply-form button:hover {
            background: var(--cm-black);
            color: #fff;
            transform: translateY(-2px);
        }

        .cm-form-error {
            margin-top: 8px;
            color: #b52222;
            font-size: 12px;
        }

        .cm-login-notice {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 20px;
        }

        .cm-login-notice strong {
            display: block;
            margin-top: 7px;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 24px;
            font-weight: 900;
        }

        .cm-login-notice p {
            margin: 5px 0 0;
            color: #777268;
            font-size: 12px;
        }

        .cm-comments-closed {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .cm-comments-closed>i {
            color: var(--cm-red);
            font-size: 25px;
        }

        .cm-comments-closed strong,
        .cm-comments-closed span {
            display: block;
        }

        .cm-comments-closed strong {
            font-size: 11px;
            font-weight: 900;
        }

        .cm-comments-closed span {
            margin-top: 4px;
            color: #777268;
            font-size: 12px;
        }

        /* LISTE DES COMMENTAIRES */

        .cm-comments-list {
            display: grid;
            gap: 15px;
        }

        .cm-comment {
            display: flex;
            align-items: flex-start;
            gap: 17px;
            padding: 23px;
            background: var(--cm-paper);
            border: 1px solid var(--cm-border);
        }

        .cm-comment-avatar {
            width: 40px;
            height: 40px;
            min-width: 40px;
            background: var(--cm-black);
            font-size: 15px;
        }

        .cm-comment-main {
            flex: 1;
            min-width: 0;
        }

        .cm-comment-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }

        .cm-comment-body {
            margin-top: 13px;
            font-size: 14px;
            line-height: 1.8;
            white-space: pre-line;
            overflow-wrap: anywhere;
        }

        .cm-reply-counter {
            padding: 5px 8px;
            background: #e8e3d5;
            color: #777268;
            font-size: 8px;
            font-weight: 900;
            letter-spacing: .7px;
        }

        /* RÉPONSES */

        .cm-replies-list {
            display: grid;
            gap: 12px;
            margin-top: 20px;
            margin-left: 10px;
            padding-left: 17px;
            border-left: 2px solid var(--cm-red);
        }

        .cm-comment-reply {
            display: flex;
            gap: 12px;
            padding: 15px;
            background: #e8e3d5;
        }

        .cm-comment-avatar-reply {
            width: 32px;
            height: 32px;
            min-width: 32px;
            font-size: 12px;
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

        /* RÉPONDRE */

        .cm-reply-toggle {
            margin-top: 17px;
        }

        .cm-reply-toggle summary {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            cursor: pointer;
            color: var(--cm-red);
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

        .cm-delete-comment-form {
            margin-top: 12px;
        }

        .cm-comment-delete {
            padding: 0;
            margin-top: 8px;
        }

        /* ÉTAT VIDE */

        .cm-empty-comments {
            padding: 55px 20px;
            background: var(--cm-paper);
            border: 1px dashed #bdb6a7;
            text-align: center;
        }

        .cm-empty-symbol {
            display: block;
            color: var(--cm-red);
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 65px;
            font-weight: 900;
            line-height: 1;
        }

        .cm-empty-comments .cm-kicker-dark {
            margin-top: 12px;
        }

        .cm-empty-comments h3 {
            margin: 10px 0;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 27px;
            font-weight: 900;
        }

        .cm-empty-comments p {
            margin: 8px 0 0;
            color: #777268;
            font-size: 13px;
        }

        .cm-bottom-back {
            margin-top: 45px;
        }

        /* RESPONSIVE */

        @media (max-width: 650px) {
            .cm-post-page {
                padding: 35px 12px 60px;
            }

            .cm-post-page-heading {
                margin: 35px 0 25px;
                padding-left: 15px;
            }

            .cm-post-detail-content {
                padding: 20px 15px;
            }

            .cm-post-detail-meta {
                align-items: flex-start;
                flex-direction: column;
            }

            .cm-post-detail-avatar {
                width: 38px;
                height: 38px;
                min-width: 38px;
                font-size: 15px;
            }

            .cm-post-statistics>div {
                min-width: 33.33%;
                padding: 0 10px;
            }

            .cm-post-statistics strong {
                font-size: 23px;
            }

            .cm-post-statistics span {
                font-size: 8px;
            }

            .cm-discussion-section {
                margin-top: 55px;
            }

            .cm-discussion-heading {
                align-items: flex-start;
            }

            .cm-discussion-total {
                min-width: 75px;
            }

            .cm-comment {
                gap: 12px;
                padding: 17px 12px;
            }

            .cm-comment-avatar {
                width: 32px;
                height: 32px;
                min-width: 32px;
                font-size: 12px;
            }

            .cm-comment-form,
            .cm-login-notice {
                padding: 17px;
            }

            .cm-form-footer {
                align-items: flex-start;
                flex-direction: column;
            }

            .cm-replies-list {
                margin-left: 0;
                padding-left: 10px;
            }

            .cm-comment-reply {
                gap: 9px;
                padding: 12px 9px;
            }

            .cm-login-notice {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>

</x-app-layout>
