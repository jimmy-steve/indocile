<x-app-layout>

    <x-slot name="header">
        <div class="cm-topbar">
            <div class="cm-topbar-brand">
                <span class="cm-status-dot"></span>
                INDOCILE / MODÉRATION
            </div>
            <span>QUARTIER GÉNÉRAL.</span>
        </div>
    </x-slot>

    @php
        $relatedPost = $report->post ?? $report->comment?->post;
        $contentAuthor = $report->post?->user ?? $report->comment?->user;

        $commentDeleted = $report->comment?->trashed() ?? false;

        $statuses = [
            'pending' => 'EN ATTENTE',
            'reviewed' => 'EXAMINÉ',
            'resolved' => 'RÉSOLU',
            'dismissed' => 'REJETÉ',
        ];

        $reasons = [
            'spam' => 'Pourriel / Spam',
            'harassment' => 'Harcèlement',
            'inappropriate' => 'Contenu inapproprié',
            'misinformation' => 'Désinformation',
            'other' => 'Autre motif',
        ];

        $contentType = $report->post ? 'PUBLICATION' : ($report->comment ? 'COMMENTAIRE' : 'INDISPONIBLE');
    @endphp

    <main class="ind-report-detail">

        <div class="container py-5">

            {{-- MESSAGES --}}
            @if (session('success'))
                <div class="ind-report-flash flash-success">
                    <i class="bi bi-check-circle-fill"></i>
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="ind-report-flash flash-error">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    {{ session('error') }}
                </div>
            @endif

            {{-- NAVIGATION --}}
            <div class="ind-report-nav">
                <a href="{{ route('admin.reports.index') }}">
                    <i class="bi bi-arrow-left"></i>
                    RETOUR AUX SIGNALEMENTS
                </a>

                <span>MODÉRATION / DOSSIER #{{ $report->id }}</span>
            </div>

            {{-- EN-TÊTE --}}
            <header class="ind-report-heading">

                <div class="ind-report-heading-main">
                    <span class="ind-report-kicker">
                        QUARTIER GÉNÉRAL / DOSSIER #{{ $report->id }}
                    </span>

                    <h1>SIGNALEMENT<span>.</span></h1>

                    <p>
                        Examiner le contenu. Comprendre le problème. Agir.
                    </p>
                </div>

                <div class="ind-report-heading-status">
                    <span class="status-caption">ÉTAT DU DOSSIER</span>

                    <span class="ind-report-status status-{{ $report->status }}">
                        <span class="status-dot"></span>
                        {{ $statuses[$report->status] ?? strtoupper($report->status) }}
                    </span>
                </div>

            </header>

            {{-- GRILLE --}}
            <div class="row g-4">

                {{-- COLONNE PRINCIPALE --}}
                <div class="col-lg-8">

                    {{-- 01 : CONTENU --}}
                    <section class="ind-report-panel">

                        <div class="ind-report-panel-heading">
                            <span>01 / CONTENU SIGNALÉ</span>
                            <i class="bi bi-exclamation-diamond"></i>
                        </div>

                        <div class="ind-report-content">

                            <div class="ind-report-content-top">
                                <span class="ind-report-type {{ $report->comment ? 'type-comment' : '' }}">
                                    {{ $contentType }}
                                </span>

                                @if ($relatedPost?->room)
                                    <span class="ind-report-room">
                                        <i class="bi bi-chat-square-text"></i>
                                        {{ $relatedPost->room->name }}
                                    </span>
                                @endif
                            </div>

                            @if ($report->post)

                                <h2>
                                    {{ $report->post->title ?: 'Publication sans titre' }}
                                </h2>

                                <div class="ind-report-body">
                                    {{ $report->post->body }}
                                </div>
                            @elseif ($report->comment)
                                {{-- COMMENTAIRE SIGNALÉ --}}
                                <div class="ind-report-comment">

                                    <div class="ind-report-comment-heading">
                                        <i class="bi bi-chat-left-text"></i>
                                        COMMENTAIRE CONCERNÉ

                                        @if ($commentDeleted)
                                            <span class="comment-deleted-badge">
                                                <i class="bi bi-trash3"></i>
                                                SUPPRIMÉ
                                            </span>
                                        @endif
                                    </div>

                                    <div class="ind-report-comment-body">
                                        {{ $report->comment->body }}
                                    </div>

                                    <div class="ind-report-comment-meta">
                                        <span>
                                            STATUT :
                                            <strong>
                                                {{ $commentDeleted ? 'SUPPRIMÉ' : strtoupper($report->comment->status) }}
                                            </strong>
                                        </span>

                                        @if ($report->comment->created_at)
                                            <span>
                                                PUBLIÉ LE :
                                                <strong>
                                                    {{ $report->comment->created_at->format('d/m/Y à H:i') }}
                                                </strong>
                                            </span>
                                        @endif

                                        @if ($commentDeleted && $report->comment->deleted_at)
                                            <span>
                                                SUPPRIMÉ LE :
                                                <strong>
                                                    {{ $report->comment->deleted_at->format('d/m/Y à H:i') }}
                                                </strong>
                                            </span>
                                        @endif
                                    </div>

                                </div>

                                {{-- PUBLICATION PARENTE --}}
                                @if ($relatedPost)
                                    <div class="ind-report-parent">

                                        <span>
                                            <i class="bi bi-file-text"></i>
                                            PUBLICATION D'ORIGINE
                                        </span>

                                        <strong>
                                            {{ $relatedPost->title ?: 'Publication sans titre' }}
                                        </strong>

                                        <p>
                                            {{ \Illuminate\Support\Str::limit($relatedPost->body, 220) }}
                                        </p>

                                    </div>
                                @endif

                                {{-- COMMENTAIRE DÉJÀ SUPPRIMÉ --}}
                                @if ($commentDeleted)

                                    <div class="ind-report-deleted-notice">
                                        <i class="bi bi-info-circle-fill"></i>

                                        <div>
                                            <strong>COMMENTAIRE DÉJÀ SUPPRIMÉ</strong>
                                            <p>
                                                Ce commentaire a été retiré de la communauté.
                                                Son contenu original est conservé dans ce dossier
                                                pour préserver l'historique du signalement.
                                            </p>
                                        </div>
                                    </div>
                                @else
                                    {{-- ACTIONS DE MODÉRATION --}}
                                    <div class="ind-moderation-actions">

                                        {{-- MASQUER --}}
                                        @if ($report->comment->status === 'published')
                                            <form
                                                action="{{ route('admin.community.comments.visibility', $report->comment) }}"
                                                method="POST"
                                                onsubmit="return confirm('Voulez-vous vraiment masquer ce commentaire ?')">

                                                @csrf
                                                @method('PATCH')

                                                <button type="submit" class="ind-moderation-btn moderation-hide">

                                                    <span class="moderation-icon">
                                                        <i class="bi bi-eye-slash"></i>
                                                    </span>

                                                    <span class="moderation-text">
                                                        <strong>MASQUER LE COMMENTAIRE</strong>
                                                        <small>
                                                            Retirer uniquement ce commentaire de la communauté.
                                                        </small>
                                                    </span>

                                                    <i class="bi bi-arrow-right moderation-arrow"></i>

                                                </button>
                                            </form>

                                            {{-- RESTAURER --}}
                                        @elseif ($report->comment->status === 'hidden')
                                            <form
                                                action="{{ route('admin.community.comments.visibility', $report->comment) }}"
                                                method="POST"
                                                onsubmit="return confirm('Voulez-vous vraiment restaurer ce commentaire ?')">

                                                @csrf
                                                @method('PATCH')

                                                <button type="submit" class="ind-moderation-btn moderation-restore">

                                                    <span class="moderation-icon">
                                                        <i class="bi bi-eye"></i>
                                                    </span>

                                                    <span class="moderation-text">
                                                        <strong>RESTAURER LE COMMENTAIRE</strong>
                                                        <small>
                                                            Rendre à nouveau ce commentaire visible.
                                                        </small>
                                                    </span>

                                                    <i class="bi bi-arrow-right moderation-arrow"></i>

                                                </button>
                                            </form>
                                        @else
                                            <div class="ind-moderation-notice">
                                                <i class="bi bi-info-circle"></i>

                                                Ce commentaire possède le statut
                                                {{ strtoupper($report->comment->status) }}.
                                                Aucun changement de visibilité disponible.
                                            </div>
                                        @endif

                                        {{-- SUPPRIMER --}}
                                        <form
                                            action="{{ route('admin.community.comments.destroy', $report->comment) }}"
                                            method="POST"
                                            onsubmit="return confirm('ATTENTION : voulez-vous vraiment supprimer ce commentaire ?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="ind-moderation-btn moderation-delete">

                                                <span class="moderation-icon">
                                                    <i class="bi bi-trash3"></i>
                                                </span>

                                                <span class="moderation-text">
                                                    <strong>SUPPRIMER LE COMMENTAIRE</strong>
                                                    <small>
                                                        Retirer ce commentaire sans supprimer la publication parente.
                                                    </small>
                                                </span>

                                                <i class="bi bi-arrow-right moderation-arrow"></i>

                                            </button>
                                        </form>

                                    </div>

                                @endif
                            @else
                                <div class="ind-report-unavailable">
                                    <i class="bi bi-trash3"></i>
                                    <h3>CONTENU INTROUVABLE</h3>
                                    <p>Le contenu signalé n'est plus disponible.</p>
                                </div>

                            @endif

                            {{-- LIEN PUBLIC --}}
                            @if ($relatedPost && !$relatedPost->trashed())
                                <a href="{{ route('communaute.posts.show', $relatedPost) }}{{ $report->comment ? '#comment-' . $report->comment->id : '' }}"
                                    target="_blank" rel="noopener noreferrer" class="ind-report-public-link">

                                    <i class="bi bi-box-arrow-up-right"></i>
                                    OUVRIR LA PUBLICATION

                                </a>
                            @endif

                        </div>

                    </section>

                    {{-- 02 : MOTIF --}}
                    <section class="ind-report-panel mt-4">

                        <div class="ind-report-panel-heading">
                            <span>02 / MOTIF DU SIGNALEMENT</span>
                            <i class="bi bi-flag"></i>
                        </div>

                        <div class="ind-report-reason">

                            <span class="ind-report-reason-tag">
                                <i class="bi bi-flag-fill"></i>
                                {{ $reasons[$report->reason] ?? $report->reason }}
                            </span>

                            <h3>Explications du membre</h3>

                            <p>
                                {{ $report->details ?: 'Aucune explication supplémentaire fournie.' }}
                            </p>

                        </div>

                    </section>

                    {{-- 03 : TRAITEMENT --}}
                    <section class="ind-report-panel mt-4">

                        <div class="ind-report-panel-heading">
                            <span>03 / TRAITEMENT DU DOSSIER</span>
                            <i class="bi bi-shield-check"></i>
                        </div>

                        <div class="ind-report-action">

                            <div class="ind-report-section-intro">
                                <h3>GESTION DU SIGNALEMENT</h3>
                                <p>
                                    Modifiez le statut du dossier pour suivre
                                    son traitement administratif.
                                </p>
                            </div>

                            <form action="{{ route('admin.reports.update', $report) }}" method="POST">

                                @csrf
                                @method('PATCH')

                                <label for="status" class="form-label">
                                    STATUT DU SIGNALEMENT
                                </label>

                                <select name="status" id="status" class="form-select" required>

                                    @foreach ($statuses as $value => $label)
                                        <option value="{{ $value }}" @selected($report->status === $value)>
                                            {{ $label }}
                                        </option>
                                    @endforeach

                                </select>

                                @error('status')
                                    <div class="ind-report-error">
                                        {{ $message }}
                                    </div>
                                @enderror

                                <button type="submit" class="ind-report-submit">
                                    <i class="bi bi-check2-circle"></i>
                                    ENREGISTRER LE TRAITEMENT
                                </button>

                            </form>

                            @if ($report->reviewer)

                                <div class="ind-report-review-info">

                                    <div class="review-avatar">
                                        <i class="bi bi-person-check"></i>
                                    </div>

                                    <div>
                                        <span>DERNIER TRAITEMENT EFFECTUÉ PAR</span>
                                        <strong>{{ $report->reviewer->name }}</strong>

                                        @if ($report->reviewed_at)
                                            <small>
                                                {{ $report->reviewed_at->format('d/m/Y à H:i') }}
                                            </small>
                                        @endif
                                    </div>

                                </div>

                            @endif

                        </div>

                    </section>

                    {{-- 04 : MODÉRATION DU CONTENU --}}
                    <section class="ind-report-moderation mt-4">

                        <div class="ind-report-moderation-header">

                            <div>
                                <span>04 / INTERVENTION ADMINISTRATIVE</span>
                                <h2>MODÉRATION<span>.</span></h2>
                                <p>
                                    Actions directes sur le contenu de la communauté.
                                </p>
                            </div>

                            <div class="moderation-shield">
                                <i class="bi bi-shield-exclamation"></i>
                            </div>

                        </div>

                        {{-- PUBLICATION --}}
                        @if ($report->post)

                            <div class="ind-moderation-target">

                                <div class="target-icon">
                                    <i class="bi bi-file-text"></i>
                                </div>

                                <div class="target-content">
                                    <span>PUBLICATION CONCERNÉE</span>

                                    <strong>
                                        {{ $report->post->title ?: 'Publication sans titre' }}
                                    </strong>

                                    <small>
                                        VISIBILITÉ :
                                        <b>{{ strtoupper($report->post->status) }}</b>
                                    </small>
                                </div>

                            </div>

                            <div class="ind-moderation-actions">

                                {{-- MASQUER --}}
                                @if ($report->post->status === 'published')
                                    <form action="{{ route('admin.community.visibility', $report->post) }}"
                                        method="POST"
                                        onsubmit="return confirm('Voulez-vous vraiment masquer cette publication ?')">

                                        @csrf
                                        @method('PATCH')

                                        <button type="submit" class="ind-moderation-btn moderation-hide">

                                            <span class="moderation-icon">
                                                <i class="bi bi-eye-slash"></i>
                                            </span>

                                            <span class="moderation-text">
                                                <strong>MASQUER LA PUBLICATION</strong>
                                                <small>
                                                    Retirer temporairement ce contenu de la communauté.
                                                </small>
                                            </span>

                                            <i class="bi bi-arrow-right moderation-arrow"></i>

                                        </button>

                                    </form>

                                    {{-- RESTAURER --}}
                                @elseif ($report->post->status === 'hidden')
                                    <form action="{{ route('admin.community.visibility', $report->post) }}"
                                        method="POST"
                                        onsubmit="return confirm('Voulez-vous vraiment rétablir cette publication ?')">

                                        @csrf
                                        @method('PATCH')

                                        <button type="submit" class="ind-moderation-btn moderation-restore">

                                            <span class="moderation-icon">
                                                <i class="bi bi-eye"></i>
                                            </span>

                                            <span class="moderation-text">
                                                <strong>RÉTABLIR LA PUBLICATION</strong>
                                                <small>
                                                    Rendre à nouveau cette publication visible.
                                                </small>
                                            </span>

                                            <i class="bi bi-arrow-right moderation-arrow"></i>

                                        </button>

                                    </form>
                                @elseif ($report->post->status === 'pending')
                                    <div class="ind-moderation-notice">
                                        <i class="bi bi-clock-history"></i>
                                        Cette publication est en attente de validation.
                                    </div>
                                @else
                                    <div class="ind-moderation-notice">
                                        <i class="bi bi-info-circle"></i>
                                        Aucun changement de visibilité disponible pour ce statut.
                                    </div>
                                @endif

                                {{-- SUPPRIMER --}}
                                <form action="{{ route('admin.community.destroy', $report->post) }}" method="POST"
                                    onsubmit="return confirm('ATTENTION : supprimer cette publication ? Cette action est irréversible.')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="ind-moderation-btn moderation-delete">

                                        <span class="moderation-icon">
                                            <i class="bi bi-trash3"></i>
                                        </span>

                                        <span class="moderation-text">
                                            <strong>SUPPRIMER LA PUBLICATION</strong>
                                            <small>
                                                Retirer cette publication de la communauté.
                                            </small>
                                        </span>

                                        <i class="bi bi-arrow-right moderation-arrow"></i>

                                    </button>

                                </form>

                            </div>

                            {{-- COMMENTAIRE --}}
                        @elseif ($report->comment)
                            <div class="ind-moderation-target">

                                <div class="target-icon">
                                    <i class="bi bi-chat-left-text"></i>
                                </div>

                                <div class="target-content">
                                    <span>COMMENTAIRE CONCERNÉ</span>

                                    <strong>
                                        {{ \Illuminate\Support\Str::limit($report->comment->body, 150) }}
                                    </strong>

                                    <small>
                                        STATUT :
                                        <b>
                                            {{ $commentDeleted ? 'SUPPRIMÉ' : strtoupper($report->comment->status) }}
                                        </b>
                                    </small>
                                </div>

                            </div>

                            @if ($commentDeleted)

                                <div class="ind-moderation-notice">
                                    <i class="bi bi-trash3"></i>

                                    Ce commentaire a déjà été supprimé.
                                    Aucune autre action de modération n'est nécessaire.
                                </div>
                            @else
                                <div class="ind-moderation-actions">

                                    {{-- MASQUER --}}
                                    @if ($report->comment->status === 'published')
                                        <form
                                            action="{{ route('admin.community.comments.visibility', $report->comment) }}"
                                            method="POST"
                                            onsubmit="return confirm('Voulez-vous vraiment masquer ce commentaire ?')">

                                            @csrf
                                            @method('PATCH')

                                            <button type="submit" class="ind-moderation-btn moderation-hide">

                                                <span class="moderation-icon">
                                                    <i class="bi bi-eye-slash"></i>
                                                </span>

                                                <span class="moderation-text">
                                                    <strong>MASQUER LE COMMENTAIRE</strong>
                                                    <small>
                                                        Retirer ce commentaire de la communauté.
                                                    </small>
                                                </span>

                                                <i class="bi bi-arrow-right moderation-arrow"></i>

                                            </button>

                                        </form>

                                        {{-- RESTAURER --}}
                                    @elseif ($report->comment->status === 'hidden')
                                        <form
                                            action="{{ route('admin.community.comments.visibility', $report->comment) }}"
                                            method="POST"
                                            onsubmit="return confirm('Voulez-vous vraiment restaurer ce commentaire ?')">

                                            @csrf
                                            @method('PATCH')

                                            <button type="submit" class="ind-moderation-btn moderation-restore">

                                                <span class="moderation-icon">
                                                    <i class="bi bi-eye"></i>
                                                </span>

                                                <span class="moderation-text">
                                                    <strong>RESTAURER LE COMMENTAIRE</strong>
                                                    <small>
                                                        Rendre à nouveau ce commentaire visible.
                                                    </small>
                                                </span>

                                                <i class="bi bi-arrow-right moderation-arrow"></i>

                                            </button>

                                        </form>
                                    @else
                                        <div class="ind-moderation-notice">
                                            <i class="bi bi-info-circle"></i>
                                            Ce commentaire possède le statut
                                            {{ strtoupper($report->comment->status) }}.
                                        </div>
                                    @endif

                                    {{-- SUPPRIMER --}}
                                    <form action="{{ route('admin.community.comments.destroy', $report->comment) }}"
                                        method="POST"
                                        onsubmit="return confirm('ATTENTION : voulez-vous vraiment supprimer ce commentaire ?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="ind-moderation-btn moderation-delete">

                                            <span class="moderation-icon">
                                                <i class="bi bi-trash3"></i>
                                            </span>

                                            <span class="moderation-text">
                                                <strong>SUPPRIMER LE COMMENTAIRE</strong>
                                                <small>
                                                    Retirer le commentaire sans supprimer sa publication parente.
                                                </small>
                                            </span>

                                            <i class="bi bi-arrow-right moderation-arrow"></i>

                                        </button>

                                    </form>

                                </div>

                            @endif
                        @else
                            <div class="ind-moderation-notice">
                                <i class="bi bi-exclamation-circle"></i>
                                Le contenu signalé est indisponible. Aucune action possible.
                            </div>

                        @endif

                        <div class="ind-report-moderation-footer">
                            <i class="bi bi-exclamation-triangle"></i>
                            Toute intervention doit être effectuée après vérification
                            du contenu et de son contexte.
                        </div>

                    </section>

                </div>

                {{-- COLONNE LATÉRALE --}}
                <div class="col-lg-4">

                    {{-- MEMBRES --}}
                    <section class="ind-report-side">

                        <div class="ind-report-panel-heading">
                            <span>05 / MEMBRES CONCERNÉS</span>
                            <i class="bi bi-people"></i>
                        </div>

                        <div class="ind-report-person">

                            <div class="person-icon">
                                <i class="bi bi-flag"></i>
                            </div>

                            <div class="person-info">
                                <span class="ind-report-label">
                                    AUTEUR DU SIGNALEMENT
                                </span>

                                <strong>
                                    {{ $report->user?->name ?? 'Membre supprimé' }}
                                </strong>

                                @if ($report->user?->email)
                                    <small>{{ $report->user->email }}</small>
                                @endif
                            </div>

                        </div>

                        <div class="ind-report-person">

                            <div class="person-icon">
                                <i class="bi bi-person"></i>
                            </div>

                            <div class="person-info">
                                <span class="ind-report-label">
                                    AUTEUR DU CONTENU
                                </span>

                                <strong>
                                    {{ $contentAuthor?->name ?? 'Membre indisponible' }}
                                </strong>

                                @if ($contentAuthor?->email)
                                    <small>{{ $contentAuthor->email }}</small>
                                @endif
                            </div>

                        </div>

                    </section>

                    {{-- INFORMATIONS --}}
                    <section class="ind-report-side mt-4">

                        <div class="ind-report-panel-heading">
                            <span>06 / INFORMATIONS</span>
                            <i class="bi bi-info-circle"></i>
                        </div>

                        <div class="ind-report-metadata">

                            <div>
                                <span>NUMÉRO DU DOSSIER</span>
                                <strong>#{{ $report->id }}</strong>
                            </div>

                            <div>
                                <span>DATE DU SIGNALEMENT</span>
                                <strong>{{ $report->created_at->format('d/m/Y') }}</strong>
                            </div>

                            <div>
                                <span>HEURE</span>
                                <strong>{{ $report->created_at->format('H:i') }}</strong>
                            </div>

                            <div>
                                <span>DERNIÈRE MODIFICATION</span>
                                <strong>{{ $report->updated_at->format('d/m/Y H:i') }}</strong>
                            </div>

                            <div>
                                <span>TYPE DE CONTENU</span>
                                <strong>{{ $contentType }}</strong>
                            </div>

                            @if ($commentDeleted && $report->comment->deleted_at)
                                <div>
                                    <span>SUPPRESSION DU COMMENTAIRE</span>
                                    <strong>
                                        {{ $report->comment->deleted_at->format('d/m/Y H:i') }}
                                    </strong>
                                </div>
                            @endif

                        </div>

                    </section>

                    {{-- RAPPEL --}}
                    <div class="ind-report-warning mt-4">

                        <i class="bi bi-exclamation-triangle-fill"></i>

                        <div>
                            <strong>RAPPEL DE MODÉRATION</strong>
                            <p>
                                Examiner le contenu, son contexte et les explications
                                avant de prendre une décision.
                            </p>
                        </div>

                    </div>

                </div>

            </div>

            {{-- PIED DE PAGE --}}
            <div class="ind-report-footer">
                <span>INDOCILE / MODÉRATION</span>
                <span>LE WEB HORS DES RANGS.</span>
            </div>

        </div>

    </main>

    <style>
        /* =========================================
           INDOCILE — MODÉRATION
        ========================================= */

        .ind-report-detail {
            --ind-black: #171717;
            --ind-red: #d92727;
            --ind-paper: #e8e3d5;
            --ind-white: #f5f2e9;
            --ind-muted: #777268;
            --ind-border: #d5d0c4;

            background: var(--ind-paper);
            color: var(--ind-black);
            min-height: 80vh;
            padding-bottom: 30px;
        }

        .ind-report-detail * {
            box-sizing: border-box;
        }

        /* MESSAGES */

        .ind-report-flash {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 15px 18px;
            margin-bottom: 22px;
            border: 2px solid var(--ind-black);
            font-size: .85rem;
            font-weight: 800;
        }

        .flash-success {
            background: #b8dfbd;
        }

        .flash-error {
            background: #efb9b9;
        }

        /* NAVIGATION */

        .ind-report-nav {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 35px;
            font-size: .7rem;
            font-weight: 900;
            letter-spacing: .08em;
        }

        .ind-report-nav a {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            color: var(--ind-black);
            text-decoration: none;
            transition: .2s ease;
        }

        .ind-report-nav a:hover {
            color: var(--ind-red);
            transform: translateX(-3px);
        }

        .ind-report-nav span {
            color: var(--ind-muted);
        }

        /* EN-TÊTE */

        .ind-report-heading {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 25px;
            padding-bottom: 28px;
            margin-bottom: 32px;
            border-bottom: 5px solid var(--ind-black);
        }

        .ind-report-kicker {
            color: var(--ind-red);
            font-size: .7rem;
            font-weight: 1000;
            letter-spacing: .14em;
        }

        .ind-report-heading h1 {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: clamp(3.5rem, 8vw, 6rem);
            font-weight: 1000;
            line-height: .85;
            letter-spacing: -.06em;
            margin: 14px 0;
            text-transform: uppercase;
        }

        .ind-report-heading h1 span,
        .ind-report-moderation-header h2 span {
            color: var(--ind-red);
        }

        .ind-report-heading p {
            color: #625e56;
            margin: 15px 0 0;
            font-size: .95rem;
        }

        .ind-report-heading-status {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 8px;
        }

        .status-caption {
            font-size: .62rem;
            font-weight: 900;
            letter-spacing: .1em;
            color: var(--ind-muted);
        }

        .ind-report-status {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 11px 15px;
            border: 2px solid var(--ind-black);
            background: white;
            font-size: .7rem;
            font-weight: 1000;
            letter-spacing: .06em;
        }

        .status-dot {
            width: 8px;
            height: 8px;
            display: inline-block;
            background: var(--ind-black);
            border-radius: 50%;
        }

        .status-pending {
            background: #f4d66e;
        }

        .status-reviewed {
            background: #d9d9d9;
        }

        .status-resolved {
            background: #b8dfbd;
        }

        .status-dismissed {
            background: #efb9b9;
        }

        /* PANNEAUX */

        .ind-report-panel,
        .ind-report-side {
            background: var(--ind-white);
            border: 2px solid var(--ind-black);
            box-shadow: 5px 5px 0 var(--ind-black);
        }

        .ind-report-panel-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 16px 20px;
            background: var(--ind-black);
            color: var(--ind-white);
            font-size: .7rem;
            font-weight: 1000;
            letter-spacing: .12em;
        }

        .ind-report-panel-heading i {
            color: var(--ind-red);
            font-size: 1.2rem;
        }

        /* CONTENU */

        .ind-report-content {
            padding: 27px;
        }

        .ind-report-content-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        .ind-report-type {
            display: inline-flex;
            align-items: center;
            background: var(--ind-red);
            color: white;
            padding: 6px 10px;
            font-size: .65rem;
            font-weight: 1000;
            letter-spacing: .1em;
        }

        .type-comment {
            background: #e9c46a;
            color: var(--ind-black);
        }

        .ind-report-room {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            color: var(--ind-muted);
            font-size: .65rem;
            font-weight: 900;
            letter-spacing: .06em;
        }

        .ind-report-content h2 {
            margin: 22px 0 18px;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: clamp(1.6rem, 4vw, 2.4rem);
            font-weight: 900;
            line-height: 1.05;
            overflow-wrap: anywhere;
        }

        .ind-report-body {
            color: #37342f;
            font-size: .94rem;
            line-height: 1.85;
            white-space: pre-line;
            overflow-wrap: anywhere;
        }

        .ind-report-public-link {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin-top: 25px;
            padding: 13px 17px;
            background: var(--ind-black);
            color: white;
            font-size: .7rem;
            font-weight: 900;
            letter-spacing: .05em;
            text-decoration: none;
            transition: .2s ease;
        }

        .ind-report-public-link:hover {
            background: var(--ind-red);
            color: white;
            transform: translateY(-2px);
        }

        .ind-report-unavailable {
            padding: 35px 15px;
            text-align: center;
            color: var(--ind-muted);
        }

        .ind-report-unavailable i {
            font-size: 2.4rem;
        }

        .ind-report-unavailable h3 {
            margin: 12px 0 5px;
            font-size: .9rem;
            font-weight: 1000;
        }

        .ind-report-unavailable p {
            margin: 0;
            font-size: .85rem;
        }

        /* COMMENTAIRE SIGNALÉ */

        .ind-report-comment {
            margin-top: 24px;
            padding: 22px;
            background: #e8e3d5;
            border: 1px solid var(--ind-border);
            border-left: 5px solid var(--ind-red);
        }

        .ind-report-comment-heading {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 9px;
            color: var(--ind-red);
            font-size: .68rem;
            font-weight: 1000;
            letter-spacing: .08em;
        }

        .ind-report-comment-heading>i {
            font-size: 1.1rem;
        }

        .comment-deleted-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-left: auto;
            padding: 6px 9px;
            background: #a52d2d;
            color: white;
            font-size: .6rem;
            font-weight: 1000;
        }

        .ind-report-comment-body {
            margin-top: 18px;
            color: #302d28;
            font-size: .95rem;
            line-height: 1.8;
            white-space: pre-line;
            overflow-wrap: anywhere;
        }

        .ind-report-comment-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 12px 20px;
            margin-top: 20px;
            padding-top: 14px;
            border-top: 1px solid #c9c2b4;
        }

        .ind-report-comment-meta span {
            color: var(--ind-muted);
            font-size: .63rem;
            font-weight: 800;
        }

        .ind-report-comment-meta strong {
            color: var(--ind-black);
        }

        /* PUBLICATION PARENTE */

        .ind-report-parent {
            display: flex;
            flex-direction: column;
            gap: 9px;
            margin-top: 22px;
            padding: 17px;
            background: #e8e3d5;
            border: 1px solid var(--ind-border);
        }

        .ind-report-parent span {
            color: var(--ind-red);
            font-size: .65rem;
            font-weight: 1000;
            letter-spacing: .1em;
        }

        .ind-report-parent strong {
            font-size: .9rem;
            line-height: 1.5;
        }

        .ind-report-parent p {
            margin: 0;
            color: #625e56;
            font-size: .83rem;
            line-height: 1.6;
        }

        /* AVERTISSEMENT COMMENTAIRE SUPPRIMÉ */

        .ind-report-deleted-notice {
            display: flex;
            align-items: flex-start;
            gap: 13px;
            margin-top: 20px;
            padding: 17px;
            background: #f0d2c9;
            border: 1px solid #bd8274;
            color: #54251e;
        }

        .ind-report-deleted-notice>i {
            flex-shrink: 0;
            font-size: 1.3rem;
        }

        .ind-report-deleted-notice strong {
            display: block;
            margin-bottom: 6px;
            font-size: .7rem;
            font-weight: 1000;
            letter-spacing: .06em;
        }

        .ind-report-deleted-notice p {
            margin: 0;
            font-size: .78rem;
            line-height: 1.6;
        }

        /* MOTIF */

        .ind-report-reason {
            padding: 26px;
        }

        .ind-report-reason-tag {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 12px;
            background: #e9c46a;
            color: var(--ind-black);
            font-size: .7rem;
            font-weight: 1000;
            text-transform: uppercase;
        }

        .ind-report-reason h3 {
            margin: 22px 0 9px;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 1.5rem;
            font-weight: 900;
            text-transform: uppercase;
        }

        .ind-report-reason p {
            margin: 0;
            color: #45413b;
            line-height: 1.8;
            white-space: pre-line;
            overflow-wrap: anywhere;
        }

        /* TRAITEMENT */

        .ind-report-action {
            padding: 26px;
        }

        .ind-report-section-intro {
            margin-bottom: 22px;
        }

        .ind-report-section-intro h3 {
            margin: 0 0 6px;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 1.4rem;
            font-weight: 900;
        }

        .ind-report-section-intro p {
            margin: 0;
            color: var(--ind-muted);
            font-size: .85rem;
            line-height: 1.6;
        }

        .ind-report-action .form-label {
            display: block;
            margin-bottom: 9px;
            font-size: .68rem;
            font-weight: 1000;
            letter-spacing: .1em;
        }

        .ind-report-action .form-select {
            min-height: 48px;
            border: 2px solid var(--ind-black);
            border-radius: 0;
            background-color: white;
            color: var(--ind-black);
            font-size: .85rem;
            font-weight: 700;
            box-shadow: none;
        }

        .ind-report-action .form-select:focus {
            border-color: var(--ind-red);
            box-shadow: 0 0 0 3px rgba(217, 39, 39, .12);
        }

        .ind-report-submit {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            min-height: 47px;
            margin-top: 17px;
            padding: 12px 18px;
            border: 2px solid var(--ind-red);
            background: var(--ind-red);
            color: white;
            font-size: .7rem;
            font-weight: 1000;
            letter-spacing: .06em;
            cursor: pointer;
            transition: .2s ease;
        }

        .ind-report-submit:hover {
            background: var(--ind-black);
            border-color: var(--ind-black);
        }

        .ind-report-error {
            margin-top: 9px;
            color: #b42323;
            font-size: .8rem;
            font-weight: 700;
        }

        .ind-report-review-info {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-top: 25px;
            padding-top: 20px;
            border-top: 1px solid var(--ind-border);
        }

        .review-avatar {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 43px;
            height: 43px;
            flex-shrink: 0;
            background: var(--ind-black);
            color: white;
            font-size: 1.2rem;
        }

        .ind-report-review-info>div:last-child {
            display: flex;
            flex-direction: column;
            gap: 3px;
        }

        .ind-report-review-info span {
            color: var(--ind-muted);
            font-size: .6rem;
            font-weight: 900;
            letter-spacing: .08em;
        }

        .ind-report-review-info strong {
            font-size: .9rem;
        }

        .ind-report-review-info small {
            color: var(--ind-muted);
            font-size: .75rem;
        }

        /* MODÉRATION */

        .ind-report-moderation {
            position: relative;
            overflow: hidden;
            padding: 26px;
            background: var(--ind-black);
            color: var(--ind-white);
            border: 2px solid var(--ind-red);
            box-shadow: 7px 7px 0 var(--ind-red);
        }

        .ind-report-moderation-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 18px;
            padding-bottom: 23px;
            border-bottom: 1px solid #414141;
        }

        .ind-report-moderation-header>div:first-child>span {
            color: var(--ind-red);
            font-size: .65rem;
            font-weight: 1000;
            letter-spacing: .12em;
        }

        .ind-report-moderation-header h2 {
            margin: 10px 0;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: clamp(2rem, 5vw, 3rem);
            font-weight: 1000;
            line-height: .95;
        }

        .ind-report-moderation-header p {
            margin: 0;
            color: #aaa;
            font-size: .85rem;
            line-height: 1.5;
        }

        .moderation-shield {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 58px;
            height: 58px;
            flex-shrink: 0;
            background: #292929;
            color: var(--ind-red);
            font-size: 2rem;
            border: 1px solid #444;
        }

        .ind-moderation-target {
            display: flex;
            align-items: center;
            gap: 15px;
            margin: 22px 0;
            padding: 16px;
            background: #292929;
            border-left: 4px solid var(--ind-red);
        }

        .target-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 43px;
            height: 43px;
            flex-shrink: 0;
            background: var(--ind-red);
            color: white;
            font-size: 1.3rem;
        }

        .target-content {
            display: flex;
            flex-direction: column;
            gap: 5px;
            min-width: 0;
        }

        .target-content>span {
            color: var(--ind-red);
            font-size: .62rem;
            font-weight: 1000;
            letter-spacing: .1em;
        }

        .target-content strong {
            font-size: .88rem;
            overflow-wrap: anywhere;
        }

        .target-content small {
            color: #aaa;
            font-size: .67rem;
        }

        .target-content small b {
            color: white;
        }

        .ind-moderation-actions {
            display: grid;
            gap: 11px;
        }

        .ind-moderation-actions form {
            margin: 0;
        }

        .ind-moderation-btn {
            display: flex;
            align-items: center;
            width: 100%;
            min-height: 76px;
            gap: 15px;
            padding: 14px 16px;
            border: 1px solid transparent;
            text-align: left;
            cursor: pointer;
            transition: .2s ease;
        }

        .moderation-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 43px;
            height: 43px;
            flex-shrink: 0;
            background: rgba(0, 0, 0, .12);
            font-size: 1.4rem;
        }

        .moderation-text {
            display: flex;
            flex-direction: column;
            gap: 5px;
            flex: 1;
            min-width: 0;
        }

        .moderation-text strong {
            font-size: .75rem;
            font-weight: 1000;
            letter-spacing: .04em;
        }

        .moderation-text small {
            font-size: .7rem;
            line-height: 1.4;
            opacity: .8;
        }

        .moderation-arrow {
            font-size: 1.2rem;
            transition: .2s ease;
        }

        .ind-moderation-btn:hover {
            transform: translateX(4px);
        }

        .ind-moderation-btn:hover .moderation-arrow {
            transform: translateX(4px);
        }

        .moderation-hide {
            background: #e9a23b;
            color: var(--ind-black);
            border-color: #e9a23b;
        }

        .moderation-hide:hover {
            background: #ffc15c;
        }

        .moderation-restore {
            background: #286b46;
            color: white;
            border-color: #39875d;
        }

        .moderation-restore:hover {
            background: #348557;
        }

        .moderation-delete {
            background: transparent;
            color: #ff7777;
            border-color: #9c3535;
        }

        .moderation-delete:hover {
            background: #a52d2d;
            color: white;
        }

        .ind-moderation-notice {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 15px;
            margin: 18px 0;
            background: #292929;
            border: 1px solid #555;
            color: #ddd;
            font-size: .8rem;
            line-height: 1.6;
        }

        .ind-moderation-notice i {
            color: #e9a23b;
            font-size: 1.2rem;
            flex-shrink: 0;
        }

        .ind-report-moderation-footer {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding-top: 20px;
            margin-top: 22px;
            border-top: 1px solid #414141;
            color: #aaa;
            font-size: .7rem;
            line-height: 1.6;
        }

        .ind-report-moderation-footer i {
            color: #e9a23b;
            flex-shrink: 0;
        }

        /* MEMBRES */

        .ind-report-person {
            display: flex;
            align-items: flex-start;
            gap: 13px;
            padding: 20px;
            border-bottom: 1px solid var(--ind-border);
        }

        .ind-report-person:last-child {
            border-bottom: 0;
        }

        .person-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            flex-shrink: 0;
            background: var(--ind-black);
            color: white;
            font-size: 1rem;
        }

        .person-info {
            display: flex;
            flex-direction: column;
            gap: 6px;
            min-width: 0;
        }

        .ind-report-label {
            color: var(--ind-muted);
            font-size: .6rem;
            font-weight: 1000;
            letter-spacing: .08em;
        }

        .person-info strong {
            font-size: .9rem;
            overflow-wrap: anywhere;
        }

        .person-info small {
            color: var(--ind-muted);
            font-size: .72rem;
            overflow-wrap: anywhere;
        }

        /* MÉTADONNÉES */

        .ind-report-metadata {
            padding: 10px 20px;
        }

        .ind-report-metadata div {
            display: flex;
            flex-direction: column;
            gap: 5px;
            padding: 14px 0;
            border-bottom: 1px solid var(--ind-border);
        }

        .ind-report-metadata div:last-child {
            border-bottom: 0;
        }

        .ind-report-metadata span {
            color: var(--ind-muted);
            font-size: .6rem;
            font-weight: 1000;
            letter-spacing: .09em;
        }

        .ind-report-metadata strong {
            font-size: .85rem;
            overflow-wrap: anywhere;
        }

        /* AVERTISSEMENT */

        .ind-report-warning {
            display: flex;
            align-items: flex-start;
            gap: 13px;
            padding: 19px;
            background: #f4d66e;
            border: 2px solid var(--ind-black);
            box-shadow: 5px 5px 0 var(--ind-black);
        }

        .ind-report-warning>i {
            font-size: 1.4rem;
            flex-shrink: 0;
        }

        .ind-report-warning strong {
            display: block;
            margin-bottom: 7px;
            font-size: .68rem;
            font-weight: 1000;
            letter-spacing: .08em;
        }

        .ind-report-warning p {
            margin: 0;
            font-size: .76rem;
            font-weight: 600;
            line-height: 1.6;
        }

        /* PIED DE PAGE */

        .ind-report-footer {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            flex-wrap: wrap;
            margin-top: 55px;
            padding-top: 18px;
            border-top: 2px solid var(--ind-black);
            color: var(--ind-muted);
            font-size: .65rem;
            font-weight: 1000;
            letter-spacing: .1em;
        }

        /* RESPONSIVE */

        @media (max-width: 991px) {
            .ind-report-heading {
                align-items: flex-start;
            }
        }

        @media (max-width: 576px) {

            .ind-report-detail .container {
                padding-left: 18px;
                padding-right: 18px;
            }

            .ind-report-heading {
                flex-direction: column;
                align-items: flex-start;
            }

            .ind-report-heading-status {
                align-items: flex-start;
            }

            .ind-report-nav {
                flex-direction: column;
                align-items: flex-start;
            }

            .ind-report-content,
            .ind-report-reason,
            .ind-report-action {
                padding: 19px;
            }

            .ind-report-moderation {
                padding: 19px;
                box-shadow: 5px 5px 0 var(--ind-red);
            }

            .ind-report-moderation-header h2 {
                font-size: 2rem;
            }

            .moderation-shield {
                width: 43px;
                height: 43px;
                font-size: 1.5rem;
            }

            .ind-moderation-btn {
                gap: 10px;
                padding: 12px 10px;
            }

            .moderation-icon {
                width: 36px;
                height: 36px;
                font-size: 1.15rem;
            }

            .moderation-text strong {
                font-size: .67rem;
            }

            .moderation-text small {
                font-size: .65rem;
            }

            .ind-report-footer {
                font-size: .58rem;
            }
        }
    </style>

</x-app-layout>
