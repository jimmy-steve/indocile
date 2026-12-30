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
        $reasonLabels = [
            'spam' => 'Pourriel / Spam',
            'harassment' => 'Harcèlement',
            'inappropriate' => 'Contenu inapproprié',
            'misinformation' => 'Désinformation',
            'other' => 'Autre motif',
        ];

        $statusLabels = [
            'pending' => 'À EXAMINER',
            'reviewed' => 'EXAMINÉ',
            'resolved' => 'RÉSOLU',
            'dismissed' => 'CLASSÉ SANS SUITE',
        ];

        $statusClasses = [
            'pending' => 'status-pending',
            'reviewed' => 'status-reviewed',
            'resolved' => 'status-resolved',
            'dismissed' => 'status-dismissed',
        ];
    @endphp

    <main class="ind-reports-page">

        <div class="container-fluid px-4 px-lg-5 py-5">

            {{-- MESSAGES --}}
            @if (session('success'))
                <div class="ind-reports-flash flash-success">
                    <i class="bi bi-check-circle-fill"></i>
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="ind-reports-flash flash-error">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    Vérifie les informations soumises.
                </div>
            @endif

            {{-- EN-TÊTE --}}
            <div class="ind-reports-topnav">
                <a href="{{ route('admin.community.index') }}">
                    <i class="bi bi-arrow-left"></i>
                    RETOUR À LA COMMUNAUTÉ
                </a>

                <span>ADMINISTRATION / MODÉRATION</span>
            </div>

            <header class="ind-reports-heading">

                <div>
                    <span class="ind-reports-kicker">
                        QUARTIER GÉNÉRAL / CENTRE DE CONTRÔLE
                    </span>

                    <h1>SIGNALEMENTS<span>.</span></h1>

                    <p>
                        Examiner les alertes. Vérifier les faits.
                        Préserver la communauté.
                    </p>
                </div>

                <div class="ind-reports-heading-side">
                    <span>TABLEAU DE MODÉRATION</span>
                    <strong>{{ $statistics['pending'] }}</strong>
                    <small>DOSSIERS EN ATTENTE</small>
                </div>

            </header>

            {{-- STATISTIQUES --}}
            <section class="ind-reports-stats">

                <div class="ind-report-stat">
                    <div class="stat-top">
                        <span>TOTAL DES DOSSIERS</span>
                        <i class="bi bi-flag"></i>
                    </div>
                    <strong>{{ $statistics['total'] }}</strong>
                    <small>Signalements enregistrés</small>
                </div>

                <div class="ind-report-stat stat-alert">
                    <div class="stat-top">
                        <span>À EXAMINER</span>
                        <i class="bi bi-hourglass-split"></i>
                    </div>
                    <strong>{{ $statistics['pending'] }}</strong>
                    <small>Demandent une intervention</small>
                </div>

                <div class="ind-report-stat stat-resolved">
                    <div class="stat-top">
                        <span>RÉSOLUS</span>
                        <i class="bi bi-check-circle"></i>
                    </div>
                    <strong>{{ $statistics['resolved'] }}</strong>
                    <small>Dossiers traités</small>
                </div>

                <div class="ind-report-stat stat-dismissed">
                    <div class="stat-top">
                        <span>CLASSÉS</span>
                        <i class="bi bi-archive"></i>
                    </div>
                    <strong>{{ $statistics['dismissed'] }}</strong>
                    <small>Sans intervention requise</small>
                </div>

            </section>

            {{-- FILE DES SIGNALEMENTS --}}
            <section class="ind-reports-board">

                <div class="ind-reports-board-header">

                    <div>
                        <span class="ind-reports-kicker">
                            CENTRE DE MODÉRATION
                        </span>

                        <h2>FILE DES SIGNALEMENTS<span>.</span></h2>

                        <p>
                            Consulte et traite les signalements soumis par les membres.
                        </p>
                    </div>

                    <div class="ind-reports-count">
                        <strong>{{ $reports->total() }}</strong>
                        <span>DOSSIERS</span>
                    </div>

                </div>

                {{-- FILTRES --}}
                <form method="GET" action="{{ route('admin.reports.index') }}" class="ind-reports-filters">

                    <div class="filter-field">
                        <label for="status">ÉTAT DU DOSSIER</label>

                        <select name="status" id="status" class="form-select">
                            <option value="">Tous les statuts</option>
                            <option value="pending" @selected(request('status') === 'pending')>
                                À examiner
                            </option>
                            <option value="reviewed" @selected(request('status') === 'reviewed')>
                                Examinés
                            </option>
                            <option value="resolved" @selected(request('status') === 'resolved')>
                                Résolus
                            </option>
                            <option value="dismissed" @selected(request('status') === 'dismissed')>
                                Classés sans suite
                            </option>
                        </select>
                    </div>

                    <div class="filter-field">
                        <label for="reason">MOTIF DU SIGNALEMENT</label>

                        <select name="reason" id="reason" class="form-select">
                            <option value="">Tous les motifs</option>
                            <option value="spam" @selected(request('reason') === 'spam')>
                                Pourriel / Spam
                            </option>
                            <option value="harassment" @selected(request('reason') === 'harassment')>
                                Harcèlement
                            </option>
                            <option value="inappropriate" @selected(request('reason') === 'inappropriate')>
                                Contenu inapproprié
                            </option>
                            <option value="misinformation" @selected(request('reason') === 'misinformation')>
                                Désinformation
                            </option>
                            <option value="other" @selected(request('reason') === 'other')>
                                Autre motif
                            </option>
                        </select>
                    </div>

                    <div class="filter-actions">
                        <button type="submit" class="ind-filter-submit">
                            <i class="bi bi-funnel"></i>
                            FILTRER
                        </button>

                        <a href="{{ route('admin.reports.index') }}" class="ind-filter-reset"
                            title="Réinitialiser les filtres">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    </div>

                </form>

                {{-- LISTE --}}
                <div class="ind-reports-list">

                    @forelse ($reports as $report)

                        @php
                            $isComment = $report->comment !== null;
                            $commentDeleted = $isComment && $report->comment->trashed();

                            $reportedContent = $report->post
                                ? ($report->post->title ?:
                                $report->post->body)
                                : $report->comment?->body ?? 'Contenu indisponible';

                            $relatedPost = $report->post ?? $report->comment?->post;

                            $contentAuthor = $report->post?->user ?? $report->comment?->user;
                        @endphp

                        <article class="ind-report-row">

                            {{-- NUMÉRO --}}
                            <div class="report-number">
                                <span>DOSSIER</span>
                                <strong>#{{ $report->id }}</strong>
                            </div>

                            {{-- CONTENU --}}
                            <div class="report-content">

                                <div class="report-content-meta">

                                    <span class="report-type {{ $isComment ? 'type-comment' : 'type-post' }}">
                                        <i class="bi {{ $isComment ? 'bi-chat-left-text' : 'bi-file-text' }}"></i>
                                        {{ $isComment ? 'COMMENTAIRE' : 'PUBLICATION' }}
                                    </span>

                                    @if ($commentDeleted)
                                        <span class="report-deleted">
                                            <i class="bi bi-trash3"></i>
                                            SUPPRIMÉ
                                        </span>
                                    @endif

                                    @if ($relatedPost?->room)
                                        <span class="report-room">
                                            {{ $relatedPost->room->name }}
                                        </span>
                                    @endif

                                </div>

                                <h3>
                                    @if ($report->post)
                                        {{ $report->post->title ?: 'Publication sans titre' }}
                                    @elseif ($report->comment)
                                        {{ \Illuminate\Support\Str::limit($report->comment->body, 120) }}
                                    @else
                                        Contenu indisponible
                                    @endif
                                </h3>

                                @if ($report->post)
                                    <p>
                                        {{ \Illuminate\Support\Str::limit($report->post->body, 150) }}
                                    </p>
                                @elseif ($report->comment)
                                    <p>
                                        Commentaire de
                                        {{ $contentAuthor?->name ?? 'Membre indisponible' }}.
                                    </p>
                                @else
                                    <p>Le contenu original n'est plus accessible.</p>
                                @endif

                                @if ($relatedPost)
                                    <a href="{{ route('communaute.posts.show', $relatedPost) }}{{ $isComment ? '#comment-' . $report->comment->id : '' }}"
                                        target="_blank" rel="noopener noreferrer" class="report-public-link">
                                        <i class="bi bi-box-arrow-up-right"></i>
                                        VOIR LE CONTENU
                                    </a>
                                @endif

                            </div>

                            {{-- SIGNALEUR --}}
                            <div class="report-member">
                                <span class="report-column-label">SIGNALÉ PAR</span>

                                <strong>
                                    {{ $report->user?->name ?? 'Compte supprimé' }}
                                </strong>

                                <small>
                                    {{ $report->user?->email ?? 'Membre indisponible' }}
                                </small>
                            </div>

                            {{-- MOTIF --}}
                            <div class="report-reason">
                                <span class="report-column-label">MOTIF</span>

                                <strong>
                                    {{ $reasonLabels[$report->reason] ?? $report->reason }}
                                </strong>

                                @if ($report->details)
                                    <div class="report-details">
                                        <i class="bi bi-chat-quote"></i>
                                        {{ \Illuminate\Support\Str::limit($report->details, 100) }}
                                    </div>
                                @endif
                            </div>

                            {{-- DATE --}}
                            <div class="report-date">
                                <span class="report-column-label">DATE</span>

                                <strong>
                                    {{ $report->created_at?->format('d/m/Y') }}
                                </strong>

                                <small>
                                    {{ $report->created_at?->format('H:i') }}
                                </small>
                            </div>

                            {{-- STATUT --}}
                            <div class="report-status-column">
                                <span class="report-column-label">ÉTAT</span>

                                <span class="ind-report-status {{ $statusClasses[$report->status] ?? '' }}">
                                    <span></span>
                                    {{ $statusLabels[$report->status] ?? strtoupper($report->status) }}
                                </span>
                            </div>

                            {{-- ACTIONS --}}
                            <div class="report-actions">

                                <a href="{{ route('admin.reports.show', $report) }}" class="report-open-btn">
                                    <i class="bi bi-eye"></i>
                                    OUVRIR LE DOSSIER
                                </a>

                                <form method="POST" action="{{ route('admin.reports.update', $report) }}"
                                    class="report-quick-form">

                                    @csrf
                                    @method('PATCH')

                                    <select name="status" class="form-select form-select-sm">
                                        @foreach ($statusLabels as $value => $label)
                                            <option value="{{ $value }}" @selected($report->status === $value)>
                                                {{ $label }}
                                            </option>
                                        @endforeach
                                    </select>

                                    <button type="submit" class="report-save-btn" title="Enregistrer le statut">
                                        <i class="bi bi-check-lg"></i>
                                    </button>

                                </form>

                                @if ($report->reviewer)
                                    <small class="report-reviewer">
                                        <i class="bi bi-person-check"></i>
                                        Traité par {{ $report->reviewer->name }}
                                    </small>
                                @endif

                            </div>

                        </article>

                    @empty

                        <div class="ind-reports-empty">
                            <i class="bi bi-shield-check"></i>
                            <h3>AUCUN SIGNALEMENT</h3>
                            <p>
                                Aucun dossier ne correspond aux filtres sélectionnés.
                            </p>

                            @if (request()->hasAny(['status', 'reason']))
                                <a href="{{ route('admin.reports.index') }}">
                                    RÉINITIALISER LES FILTRES
                                </a>
                            @endif
                        </div>

                    @endforelse

                </div>

                {{-- PAGINATION --}}
                @if ($reports->hasPages())
                    <div class="ind-reports-pagination">
                        <div>
                            AFFICHAGE DE
                            <strong>{{ $reports->firstItem() }}</strong>
                            À
                            <strong>{{ $reports->lastItem() }}</strong>
                            SUR
                            <strong>{{ $reports->total() }}</strong>
                        </div>

                        {{ $reports->links() }}
                    </div>
                @endif

            </section>

            {{-- PIED DE PAGE --}}
            <footer class="ind-reports-footer">
                <span>INDOCILE / CENTRE DE MODÉRATION</span>
                <span>LE WEB HORS DES RANGS.</span>
            </footer>

        </div>

    </main>

    <style>
        .ind-reports-page {
            --ind-black: #171717;
            --ind-red: #d92727;
            --ind-paper: #e8e3d5;
            --ind-white: #f5f2e9;
            --ind-muted: #777268;
            --ind-border: #d5d0c4;

            min-height: 80vh;
            padding-bottom: 30px;
            background: var(--ind-paper);
            color: var(--ind-black);
        }

        .ind-reports-page * {
            box-sizing: border-box;
        }

        /* MESSAGES */

        .ind-reports-flash {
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

        .ind-reports-topnav {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 35px;
            font-size: .68rem;
            font-weight: 1000;
            letter-spacing: .09em;
        }

        .ind-reports-topnav a {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            color: var(--ind-black);
            text-decoration: none;
            transition: .2s;
        }

        .ind-reports-topnav a:hover {
            color: var(--ind-red);
            transform: translateX(-3px);
        }

        .ind-reports-topnav>span {
            color: var(--ind-muted);
        }

        /* EN-TÊTE */

        .ind-reports-heading {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            gap: 25px;
            padding-bottom: 30px;
            margin-bottom: 30px;
            border-bottom: 5px solid var(--ind-black);
        }

        .ind-reports-kicker {
            display: block;
            color: var(--ind-red);
            font-size: .67rem;
            font-weight: 1000;
            letter-spacing: .13em;
        }

        .ind-reports-heading h1 {
            margin: 13px 0;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: clamp(3.5rem, 8vw, 6rem);
            font-weight: 1000;
            line-height: .85;
            letter-spacing: -.06em;
        }

        .ind-reports-heading h1 span,
        .ind-reports-board-header h2 span {
            color: var(--ind-red);
        }

        .ind-reports-heading p {
            margin: 15px 0 0;
            color: #625e56;
            font-size: .92rem;
        }

        .ind-reports-heading-side {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            padding: 15px 20px;
            background: var(--ind-black);
            color: var(--ind-white);
            border-bottom: 4px solid var(--ind-red);
        }

        .ind-reports-heading-side span,
        .ind-reports-heading-side small {
            color: #aaa;
            font-size: .59rem;
            font-weight: 900;
            letter-spacing: .1em;
        }

        .ind-reports-heading-side strong {
            color: #f4d66e;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 2.8rem;
            line-height: 1.1;
        }

        /* STATISTIQUES */

        .ind-reports-stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 15px;
            margin-bottom: 35px;
        }

        .ind-report-stat {
            min-height: 135px;
            padding: 19px;
            background: var(--ind-black);
            color: var(--ind-white);
            border-bottom: 4px solid var(--ind-red);
        }

        .stat-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .stat-top span {
            color: #aaa;
            font-size: .63rem;
            font-weight: 900;
            letter-spacing: .08em;
        }

        .stat-top i {
            color: var(--ind-red);
            font-size: 1.2rem;
        }

        .ind-report-stat>strong {
            display: block;
            margin-top: 12px;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 2.6rem;
            font-weight: 1000;
            line-height: 1;
        }

        .ind-report-stat>small {
            display: block;
            margin-top: 7px;
            color: #aaa;
            font-size: .68rem;
        }

        .ind-report-stat.stat-alert {
            border-color: #e9a23b;
        }

        .stat-alert .stat-top i {
            color: #e9a23b;
        }

        .ind-report-stat.stat-resolved {
            border-color: #65ad7d;
        }

        .stat-resolved .stat-top i {
            color: #65ad7d;
        }

        .ind-report-stat.stat-dismissed {
            border-color: #8b8982;
        }

        .stat-dismissed .stat-top i {
            color: #aaa;
        }

        /* TABLEAU */

        .ind-reports-board {
            background: var(--ind-white);
            border: 2px solid var(--ind-black);
            box-shadow: 6px 6px 0 var(--ind-black);
        }

        .ind-reports-board-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            padding: 25px;
            border-bottom: 2px solid var(--ind-black);
        }

        .ind-reports-board-header h2 {
            margin: 7px 0;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 2rem;
            font-weight: 1000;
        }

        .ind-reports-board-header p {
            margin: 0;
            color: var(--ind-muted);
            font-size: .82rem;
        }

        .ind-reports-count {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            width: 75px;
            height: 75px;
            flex-shrink: 0;
            background: var(--ind-black);
            color: white;
        }

        .ind-reports-count strong {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 1.8rem;
            line-height: 1;
        }

        .ind-reports-count span {
            margin-top: 5px;
            color: #aaa;
            font-size: .55rem;
            font-weight: 900;
        }

        /* FILTRES */

        .ind-reports-filters {
            display: grid;
            grid-template-columns: 1fr 1fr auto;
            align-items: end;
            gap: 15px;
            padding: 20px 25px;
            background: #e8e3d5;
            border-bottom: 1px solid var(--ind-border);
        }

        .filter-field label {
            display: block;
            margin-bottom: 7px;
            font-size: .62rem;
            font-weight: 1000;
            letter-spacing: .08em;
        }

        .filter-field .form-select {
            min-height: 43px;
            border: 1px solid var(--ind-black);
            border-radius: 0;
            background-color: white;
            font-size: .8rem;
            box-shadow: none;
        }

        .filter-field .form-select:focus {
            border-color: var(--ind-red);
            box-shadow: 0 0 0 3px rgba(217, 39, 39, .12);
        }

        .filter-actions {
            display: flex;
            gap: 7px;
        }

        .ind-filter-submit,
        .ind-filter-reset {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 43px;
            padding: 10px 15px;
            border: 2px solid var(--ind-black);
            background: var(--ind-black);
            color: white;
            font-size: .66rem;
            font-weight: 1000;
            text-decoration: none;
            cursor: pointer;
            transition: .2s;
        }

        .ind-filter-submit:hover {
            background: var(--ind-red);
            border-color: var(--ind-red);
        }

        .ind-filter-reset {
            width: 43px;
            padding: 0;
            background: transparent;
            color: var(--ind-black);
            font-size: 1rem;
        }

        .ind-filter-reset:hover {
            background: var(--ind-black);
            color: white;
        }

        /* LIGNES DE SIGNALEMENT */

        .ind-report-row {
            display: grid;
            grid-template-columns: 75px minmax(220px, 1.7fr) minmax(130px, .8fr) minmax(135px, .9fr) 90px 145px minmax(170px, .9fr);
            gap: 17px;
            align-items: start;
            padding: 23px 25px;
            border-bottom: 1px solid var(--ind-border);
            transition: background .2s;
        }

        .ind-report-row:hover {
            background: #fffdf6;
        }

        .report-number {
            display: flex;
            flex-direction: column;
            gap: 4px;
            padding-top: 3px;
        }

        .report-number span,
        .report-column-label {
            color: var(--ind-muted);
            font-size: .56rem;
            font-weight: 1000;
            letter-spacing: .08em;
        }

        .report-number strong {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 1.65rem;
            font-weight: 1000;
        }

        .report-content {
            min-width: 0;
        }

        .report-content-meta {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 7px;
            margin-bottom: 10px;
        }

        .report-type,
        .report-deleted,
        .report-room {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 5px 7px;
            font-size: .56rem;
            font-weight: 1000;
            letter-spacing: .04em;
        }

        .type-post {
            background: var(--ind-red);
            color: white;
        }

        .type-comment {
            background: #e9c46a;
            color: var(--ind-black);
        }

        .report-deleted {
            background: #292929;
            color: white;
        }

        .report-room {
            background: #e8e3d5;
            color: var(--ind-black);
        }

        .report-content h3 {
            margin: 0 0 6px;
            font-size: .92rem;
            font-weight: 900;
            line-height: 1.35;
            overflow-wrap: anywhere;
        }

        .report-content p {
            margin: 0;
            color: var(--ind-muted);
            font-size: .73rem;
            line-height: 1.5;
            overflow-wrap: anywhere;
        }

        .report-public-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-top: 10px;
            color: var(--ind-red);
            font-size: .61rem;
            font-weight: 1000;
            text-decoration: none;
        }

        .report-public-link:hover {
            color: var(--ind-black);
        }

        .report-member,
        .report-reason,
        .report-date,
        .report-status-column {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 7px;
            min-width: 0;
            padding-top: 3px;
        }

        .report-member strong,
        .report-reason strong,
        .report-date strong {
            font-size: .75rem;
            line-height: 1.4;
            overflow-wrap: anywhere;
        }

        .report-member small,
        .report-date small {
            color: var(--ind-muted);
            font-size: .67rem;
            overflow-wrap: anywhere;
        }

        .report-details {
            display: flex;
            align-items: flex-start;
            gap: 6px;
            margin-top: 3px;
            color: var(--ind-muted);
            font-size: .66rem;
            line-height: 1.45;
            overflow-wrap: anywhere;
        }

        .report-details i {
            color: var(--ind-red);
            flex-shrink: 0;
        }

        .ind-report-status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 8px;
            border: 1px solid var(--ind-black);
            font-size: .55rem;
            font-weight: 1000;
            line-height: 1.3;
        }

        .ind-report-status>span {
            width: 6px;
            height: 6px;
            flex-shrink: 0;
            border-radius: 50%;
            background: currentColor;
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

        /* ACTIONS */

        .report-actions {
            display: flex;
            flex-direction: column;
            gap: 9px;
            min-width: 0;
        }

        .report-open-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 38px;
            padding: 8px;
            background: var(--ind-red);
            color: white;
            font-size: .61rem;
            font-weight: 1000;
            text-align: center;
            text-decoration: none;
            transition: .2s;
        }

        .report-open-btn:hover {
            background: var(--ind-black);
            color: white;
        }

        .report-quick-form {
            display: flex;
            gap: 5px;
            min-width: 0;
        }

        .report-quick-form .form-select {
            min-width: 0;
            min-height: 34px;
            border: 1px solid var(--ind-border);
            border-radius: 0;
            font-size: .63rem;
            box-shadow: none;
        }

        .report-save-btn {
            width: 35px;
            flex-shrink: 0;
            border: 0;
            background: var(--ind-black);
            color: white;
            cursor: pointer;
            transition: .2s;
        }

        .report-save-btn:hover {
            background: var(--ind-red);
        }

        .report-reviewer {
            color: var(--ind-muted);
            font-size: .63rem;
            line-height: 1.4;
        }

        .report-reviewer i {
            color: #286b46;
        }

        /* AUCUN RÉSULTAT */

        .ind-reports-empty {
            padding: 65px 20px;
            text-align: center;
        }

        .ind-reports-empty>i {
            color: var(--ind-red);
            font-size: 3rem;
        }

        .ind-reports-empty h3 {
            margin: 15px 0 7px;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 1.7rem;
            font-weight: 1000;
        }

        .ind-reports-empty p {
            color: var(--ind-muted);
            font-size: .85rem;
        }

        .ind-reports-empty a {
            display: inline-block;
            margin-top: 10px;
            padding: 11px 15px;
            background: var(--ind-black);
            color: white;
            font-size: .65rem;
            font-weight: 1000;
            text-decoration: none;
        }

        /* PAGINATION */

        .ind-reports-pagination {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
            padding: 20px 25px;
            background: #e8e3d5;
        }

        .ind-reports-pagination>div {
            color: var(--ind-muted);
            font-size: .65rem;
            font-weight: 800;
        }

        .ind-reports-pagination>div strong {
            color: var(--ind-black);
        }

        .ind-reports-pagination nav {
            margin-left: auto;
        }

        .ind-reports-pagination nav p {
            margin: 0;
        }

        /* PIED DE PAGE */

        .ind-reports-footer {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
            margin-top: 45px;
            padding-top: 17px;
            border-top: 2px solid var(--ind-black);
            color: var(--ind-muted);
            font-size: .62rem;
            font-weight: 1000;
            letter-spacing: .1em;
        }

        /* RESPONSIVE */

        @media (max-width: 1500px) {
            .ind-report-row {
                grid-template-columns: 65px minmax(200px, 1.5fr) minmax(110px, .8fr) minmax(120px, .9fr) 80px 130px minmax(155px, .9fr);
                gap: 12px;
            }
        }

        @media (max-width: 1199px) {
            .ind-report-row {
                grid-template-columns: 65px minmax(220px, 1fr) minmax(130px, .7fr) minmax(130px, .8fr);
            }

            .report-date,
            .report-status-column,
            .report-actions {
                grid-column: auto;
            }
        }

        @media (max-width: 767px) {
            .ind-reports-heading {
                flex-direction: column;
                align-items: flex-start;
            }

            .ind-reports-heading-side {
                align-items: flex-start;
                width: 100%;
            }

            .ind-reports-stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .ind-reports-filters {
                grid-template-columns: 1fr;
                padding: 18px;
            }

            .filter-actions {
                width: 100%;
            }

            .ind-filter-submit {
                flex: 1;
            }

            .ind-report-row {
                grid-template-columns: 55px minmax(0, 1fr);
                gap: 13px;
                padding: 19px;
            }

            .report-number {
                grid-row: span 2;
            }

            .report-member,
            .report-reason,
            .report-date,
            .report-status-column,
            .report-actions {
                grid-column: 2;
            }

            .report-member,
            .report-reason,
            .report-date,
            .report-status-column {
                padding-top: 10px;
                border-top: 1px solid var(--ind-border);
            }

            .report-actions {
                padding-top: 10px;
                border-top: 1px solid var(--ind-border);
            }

            .ind-reports-board-header {
                padding: 19px;
            }

            .ind-reports-board-header h2 {
                font-size: 1.55rem;
            }

            .ind-reports-pagination {
                padding: 17px;
            }
        }

        @media (max-width: 420px) {
            .ind-reports-page .container-fluid {
                padding-left: 14px;
                padding-right: 14px;
            }

            .ind-reports-stats {
                gap: 9px;
            }

            .ind-report-stat {
                padding: 13px;
                min-height: 115px;
            }

            .stat-top span {
                font-size: .55rem;
            }

            .ind-reports-heading h1 {
                font-size: 3.3rem;
            }
        }
    </style>

</x-app-layout>
