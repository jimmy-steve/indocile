<x-app-layout>

    <x-slot name="header">
        <div class="cm-topbar">
            <div class="cm-topbar-brand">
                <span class="cm-status-dot"></span>
                INDOCILE / ADMINISTRATION
            </div>
            <span>QUARTIER GÉNÉRAL.</span>
        </div>
    </x-slot>

    <main class="ind-user-detail">

        <div class="container py-5">

            @if (session('success'))
                <div class="ind-user-flash flash-success">
                    <i class="bi bi-check-circle-fill"></i>
                    {{ session('success') }}
                </div>
            @endif

            <div class="ind-user-nav">
                <a href="{{ route('admin.users.index') }}">
                    <i class="bi bi-arrow-left"></i>
                    RETOUR AUX UTILISATEURS
                </a>

                <span>GESTION DES MEMBRES / COMPTE #{{ $user->id }}</span>
            </div>

            <header class="ind-user-detail-heading">

                <div>
                    <span class="ind-user-kicker">
                        QUARTIER GÉNÉRAL / DOSSIER MEMBRE #{{ $user->id }}
                    </span>

                    <h1>PROFIL MEMBRE<span>.</span></h1>

                    <p>
                        Informations du compte et accès à la plateforme INDOCILE.
                    </p>
                </div>

                <div class="ind-user-detail-status">

                    <span class="status-caption">ÉTAT DU COMPTE</span>

                    <span class="ind-user-status {{ $user->is_active ? 'status-active' : 'status-inactive' }}">
                        <span></span>
                        {{ $user->is_active ? 'ACTIF' : 'SUSPENDU' }}
                    </span>

                </div>

            </header>

            <div class="row g-4">

                {{-- COLONNE PRINCIPALE --}}
                <div class="col-lg-8">

                    {{-- IDENTITÉ --}}
                    <section class="ind-user-panel">

                        <div class="ind-user-panel-heading">
                            <span>01 / IDENTITÉ DU MEMBRE</span>
                            <i class="bi bi-person-badge"></i>
                        </div>

                        <div class="ind-user-profile">

                            <div class="ind-user-profile-avatar">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>

                            <div class="ind-user-profile-info">

                                <span>PROFIL UTILISATEUR</span>

                                <h2>{{ $user->name }}</h2>

                                <p>{{ $user->email }}</p>

                                <div class="ind-user-profile-tags">

                                    <span class="user-role-badge role-{{ $user->role?->slug ?? 'none' }}">
                                        <i class="bi bi-shield"></i>
                                        {{ $user->role?->name ?? 'Sans rôle' }}
                                    </span>

                                    <span
                                        class="ind-user-status {{ $user->is_active ? 'status-active' : 'status-inactive' }}">
                                        <span></span>
                                        {{ $user->is_active ? 'ACTIF' : 'SUSPENDU' }}
                                    </span>

                                </div>

                            </div>

                        </div>

                    </section>

                    {{-- INFORMATIONS --}}
                    <section class="ind-user-panel mt-4">

                        <div class="ind-user-panel-heading">
                            <span>02 / INFORMATIONS DU COMPTE</span>
                            <i class="bi bi-info-circle"></i>
                        </div>

                        <div class="ind-user-metadata">

                            <div>
                                <span>IDENTIFIANT</span>
                                <strong>#{{ $user->id }}</strong>
                            </div>

                            <div>
                                <span>NOM COMPLET</span>
                                <strong>{{ $user->name }}</strong>
                            </div>

                            <div>
                                <span>ADRESSE COURRIEL</span>
                                <strong>{{ $user->email }}</strong>
                            </div>

                            <div>
                                <span>RÔLE</span>
                                <strong>{{ $user->role?->name ?? 'Aucun rôle attribué' }}</strong>
                            </div>

                            <div>
                                <span>COURRIEL CONFIRMÉ</span>
                                <strong>
                                    {{ $user->email_verified_at ? 'OUI' : 'NON' }}
                                </strong>
                            </div>

                            <div>
                                <span>DATE D'INSCRIPTION</span>
                                <strong>{{ $user->created_at?->format('d/m/Y à H:i') }}</strong>
                            </div>

                            <div>
                                <span>DERNIÈRE MODIFICATION</span>
                                <strong>{{ $user->updated_at?->format('d/m/Y à H:i') }}</strong>
                            </div>

                        </div>

                    </section>

                    {{-- ACTIVITÉ ÉDITORIALE --}}
                    <section class="ind-user-panel mt-4">

                        <div class="ind-user-panel-heading">
                            <span>03 / CONTRIBUTIONS ÉDITORIALES</span>
                            <i class="bi bi-journal-text"></i>
                        </div>

                        <div class="ind-user-activity-grid">

                            <div>
                                <i class="bi bi-file-text"></i>
                                <span>ARTICLES</span>
                                <strong>{{ $user->articles_count ?? 0 }}</strong>
                            </div>

                            <div>
                                <i class="bi bi-clock-history"></i>
                                <span>RÉVISIONS</span>
                                <strong>{{ $user->article_revisions_count ?? 0 }}</strong>
                            </div>

                        </div>

                    </section>

                </div>

                {{-- COLONNE LATÉRALE --}}
                <div class="col-lg-4">

                    <section class="ind-user-side">

                        <div class="ind-user-panel-heading">
                            <span>04 / ADMINISTRATION</span>
                            <i class="bi bi-gear"></i>
                        </div>

                        <div class="ind-user-side-content">

                            <h3>GESTION DU COMPTE</h3>

                            <p>
                                Modifier les informations et les autorisations
                                attribuées à ce membre.
                            </p>

                            <a href="{{ route('admin.users.edit', $user) }}" class="ind-user-primary-action">
                                <i class="bi bi-pencil-square"></i>
                                MODIFIER LE COMPTE
                                <i class="bi bi-arrow-right"></i>
                            </a>

                            <a href="{{ route('admin.users.index') }}" class="ind-user-secondary-action">
                                <i class="bi bi-people"></i>
                                RETOUR AU RÉPERTOIRE
                            </a>

                        </div>

                    </section>

                    <div class="ind-user-warning mt-4">

                        <i class="bi bi-shield-exclamation"></i>

                        <div>
                            <strong>CONTRÔLE DES ACCÈS</strong>
                            <p>
                                Toute modification du rôle ou du statut
                                peut affecter les accès de ce membre.
                            </p>
                        </div>

                    </div>

                </div>

            </div>

            <footer class="ind-user-footer">
                <span>INDOCILE / DOSSIER MEMBRE</span>
                <span>LE WEB HORS DES RANGS.</span>
            </footer>

        </div>

    </main>

    <style>
        .ind-user-detail {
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

        .ind-user-detail * {
            box-sizing: border-box;
        }

        .ind-user-flash {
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

        .ind-user-nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 35px;
            font-size: .7rem;
            font-weight: 900;
            letter-spacing: .08em;
        }

        .ind-user-nav a {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            color: var(--ind-black);
            text-decoration: none;
        }

        .ind-user-nav a:hover {
            color: var(--ind-red);
        }

        .ind-user-nav span {
            color: var(--ind-muted);
        }

        .ind-user-detail-heading {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            gap: 25px;
            padding-bottom: 28px;
            margin-bottom: 32px;
            border-bottom: 5px solid var(--ind-black);
        }

        .ind-user-kicker {
            color: var(--ind-red);
            font-size: .7rem;
            font-weight: 1000;
            letter-spacing: .14em;
        }

        .ind-user-detail-heading h1 {
            margin: 14px 0;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: clamp(3rem, 7vw, 5.5rem);
            font-weight: 1000;
            line-height: .85;
            letter-spacing: -.06em;
        }

        .ind-user-detail-heading h1 span {
            color: var(--ind-red);
        }

        .ind-user-detail-heading p {
            margin: 15px 0 0;
            color: #625e56;
            font-size: .92rem;
        }

        .ind-user-detail-status {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 8px;
        }

        .status-caption {
            color: var(--ind-muted);
            font-size: .62rem;
            font-weight: 900;
            letter-spacing: .1em;
        }

        .ind-user-status {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 8px 10px;
            border: 1px solid var(--ind-black);
            font-size: .59rem;
            font-weight: 1000;
        }

        .ind-user-status>span {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
        }

        .status-active {
            background: #d9eadb;
            color: #27643b;
        }

        .status-inactive {
            background: #efb9b9;
            color: #9b2525;
        }

        .ind-user-panel,
        .ind-user-side {
            background: var(--ind-white);
            border: 2px solid var(--ind-black);
        }

        .ind-user-panel-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            padding: 16px 20px;
            background: var(--ind-black);
            color: white;
            font-size: .64rem;
            font-weight: 1000;
            letter-spacing: .09em;
        }

        .ind-user-panel-heading i {
            color: var(--ind-red);
            font-size: 1.1rem;
        }

        .ind-user-profile {
            display: flex;
            align-items: center;
            gap: 22px;
            padding: 25px;
        }

        .ind-user-profile-avatar {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 85px;
            height: 85px;
            flex-shrink: 0;
            background: var(--ind-black);
            color: white;
            border-bottom: 5px solid var(--ind-red);
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 3rem;
            font-weight: 1000;
        }

        .ind-user-profile-info>span {
            color: var(--ind-red);
            font-size: .6rem;
            font-weight: 1000;
            letter-spacing: .1em;
        }

        .ind-user-profile-info h2 {
            margin: 5px 0;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 2rem;
            font-weight: 1000;
        }

        .ind-user-profile-info p {
            margin: 0;
            color: var(--ind-muted);
            font-size: .8rem;
        }

        .ind-user-profile-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 13px;
        }

        .user-role-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 9px;
            background: #e8e3d5;
            border: 1px solid var(--ind-black);
            font-size: .61rem;
            font-weight: 1000;
        }

        .role-admin {
            background: #f2d4d4;
            border-color: var(--ind-red);
        }

        .role-editor {
            background: #f4e5b8;
        }

        .role-member {
            background: #e1dfd7;
        }

        .role-none {
            background: #efb9b9;
        }

        .ind-user-metadata {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0;
        }

        .ind-user-metadata>div {
            display: flex;
            flex-direction: column;
            gap: 7px;
            padding: 17px 20px;
            border-bottom: 1px solid var(--ind-border);
        }

        .ind-user-metadata>div:nth-child(odd) {
            border-right: 1px solid var(--ind-border);
        }

        .ind-user-metadata span {
            color: var(--ind-muted);
            font-size: .58rem;
            font-weight: 1000;
            letter-spacing: .07em;
        }

        .ind-user-metadata strong {
            font-size: .78rem;
            overflow-wrap: anywhere;
        }

        .ind-user-activity-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            padding: 20px;
        }

        .ind-user-activity-grid>div {
            display: flex;
            flex-direction: column;
            gap: 7px;
            padding: 18px;
            background: var(--ind-paper);
            border: 1px solid var(--ind-border);
        }

        .ind-user-activity-grid i {
            color: var(--ind-red);
            font-size: 1.2rem;
        }

        .ind-user-activity-grid span {
            color: var(--ind-muted);
            font-size: .57rem;
            font-weight: 1000;
        }

        .ind-user-activity-grid strong {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 2rem;
            line-height: 1;
        }

        .ind-user-side-content {
            padding: 22px;
        }

        .ind-user-side-content h3 {
            margin: 0 0 8px;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 1.5rem;
            font-weight: 1000;
        }

        .ind-user-side-content p {
            color: var(--ind-muted);
            font-size: .78rem;
            line-height: 1.6;
        }

        .ind-user-primary-action,
        .ind-user-secondary-action {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            width: 100%;
            padding: 13px;
            margin-top: 12px;
            border: 2px solid var(--ind-black);
            background: var(--ind-black);
            color: white;
            font-size: .63rem;
            font-weight: 1000;
            text-decoration: none;
            transition: .2s;
        }

        .ind-user-primary-action:hover {
            background: var(--ind-red);
            border-color: var(--ind-red);
            color: white;
        }

        .ind-user-secondary-action {
            justify-content: flex-start;
            background: transparent;
            color: var(--ind-black);
        }

        .ind-user-secondary-action:hover {
            background: var(--ind-black);
            color: white;
        }

        .ind-user-warning {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 17px;
            background: #f4e5b8;
            border: 2px solid var(--ind-black);
        }

        .ind-user-warning>i {
            color: var(--ind-red);
            font-size: 1.3rem;
        }

        .ind-user-warning strong {
            font-size: .67rem;
            font-weight: 1000;
        }

        .ind-user-warning p {
            margin: 6px 0 0;
            font-size: .72rem;
            line-height: 1.5;
        }

        .ind-user-footer {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 35px;
            padding-top: 15px;
            border-top: 2px solid var(--ind-black);
            color: var(--ind-muted);
            font-size: .62rem;
            font-weight: 1000;
            letter-spacing: .08em;
        }

        @media (max-width: 767px) {
            .ind-user-detail-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .ind-user-detail-status {
                align-items: flex-start;
            }

            .ind-user-profile {
                align-items: flex-start;
                flex-direction: column;
            }
        }

        @media (max-width: 480px) {
            .ind-user-metadata {
                grid-template-columns: 1fr;
            }

            .ind-user-metadata>div:nth-child(odd) {
                border-right: 0;
            }
        }
    </style>

</x-app-layout>
