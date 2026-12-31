<x-app-layout>

    <x-slot name="header">
        <div class="cm-topbar">
            <div class="cm-topbar-brand">
                <span class="cm-status-dot"></span>
                INDOCILE / GESTION DES MEMBRES
            </div>
            <span>LE RÉSEAU, C'EST DU MONDE.</span>
        </div>
    </x-slot>

    <main class="cm-page py-5">

        <div class="container-fluid px-lg-5">

            {{-- INTRODUCTION --}}
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-5">
                <div>
                    <div class="cm-kicker mb-2">QUARTIER GÉNÉRAL / ADMINISTRATION</div>
                    <h1 class="cm-title mb-2">LES UTILISATEURS<span>.</span></h1>
                    <p class="cm-intro mb-0">
                        Gérer les membres, les accès et les comptes du réseau INDOCILE.
                    </p>
                </div>

                <div class="cm-page-index">
                    <span>MODULE</span>
                    <strong>01 / USERS</strong>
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

                <div class="col-6 col-xl-3">
                    <div class="cm-stat-card">
                        <span class="cm-stat-label">COMPTES</span>
                        <strong>{{ $totalUsers }}</strong>
                        <span class="cm-stat-note">Total des utilisateurs</span>
                    </div>
                </div>

                <div class="col-6 col-xl-3">
                    <div class="cm-stat-card">
                        <span class="cm-stat-label">ACTIFS</span>
                        <strong>{{ $activeUsers }}</strong>
                        <span class="cm-stat-note">Comptes disponibles</span>
                    </div>
                </div>

                <div class="col-6 col-xl-3">
                    <div class="cm-stat-card">
                        <span class="cm-stat-label">INACTIFS</span>
                        <strong>{{ $inactiveUsers }}</strong>
                        <span class="cm-stat-note">Comptes suspendus</span>
                    </div>
                </div>

                <div class="col-6 col-xl-3">
                    <div class="cm-stat-card cm-stat-accent">
                        <span class="cm-stat-label">ADMINISTRATEURS</span>
                        <strong>{{ $adminUsers }}</strong>
                        <span class="cm-stat-note">Accès administration</span>
                    </div>
                </div>

            </div>

            {{-- FILTRES --}}
            <section class="cm-panel mb-4">

                <div class="cm-panel-heading">
                    <div>
                        <span class="cm-section-index">01 / RECHERCHE</span>
                        <h2>FILTRER LE RÉSEAU</h2>
                    </div>
                    <i class="bi bi-funnel"></i>
                </div>

                <form method="GET" action="{{ route('admin.users.index') }}">
                    <div class="row g-3">

                        <div class="col-lg-5">
                            <label for="search" class="cm-form-label">RECHERCHER</label>
                            <input type="text" id="search" name="search" class="form-control cm-input"
                                value="{{ request('search') }}" placeholder="Nom ou adresse courriel...">
                        </div>

                        <div class="col-md-4 col-lg-3">
                            <label for="role" class="cm-form-label">RÔLE</label>
                            <select id="role" name="role" class="form-select cm-input">
                                <option value="">Tous les rôles</option>
                                @foreach ($roles as $role)
                                    <option value="{{ $role->slug }}" @selected(request('role') === $role->slug)>
                                        {{ $role->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4 col-lg-2">
                            <label for="status" class="cm-form-label">STATUT</label>
                            <select id="status" name="status" class="form-select cm-input">
                                <option value="">Tous</option>
                                <option value="active" @selected(request('status') === 'active')>
                                    Actifs
                                </option>
                                <option value="inactive" @selected(request('status') === 'inactive')>
                                    Inactifs
                                </option>
                            </select>
                        </div>

                        <div class="col-md-4 col-lg-2 d-flex align-items-end gap-2">
                            <button type="submit" class="btn cm-btn-primary flex-grow-1">
                                <i class="bi bi-search me-1"></i> FILTRER
                            </button>
                            <a href="{{ route('admin.users.index') }}" class="btn cm-btn-ghost" title="Réinitialiser">
                                <i class="bi bi-arrow-counterclockwise"></i>
                            </a>
                        </div>

                    </div>
                </form>

            </section>

            {{-- LISTE --}}
            <section class="cm-panel">

                <div class="cm-panel-heading">
                    <div>
                        <span class="cm-section-index">02 / RÉPERTOIRE</span>
                        <h2>LES COMPTES DU RÉSEAU</h2>
                    </div>
                    <span class="cm-count">{{ $users->total() }} MEMBRE(S)</span>
                </div>

                @if ($users->isEmpty())

                    <div class="cm-empty-state">
                        <i class="bi bi-people"></i>
                        <h3>AUCUN UTILISATEUR TROUVÉ</h3>
                        <p>Aucun compte ne correspond aux critères sélectionnés.</p>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table cm-table align-middle mb-0">

                            <thead>
                                <tr>
                                    <th>UTILISATEUR</th>
                                    <th>RÔLE</th>
                                    <th>ACTIVITÉ</th>
                                    <th>STATUT</th>
                                    <th>INSCRIPTION</th>
                                    <th class="text-end">ACTIONS</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($users as $user)
                                    <tr>
                                        <td>
                                            <div class="cm-user-cell">
                                                <div class="cm-avatar">
                                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                                </div>
                                                <div>
                                                    <strong>{{ $user->name }}</strong>
                                                    <small>{{ $user->email }}</small>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <span class="cm-role-tag">
                                                {{ $user->role?->name ?? 'Sans rôle' }}
                                            </span>
                                        </td>

                                        <td>
                                            <div class="cm-activity-counts">
                                                <span title="Articles">
                                                    <i class="bi bi-file-text"></i>
                                                    {{ $user->articles_count }}
                                                </span>
                                                <span title="Publications communautaires">
                                                    <i class="bi bi-chat-square-text"></i>
                                                    {{ $user->community_posts_count }}
                                                </span>
                                            </div>
                                        </td>

                                        <td>
                                            @if ($user->is_active)
                                                <span class="cm-status cm-status-active">
                                                    <span></span> ACTIF
                                                </span>
                                            @else
                                                <span class="cm-status cm-status-inactive">
                                                    <span></span> INACTIF
                                                </span>
                                            @endif
                                        </td>

                                        <td>
                                            <span class="cm-date">
                                                {{ $user->created_at?->format('d/m/Y') }}
                                            </span>
                                        </td>

                                        <td>
                                            <div class="d-flex justify-content-end gap-2">

                                                <a href="{{ route('admin.users.edit', $user) }}"
                                                    class="btn cm-action-btn" title="Modifier">
                                                    <i class="bi bi-pencil-square"></i>
                                                </a>

                                                <form method="POST" action="{{ route('admin.users.status', $user) }}"
                                                    onsubmit="return confirm('Confirmer le changement de statut de ce compte ?');">
                                                    @csrf
                                                    @method('PATCH')

                                                    <button type="submit"
                                                        class="btn cm-action-btn {{ $user->is_active ? 'cm-action-danger' : 'cm-action-success' }}"
                                                        title="{{ $user->is_active ? 'Désactiver' : 'Activer' }}">
                                                        <i
                                                            class="bi {{ $user->is_active ? 'bi-person-dash' : 'bi-person-check' }}"></i>
                                                    </button>
                                                </form>

                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>

                        </table>
                    </div>

                    <div class="cm-pagination">
                        <span>
                            AFFICHAGE DE {{ $users->firstItem() }} À {{ $users->lastItem() }}
                            SUR {{ $users->total() }}
                        </span>

                        {{ $users->links() }}
                    </div>

                @endif

            </section>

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
        .cm-stat-label,
        .cm-form-label {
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
            padding: 1.3rem;
            min-height: 145px;
            display: flex;
            flex-direction: column;
        }

        .cm-stat-card strong {
            font-size: 2.6rem;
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

        .cm-count {
            background: #211f1d;
            color: white;
            padding: .45rem .7rem;
            font-size: .65rem;
            font-weight: 800;
            letter-spacing: .08em;
        }

        .cm-form-label {
            display: block;
            margin-bottom: .5rem;
        }

        .cm-input {
            border: 1px solid #d6d0c5;
            border-radius: 0;
            min-height: 43px;
            background: #fff;
        }

        .cm-input:focus {
            border-color: #d62d25;
            box-shadow: 0 0 0 .15rem #d62d2525;
        }

        .cm-btn-primary {
            background: #d62d25;
            color: white;
            border: 1px solid #d62d25;
            border-radius: 0;
            font-size: .7rem;
            font-weight: 900;
            letter-spacing: .07em;
        }

        .cm-btn-primary:hover {
            background: #a91e19;
            color: white;
        }

        .cm-btn-ghost {
            border: 1px solid #cfc8bc;
            border-radius: 0;
            color: #211f1d;
        }

        .cm-table {
            --bs-table-bg: transparent;
        }

        .cm-table th {
            font-size: .63rem;
            letter-spacing: .1em;
            color: #777067;
            border-bottom: 1px solid #d8d2c8;
            white-space: nowrap;
        }

        .cm-table td {
            border-bottom: 1px solid #e8e3da;
            padding-top: 1rem;
            padding-bottom: 1rem;
        }

        .cm-user-cell {
            display: flex;
            align-items: center;
            gap: .75rem;
            min-width: 190px;
        }

        .cm-user-cell strong,
        .cm-user-cell small {
            display: block;
        }

        .cm-user-cell strong {
            font-size: .88rem;
        }

        .cm-user-cell small {
            color: #827c73;
            font-size: .75rem;
        }

        .cm-avatar {
            width: 38px;
            height: 38px;
            flex: 0 0 38px;
            display: grid;
            place-items: center;
            background: #211f1d;
            color: white;
            font-weight: 900;
        }

        .cm-role-tag {
            display: inline-block;
            padding: .35rem .55rem;
            background: #eee9df;
            font-size: .7rem;
            font-weight: 800;
        }

        .cm-activity-counts {
            display: flex;
            gap: .75rem;
            color: #625d55;
            font-size: .78rem;
        }

        .cm-activity-counts span {
            white-space: nowrap;
        }

        .cm-status {
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            font-size: .65rem;
            font-weight: 900;
            letter-spacing: .06em;
        }

        .cm-status>span {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: currentColor;
        }

        .cm-status-active {
            color: #267348;
        }

        .cm-status-inactive {
            color: #a33b35;
        }

        .cm-date {
            font-size: .78rem;
            color: #716b63;
        }

        .cm-action-btn {
            border: 1px solid #d8d2c8;
            border-radius: 0;
            width: 35px;
            height: 35px;
            display: grid;
            place-items: center;
            color: #211f1d;
        }

        .cm-action-btn:hover {
            background: #211f1d;
            color: white;
        }

        .cm-action-danger {
            color: #b52b25;
        }

        .cm-action-success {
            color: #267348;
        }

        .cm-pagination {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            padding-top: 1.25rem;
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

        @media(max-width:575px) {
            .cm-footer-note {
                flex-direction: column;
            }
        }
    </style>

</x-app-layout>
