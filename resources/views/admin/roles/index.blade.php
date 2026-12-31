<x-app-layout>

    <x-slot name="header">
        <div class="cm-topbar">
            <div class="cm-topbar-brand">
                <span class="cm-status-dot"></span>
                INDOCILE / GESTION DES ACCÈS
            </div>
            <span>STRUCTURE DU RÉSEAU</span>
        </div>
    </x-slot>

    <main class="cm-page py-5">
        <div class="container-fluid px-lg-5">

            {{-- INTRODUCTION --}}
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-5">
                <div>
                    <div class="cm-kicker mb-2">QUARTIER GÉNÉRAL / ADMINISTRATION</div>
                    <h1 class="cm-title mb-2">LES RÔLES<span>.</span></h1>
                    <p class="cm-intro mb-0">
                        Définir les niveaux d'accès et organiser les responsabilités sur INDOCILE.
                    </p>
                </div>

                <div class="cm-page-index">
                    <span>MODULE</span>
                    <strong>02 / ROLES</strong>
                </div>
            </div>

            {{-- MESSAGES --}}
            @if (session('success'))
                <div class="alert cm-alert cm-alert-success">
                    <i class="bi bi-check-circle me-2"></i>
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert cm-alert cm-alert-danger">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    {{ session('error') }}
                </div>
            @endif

            {{-- STATISTIQUES --}}
            <div class="row g-3 mb-5">

                <div class="col-md-6">
                    <div class="cm-stat-card">
                        <span class="cm-stat-label">RÔLES DISPONIBLES</span>
                        <strong>{{ $totalRoles }}</strong>
                        <span class="cm-stat-note">Niveaux d'accès configurés</span>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="cm-stat-card cm-stat-accent">
                        <span class="cm-stat-label">MEMBRES ASSOCIÉS</span>
                        <strong>{{ $totalUsers }}</strong>
                        <span class="cm-stat-note">Comptes répartis dans les rôles</span>
                    </div>
                </div>

            </div>

            {{-- RÔLES --}}
            <section class="cm-panel">

                <div class="cm-panel-heading">
                    <div>
                        <span class="cm-section-index">01 / ORGANISATION</span>
                        <h2>LES NIVEAUX D'ACCÈS</h2>
                    </div>
                    <i class="bi bi-shield-lock"></i>
                </div>

                @if ($roles->isEmpty())

                    <div class="cm-empty-state">
                        <i class="bi bi-shield-exclamation"></i>
                        <h3>AUCUN RÔLE DISPONIBLE</h3>
                        <p>Aucun rôle n'a été trouvé dans la base de données.</p>
                    </div>
                @else
                    <div class="row g-3">

                        @foreach ($roles as $role)
                            @php
                                $roleStyle = match ($role->slug) {
                                    'admin' => 'admin',
                                    'editor' => 'editor',
                                    'member' => 'member',
                                    default => 'default',
                                };

                                $roleIcon = match ($role->slug) {
                                    'admin' => 'bi-shield-fill-check',
                                    'editor' => 'bi-pencil-square',
                                    'member' => 'bi-person',
                                    default => 'bi-shield',
                                };
                            @endphp

                            <div class="col-lg-6 col-xl-4">
                                <article class="cm-role-card cm-role-{{ $roleStyle }}">

                                    <div class="cm-role-card-top">
                                        <div class="cm-role-icon">
                                            <i class="bi {{ $roleIcon }}"></i>
                                        </div>

                                        <span class="cm-role-slug">
                                            {{ $role->slug }}
                                        </span>
                                    </div>

                                    <h3>{{ $role->name }}</h3>

                                    <p class="cm-role-description">
                                        {{ $role->description ?: 'Aucune description définie pour ce rôle.' }}
                                    </p>

                                    <div class="cm-role-card-stats">
                                        <div>
                                            <strong>{{ $role->users_count }}</strong>
                                            <span>MEMBRES</span>
                                        </div>

                                        <div>
                                            <strong>{{ $role->active_users_count }}</strong>
                                            <span>ACTIFS</span>
                                        </div>
                                    </div>

                                    <div class="cm-role-card-footer">
                                        <span class="cm-role-type">
                                            @if ($role->slug === 'admin')
                                                ACCÈS ADMINISTRATION
                                            @elseif ($role->slug === 'editor')
                                                GESTION ÉDITORIALE
                                            @elseif ($role->slug === 'member')
                                                ESPACE MEMBRE
                                            @else
                                                RÔLE PERSONNALISÉ
                                            @endif
                                        </span>

                                        <a href="{{ route('admin.roles.edit', $role) }}" class="btn cm-action-btn"
                                            title="Modifier le rôle">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                    </div>

                                </article>
                            </div>
                        @endforeach

                    </div>

                    <div class="cm-pagination">
                        <span>
                            {{ $roles->firstItem() }} À {{ $roles->lastItem() }}
                            SUR {{ $roles->total() }} RÔLE(S)
                        </span>

                        {{ $roles->links() }}
                    </div>

                @endif

            </section>

            {{-- NOTE --}}
            <div class="cm-info-strip mt-4">
                <i class="bi bi-info-circle"></i>
                <p class="mb-0">
                    Les identifiants techniques des rôles sont protégés.
                    Ils servent notamment à contrôler les accès à l'administration
                    et aux fonctionnalités éditoriales.
                </p>
            </div>

            <div class="cm-footer-note mt-4">
                <span>INDOCILE / ADMINISTRATION</span>
                <span>LE WEB HORS DES RANGS.</span>
            </div>

        </div>
    </main>

    <style>
        .cm-page {
            background: #f1eee7;
            min-height: 100vh;
            color: #191919;
        }

        .cm-topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            font-size: .7rem;
            letter-spacing: .12em;
            font-weight: 800;
        }

        .cm-topbar-brand {
            display: flex;
            align-items: center;
            gap: .65rem;
        }

        .cm-status-dot {
            width: 9px;
            height: 9px;
            background: #d62d25;
            display: inline-block;
            border-radius: 50%;
        }

        .cm-kicker,
        .cm-section-index,
        .cm-stat-label {
            font-size: .68rem;
            font-weight: 900;
            letter-spacing: .14em;
        }

        .cm-title {
            font-size: clamp(2.5rem, 6vw, 5.5rem);
            line-height: .9;
            font-weight: 1000;
            letter-spacing: -.065em;
        }

        .cm-title span {
            color: #d62d25;
        }

        .cm-intro {
            color: #69645e;
            max-width: 620px;
        }

        .cm-page-index {
            border-left: 3px solid #d62d25;
            padding-left: 1rem;
            display: flex;
            flex-direction: column;
            font-size: .7rem;
        }

        .cm-page-index strong {
            font-size: 1rem;
        }

        .cm-stat-card {
            background: #fffdf8;
            border: 1px solid #ded9cf;
            padding: 1.4rem;
            min-height: 145px;
            display: flex;
            flex-direction: column;
        }

        .cm-stat-card strong {
            font-size: 2.8rem;
            line-height: 1.1;
            font-weight: 900;
            margin: .45rem 0;
        }

        .cm-stat-label {
            color: #777067;
        }

        .cm-stat-note {
            color: #827c73;
            font-size: .76rem;
        }

        .cm-stat-accent {
            background: #211f1d;
            color: #fffdf8;
            border-color: #211f1d;
        }

        .cm-stat-accent .cm-stat-label,
        .cm-stat-accent .cm-stat-note {
            color: #c8c1b7;
        }

        .cm-panel {
            background: #fffdf8;
            border: 1px solid #ded9cf;
            padding: clamp(1rem, 2.5vw, 2rem);
        }

        .cm-panel-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            border-bottom: 2px solid #211f1d;
            padding-bottom: 1rem;
            margin-bottom: 1.5rem;
        }

        .cm-panel-heading h2 {
            font-size: 1.25rem;
            font-weight: 1000;
            letter-spacing: -.03em;
            margin: .25rem 0 0;
        }

        .cm-panel-heading>i {
            font-size: 1.5rem;
            color: #d62d25;
        }

        .cm-role-card {
            height: 100%;
            padding: 1.4rem;
            border: 1px solid #ded9cf;
            background: #fffdf8;
            display: flex;
            flex-direction: column;
        }

        .cm-role-admin {
            border-top: 4px solid #d62d25;
        }

        .cm-role-editor {
            border-top: 4px solid #292929;
        }

        .cm-role-member {
            border-top: 4px solid #9a9184;
        }

        .cm-role-default {
            border-top: 4px solid #827c73;
        }

        .cm-role-card-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.2rem;
        }

        .cm-role-icon {
            width: 45px;
            height: 45px;
            display: grid;
            place-items: center;
            background: #211f1d;
            color: white;
            font-size: 1.2rem;
        }

        .cm-role-slug {
            background: #eee9df;
            padding: .4rem .6rem;
            font-size: .65rem;
            font-weight: 900;
            letter-spacing: .05em;
        }

        .cm-role-card h3 {
            font-size: 1.5rem;
            font-weight: 1000;
            margin-bottom: .5rem;
        }

        .cm-role-description {
            color: #777067;
            font-size: .82rem;
            line-height: 1.6;
            min-height: 52px;
            margin-bottom: 1.5rem;
        }

        .cm-role-card-stats {
            display: flex;
            gap: 2.5rem;
            border-top: 1px solid #e5dfd5;
            padding-top: 1rem;
            margin-top: auto;
        }

        .cm-role-card-stats div {
            display: flex;
            flex-direction: column;
        }

        .cm-role-card-stats strong {
            font-size: 1.6rem;
            font-weight: 1000;
            line-height: 1.2;
        }

        .cm-role-card-stats span {
            color: #827c73;
            font-size: .6rem;
            font-weight: 900;
            letter-spacing: .1em;
        }

        .cm-role-card-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: .5rem;
            border-top: 1px solid #e5dfd5;
            padding-top: 1rem;
            margin-top: 1rem;
        }

        .cm-role-type {
            color: #777067;
            font-size: .61rem;
            font-weight: 900;
            letter-spacing: .06em;
        }

        .cm-action-btn {
            border: 1px solid #d8d2c8;
            border-radius: 0;
            width: 36px;
            height: 36px;
            display: grid;
            place-items: center;
            color: #211f1d;
        }

        .cm-action-btn:hover {
            background: #d62d25;
            border-color: #d62d25;
            color: white;
        }

        .cm-pagination {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            padding-top: 1.5rem;
            font-size: .65rem;
            font-weight: 800;
            letter-spacing: .06em;
        }

        .cm-pagination .pagination {
            margin: 0;
        }

        .cm-pagination .page-link {
            color: #211f1d;
            border-radius: 0 !important;
        }

        .cm-pagination .active .page-link {
            background: #d62d25;
            border-color: #d62d25;
        }

        .cm-info-strip {
            display: flex;
            align-items: flex-start;
            gap: .8rem;
            padding: 1rem 1.2rem;
            background: #e9e4da;
            border-left: 3px solid #d62d25;
            color: #625d55;
            font-size: .78rem;
        }

        .cm-info-strip i {
            color: #d62d25;
            font-size: 1.1rem;
        }

        .cm-empty-state {
            text-align: center;
            padding: 3rem 1rem;
        }

        .cm-empty-state>i {
            font-size: 2.5rem;
            color: #d62d25;
        }

        .cm-empty-state h3 {
            font-size: 1.1rem;
            font-weight: 1000;
            margin-top: 1rem;
        }

        .cm-empty-state p {
            color: #827c73;
        }

        .cm-alert {
            border-radius: 0;
        }

        .cm-alert-success {
            background: #e6f1e9;
            border-color: #b8d4bf;
        }

        .cm-alert-danger {
            background: #f8e8e6;
            border-color: #e8bfbb;
        }

        .cm-footer-note {
            display: flex;
            justify-content: space-between;
            gap: 1rem;
            color: #827c73;
            font-size: .62rem;
            font-weight: 900;
            letter-spacing: .12em;
        }

        @media (max-width: 575px) {
            .cm-footer-note {
                flex-direction: column;
            }
        }
    </style>

</x-app-layout>
