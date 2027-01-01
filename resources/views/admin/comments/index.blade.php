<x-app-layout>

    <x-slot name="header">
        <div class="container-fluid">
            <div class="ind-admin-page-heading">
                <div>
                    <div class="ind-admin-eyebrow">
                        INDOCILE / QUARTIER GÉNÉRAL
                    </div>

                    <h1>Modération des commentaires</h1>

                    <p>
                        Gérer les échanges, les réponses et les interventions de la communauté.
                    </p>
                </div>

                <a href="{{ route('admin.community.index') }}" class="btn ind-admin-back-btn">
                    <i class="bi bi-arrow-left me-2"></i>
                    Publications
                </a>
            </div>
        </div>
    </x-slot>

    <div class="container-fluid ind-comments-admin">

        {{-- NOTIFICATIONS --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="bi bi-check-circle me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="bi bi-exclamation-triangle me-2"></i>
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- STATISTIQUES --}}
        <div class="ind-comment-stats">

            <div class="ind-comment-stat">
                <span class="ind-comment-stat-icon">
                    <i class="bi bi-chat-left-text"></i>
                </span>
                <div>
                    <span class="ind-comment-stat-label">Commentaires</span>
                    <strong>{{ number_format($statistics['total'], 0, ',', ' ') }}</strong>
                </div>
            </div>

            <div class="ind-comment-stat">
                <span class="ind-comment-stat-icon is-published">
                    <i class="bi bi-check-circle"></i>
                </span>
                <div>
                    <span class="ind-comment-stat-label">Publiés</span>
                    <strong>{{ number_format($statistics['published'], 0, ',', ' ') }}</strong>
                </div>
            </div>

            <div class="ind-comment-stat">
                <span class="ind-comment-stat-icon is-hidden">
                    <i class="bi bi-eye-slash"></i>
                </span>
                <div>
                    <span class="ind-comment-stat-label">Masqués</span>
                    <strong>{{ number_format($statistics['hidden'], 0, ',', ' ') }}</strong>
                </div>
            </div>

            <div class="ind-comment-stat">
                <span class="ind-comment-stat-icon is-pending">
                    <i class="bi bi-hourglass-split"></i>
                </span>
                <div>
                    <span class="ind-comment-stat-label">En attente</span>
                    <strong>{{ number_format($statistics['pending'], 0, ',', ' ') }}</strong>
                </div>
            </div>

            <div class="ind-comment-stat">
                <span class="ind-comment-stat-icon is-reported">
                    <i class="bi bi-flag"></i>
                </span>
                <div>
                    <span class="ind-comment-stat-label">Signalés</span>
                    <strong>{{ number_format($statistics['reported'], 0, ',', ' ') }}</strong>
                </div>
            </div>

            <div class="ind-comment-stat">
                <span class="ind-comment-stat-icon is-deleted">
                    <i class="bi bi-trash"></i>
                </span>
                <div>
                    <span class="ind-comment-stat-label">Supprimés</span>
                    <strong>{{ number_format($statistics['deleted'], 0, ',', ' ') }}</strong>
                </div>
            </div>

        </div>

        {{-- FILTRES --}}
        <section class="ind-comment-toolbar">

            <div class="ind-comment-toolbar-heading">
                <div>
                    <span class="ind-admin-eyebrow">OUTILS DE MODÉRATION</span>
                    <h2>Explorer les commentaires</h2>
                </div>

                <span class="ind-comment-result-count">
                    {{ $comments->total() }} résultat(s)
                </span>
            </div>

            <form method="GET" action="{{ route('admin.community.comments.index') }}">

                <div class="row g-3 align-items-end">

                    <div class="col-lg-5">
                        <label for="comment-search" class="form-label">
                            Recherche
                        </label>

                        <div class="ind-comment-search">
                            <i class="bi bi-search"></i>

                            <input
                                id="comment-search"
                                type="search"
                                name="search"
                                value="{{ request('search') }}"
                                placeholder="Auteur, contenu ou publication..."
                            >
                        </div>
                    </div>

                    <div class="col-md-4 col-lg-3">
                        <label for="comment-status" class="form-label">
                            Statut
                        </label>

                        <select id="comment-status" name="status" class="form-select">
                            <option value="all" @selected(request('status', 'all') === 'all')>
                                Tous les commentaires actifs
                            </option>
                            <option value="published" @selected(request('status') === 'published')>
                                Publiés
                            </option>
                            <option value="hidden" @selected(request('status') === 'hidden')>
                                Masqués
                            </option>
                            <option value="pending" @selected(request('status') === 'pending')>
                                En attente
                            </option>
                            <option value="deleted" @selected(request('status') === 'deleted')>
                                Supprimés
                            </option>
                        </select>
                    </div>

                    <div class="col-md-4 col-lg-2">
                        <label for="comment-reported" class="form-label">
                            Signalements
                        </label>

                        <select id="comment-reported" name="reported" class="form-select">
                            <option value="">Tous</option>
                            <option value="yes" @selected(request('reported') === 'yes')>
                                Signalés seulement
                            </option>
                        </select>
                    </div>

                    <div class="col-md-4 col-lg-2 d-flex gap-2">
                        <button type="submit" class="btn ind-comment-filter-btn flex-grow-1">
                            <i class="bi bi-funnel me-1"></i>
                            Filtrer
                        </button>

                        <a
                            href="{{ route('admin.community.comments.index') }}"
                            class="btn ind-comment-reset-btn"
                            title="Réinitialiser les filtres"
                        >
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    </div>

                </div>

            </form>

        </section>

        {{-- LISTE --}}
        <section class="ind-comment-list-section">

            <div class="ind-comment-list-header">
                <div>
                    <span class="ind-admin-eyebrow">ESPACE COMMUNAUTAIRE</span>
                    <h2>Commentaires</h2>
                </div>

                <span class="ind-comment-page">
                    PAGE {{ $comments->currentPage() }}
                </span>
            </div>

            @forelse ($comments as $comment)

                <article class="ind-comment-item">

                    <div class="ind-comment-main">

                        {{-- AUTEUR --}}
                        <div class="ind-comment-author">

                            <div class="ind-comment-avatar">
                                <i class="bi bi-person-fill"></i>
                            </div>

                            <div class="ind-comment-author-info">
                                <strong>
                                    {{ $comment->user?->name ?? 'Utilisateur supprimé' }}
                                </strong>

                                <span>
                                    {{ $comment->created_at?->format('d/m/Y à H:i') ?? 'Date inconnue' }}
                                </span>
                            </div>

                            @if ($comment->parent_id)
                                <span class="ind-comment-reply-label">
                                    <i class="bi bi-reply-fill"></i>
                                    Réponse
                                </span>
                            @endif

                        </div>

                        {{-- CONTENU --}}
                        <div class="ind-comment-content">

                            @if ($comment->parent_id)
                                <div class="ind-comment-reply-context">
                                    En réponse à
                                    <strong>
                                        {{ $comment->parent?->user?->name ?? 'un utilisateur' }}
                                    </strong>
                                </div>
                            @endif

                            <p>{{ $comment->body }}</p>

                        </div>

                        {{-- CONTEXTE DE PUBLICATION --}}
                        <div class="ind-comment-origin">

                            <i class="bi bi-chat-square-text"></i>

                            <span>
                                Publication :
                                <strong>
                                    {{ $comment->post?->title ?? 'Publication indisponible' }}
                                </strong>
                            </span>

                            @if ($comment->post?->room)
                                <span class="ind-comment-room">
                                    {{ $comment->post->room->name }}
                                </span>
                            @endif

                        </div>

                        {{-- SIGNALEMENTS --}}
                        @if ($comment->reports_count > 0)
                            <div class="ind-comment-reports">
                                <i class="bi bi-flag-fill"></i>
                                {{ $comment->reports_count }}
                                signalement(s) associé(s)
                            </div>
                        @endif

                    </div>

                    {{-- COLONNE ACTIONS --}}
                    <aside class="ind-comment-actions">

                        @if ($comment->trashed())

                            <span class="ind-comment-status is-deleted">
                                <i class="bi bi-trash"></i>
                                Supprimé
                            </span>

                        @elseif ($comment->status === 'published')

                            <span class="ind-comment-status is-published">
                                <i class="bi bi-check-circle-fill"></i>
                                Publié
                            </span>

                        @elseif ($comment->status === 'hidden')

                            <span class="ind-comment-status is-hidden">
                                <i class="bi bi-eye-slash-fill"></i>
                                Masqué
                            </span>

                        @else

                            <span class="ind-comment-status is-pending">
                                <i class="bi bi-hourglass-split"></i>
                                En attente
                            </span>

                        @endif

                        @unless ($comment->trashed())

                            <div class="ind-comment-action-buttons">

                                {{-- MODIFIER LA VISIBILITÉ --}}
                                <form
                                    method="POST"
                                    action="{{ route('admin.community.comments.visibility', $comment) }}"
                                >
                                    @csrf
                                    @method('PATCH')

                                    <button
                                        type="submit"
                                        class="ind-comment-action-btn"
                                        title="{{ $comment->status === 'published' ? 'Masquer' : 'Publier' }}"
                                    >
                                        @if ($comment->status === 'published')
                                            <i class="bi bi-eye-slash"></i>
                                            Masquer
                                        @else
                                            <i class="bi bi-eye"></i>
                                            Publier
                                        @endif
                                    </button>
                                </form>

                                {{-- SUPPRIMER --}}
                                <form
                                    method="POST"
                                    action="{{ route('admin.community.comments.destroy', $comment) }}"
                                    onsubmit="return confirm('Veux-tu vraiment supprimer ce commentaire ?');"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="ind-comment-action-btn is-danger"
                                        title="Supprimer le commentaire"
                                    >
                                        <i class="bi bi-trash"></i>
                                        Supprimer
                                    </button>
                                </form>

                            </div>

                        @endunless

                    </aside>

                </article>

            @empty

                <div class="ind-comment-empty">

                    <div class="ind-comment-empty-icon">
                        <i class="bi bi-chat-square-dots"></i>
                    </div>

                    <h3>Aucun commentaire trouvé</h3>

                    <p>
                        Aucun commentaire ne correspond à tes critères de recherche.
                    </p>

                    <a
                        href="{{ route('admin.community.comments.index') }}"
                        class="btn ind-comment-filter-btn"
                    >
                        Réinitialiser les filtres
                    </a>

                </div>

            @endforelse

            {{-- PAGINATION --}}
            @if ($comments->hasPages())
                <div class="ind-comment-pagination">
                    {{ $comments->links() }}
                </div>
            @endif

        </section>

    </div>

</x-app-layout>
