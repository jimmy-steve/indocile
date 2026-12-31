<x-app-layout>

    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <div class="text-danger small fw-bold">
                    INDOCILE / QUARTIER GÉNÉRAL
                </div>

                <h1 class="h2 fw-bold mb-0">
                    ADMINISTRATION<span class="text-danger">.</span>
                </h1>

                <p class="text-muted mb-0">
                    Tout ce qui fait tourner la machine. Un seul endroit.
                </p>
            </div>

            <span class="badge bg-danger px-3 py-2">
                <i class="bi bi-shield-lock me-1"></i>
                ESPACE ADMINISTRATEUR
            </span>
        </div>
    </x-slot>

    @php
        /*
        |--------------------------------------------------------------------------
        | Registre des modules administratifs
        |--------------------------------------------------------------------------
        | Si la route existe, le module devient automatiquement accessible.
        | Sinon, il reste visible comme module à développer.
        */

        $modules = [
            'CONTENU ÉDITORIAL' => [
                [
                    'name' => 'Articles',
                    'description' => 'Créer, modifier, publier et archiver les articles.',
                    'icon' => 'bi-file-earmark-richtext',
                    'route' => 'admin.articles.index',
                    'color' => 'danger',
                ],
                [
                    'name' => 'Catégories',
                    'description' => 'Organiser les grandes sections éditoriales.',
                    'icon' => 'bi-folder2-open',
                    'route' => 'admin.categories.index',
                    'color' => 'warning',
                ],
                [
                    'name' => 'Étiquettes',
                    'description' => 'Gérer les mots-clés et les sujets associés.',
                    'icon' => 'bi-tags',
                    'route' => 'admin.tags.index',
                    'color' => 'secondary',
                ],
                [
                    'name' => 'Révisions',
                    'description' => 'Consulter les versions précédentes des articles.',
                    'icon' => 'bi-clock-history',
                    'route' => 'admin.revisions.index',
                    'color' => 'secondary',
                ],
            ],

            'CULTURE ET CRÉATION' => [
                [
                    'name' => 'Fanzines',
                    'description' => 'Gérer les publications indépendantes et leurs numéros.',
                    'icon' => 'bi-journal-bookmark',
                    'route' => 'admin.fanzines.index',
                    'color' => 'danger',
                ],
                [
                    'name' => 'Artistes et groupes',
                    'description' => 'Répertorier les artistes, groupes et projets musicaux.',
                    'icon' => 'bi-music-note-list',
                    'route' => 'admin.artists.index',
                    'color' => 'warning',
                ],
                [
                    'name' => 'Albums et musique',
                    'description' => 'Gérer les albums, les pistes et les sorties musicales.',
                    'icon' => 'bi-vinyl',
                    'route' => 'admin.albums.index',
                    'color' => 'secondary',
                ],
                [
                    'name' => 'Répertoire indépendant',
                    'description' => 'Gérer les organismes, lieux, collectifs et initiatives.',
                    'icon' => 'bi-collection',
                    'route' => 'admin.directory-entries.index',
                    'color' => 'secondary',
                ],
                [
                    'name' => 'Arts visuels',
                    'description' => 'Présenter les artistes visuels, leurs œuvres et leurs projets.',
                    'icon' => 'bi-palette',
                    'route' => 'admin.visual-arts.index',
                    'color' => 'secondary',
                ],
            ],

            'SCÈNE ET COMMUNAUTÉ' => [
                [
                    'name' => 'Événements',
                    'description' => 'Publier les spectacles, lancements et événements.',
                    'icon' => 'bi-calendar-event',
                    'route' => 'admin.events.index',
                    'color' => 'danger',
                ],
                [
                    'name' => 'Communauté',
                    'description' => 'Gérer les discussions, commentaires et interactions.',
                    'icon' => 'bi-chat-square-text',
                    'route' => 'admin.community.index',
                    'color' => 'warning',
                ],
                [
                    'name' => 'Signalements',
                    'description' => 'Examiner les contenus et comportements signalés.',
                    'icon' => 'bi-flag',
                    'route' => 'admin.reports.index',
                    'color' => 'secondary',
                ],
                [
                    'name' => 'Profils membres',
                    'description' => 'Consulter et gérer les profils de la communauté.',
                    'icon' => 'bi-person-lines-fill',
                    'route' => 'admin.members.index',
                    'color' => 'secondary',
                ],
            ],

            'MÉDIAS ET PUBLICATION' => [
                [
                    'name' => 'Médiathèque',
                    'description' => 'Centraliser les images, documents, vidéos et fichiers.',
                    'icon' => 'bi-images',
                    'route' => 'admin.media.index',
                    'color' => 'danger',
                ],
                [
                    'name' => 'Collections',
                    'description' => 'Créer des galeries et regrouper les médias.',
                    'icon' => 'bi-grid',
                    'route' => 'admin.collections.index',
                    'color' => 'secondary',
                ],
                [
                    'name' => 'Pages du site',
                    'description' => 'Gérer les pages institutionnelles et permanentes.',
                    'icon' => 'bi-window',
                    'route' => 'admin.pages.index',
                    'color' => 'secondary',
                ],
            ],

            'GESTION DE LA PLATEFORME' => [
                [
                    'name' => 'Utilisateurs',
                    'description' => 'Gérer les comptes, les accès et les statuts.',
                    'icon' => 'bi-people',
                    'route' => 'admin.users.index',
                    'color' => 'danger',
                ],
                [
                    'name' => 'Rôles et permissions',
                    'description' => 'Définir les rôles et contrôler les autorisations.',
                    'icon' => 'bi-shield-lock',
                    'route' => 'admin.roles.index',
                    'color' => 'warning',
                ],
                [
                    'name' => 'Commentaires',
                    'description' => 'Modérer les commentaires publiés sur le site.',
                    'icon' => 'bi-chat-left-dots',
                    'route' => 'admin.comments.index',
                    'color' => 'secondary',
                ],
                [
                    'name' => 'Notifications',
                    'description' => 'Consulter les alertes et les activités importantes.',
                    'icon' => 'bi-bell',
                    'route' => 'admin.notifications.index',
                    'color' => 'secondary',
                ],
                [
                    'name' => 'Journal d’activité',
                    'description' => 'Suivre les actions réalisées dans l’administration.',
                    'icon' => 'bi-activity',
                    'route' => 'admin.activity.index',
                    'color' => 'secondary',
                ],
            ],

            'CONFIGURATION ET PERFORMANCE' => [
                [
                    'name' => 'Référencement SEO',
                    'description' => 'Gérer les métadonnées et les paramètres de référencement.',
                    'icon' => 'bi-search',
                    'route' => 'admin.seo.index',
                    'color' => 'secondary',
                ],
                [
                    'name' => 'Statistiques',
                    'description' => 'Analyser les visites, les publications et les interactions.',
                    'icon' => 'bi-graph-up-arrow',
                    'route' => 'admin.analytics.index',
                    'color' => 'secondary',
                ],
                [
                    'name' => 'Paramètres du site',
                    'description' => 'Configurer les informations générales de la plateforme.',
                    'icon' => 'bi-sliders',
                    'route' => 'admin.settings.index',
                    'color' => 'secondary',
                ],
            ],
        ];

        $totalModules = collect($modules)->flatten(1)->count();

        $availableModules = collect($modules)
            ->flatten(1)
            ->filter(fn($module) => \Illuminate\Support\Facades\Route::has($module['route']))
            ->count();

        $developmentModules = $totalModules - $availableModules;
    @endphp

    <div class="container-fluid px-4 px-lg-5 py-4 ind-admin">

        {{-- STATISTIQUES --}}
        <div class="row g-3 mb-5">

            @foreach ([['Utilisateurs', $statistics['users'], 'bi-people'], ['Comptes actifs', $statistics['active_users'], 'bi-person-check'], ['Administrateurs', $statistics['admins'], 'bi-shield-lock'], ['Éditeurs', $statistics['editors'], 'bi-pencil-square']] as $stat)
                <div class="col-6 col-xl-3">
                    <div class="ind-admin-stat">
                        <div class="d-flex justify-content-between">
                            <span>{{ $stat[0] }}</span>
                            <i class="bi {{ $stat[2] }}"></i>
                        </div>

                        <div class="ind-admin-stat-number">
                            {{ $stat[1] }}
                        </div>
                    </div>
                </div>
            @endforeach

        </div>

        {{-- ÉTAT DES MODULES --}}
        <section class="ind-module-overview mb-5">

            <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-3">
                <div>
                    <div class="ind-admin-kicker">ÉTAT DE LA CONSTRUCTION</div>
                    <h2 class="h4 fw-bold mb-1">LA MACHINE INDOCILE.</h2>
                    <p class="text-muted mb-0">
                        Les outils de demain prennent déjà leur place.
                    </p>
                </div>

                <span class="ind-module-counter">
                    {{ $availableModules }} / {{ $totalModules }} MODULES
                </span>
            </div>

            <div class="progress ind-module-progress">
                <div class="progress-bar bg-danger" role="progressbar"
                    style="width: {{ $totalModules ? ($availableModules / $totalModules) * 100 : 0 }}%"
                    aria-valuenow="{{ $availableModules }}" aria-valuemin="0" aria-valuemax="{{ $totalModules }}">
                </div>
            </div>

            <div class="d-flex flex-wrap gap-4 mt-3 small">
                <span>
                    <span class="ind-status-dot available"></span>
                    {{ $availableModules }} opérationnels
                </span>

                <span>
                    <span class="ind-status-dot development"></span>
                    {{ $developmentModules }} à développer
                </span>
            </div>

        </section>

        {{-- MODULES --}}
        <div class="d-flex justify-content-between align-items-end flex-wrap gap-3 mb-4">
            <div>
                <div class="ind-admin-kicker">OUTILS ET FONCTIONNALITÉS</div>
                <h2 class="h3 fw-bold mb-0">TOUS LES MODULES<span class="text-danger">.</span></h2>
            </div>

            <span class="text-muted small">
                Le chantier est ouvert.
            </span>
        </div>

        @foreach ($modules as $section => $items)
            <section class="mb-5">

                <div class="ind-module-section-title">
                    <span>{{ $section }}</span>
                    <span>{{ str_pad(count($items), 2, '0', STR_PAD_LEFT) }}</span>
                </div>

                <div class="row g-3">

                    @foreach ($items as $module)
                        @php
                            $isAvailable = \Illuminate\Support\Facades\Route::has($module['route']);
                        @endphp

                        <div class="col-md-6 col-xl-4 col-xxl-3">

                            <div class="ind-module-card {{ $isAvailable ? 'is-available' : 'is-development' }}">

                                <div class="d-flex justify-content-between align-items-start mb-4">

                                    <div class="ind-module-icon">
                                        <i class="bi {{ $module['icon'] }}"></i>
                                    </div>

                                    @if ($isAvailable)
                                        <span class="ind-module-status available">
                                            <i class="bi bi-check-circle-fill"></i>
                                            OPÉRATIONNEL
                                        </span>
                                    @else
                                        <span class="ind-module-status development">
                                            <i class="bi bi-hammer"></i>
                                            À DÉVELOPPER
                                        </span>
                                    @endif

                                </div>

                                <h3>{{ $module['name'] }}</h3>

                                <p>{{ $module['description'] }}</p>

                                <div class="ind-module-footer">

                                    @if ($isAvailable)
                                        <a href="{{ route($module['route']) }}">
                                            OUVRIR LE MODULE
                                            <i class="bi bi-arrow-up-right"></i>
                                        </a>
                                    @else
                                        <span>
                                            EN CONSTRUCTION
                                            <i class="bi bi-three-dots"></i>
                                        </span>
                                    @endif

                                </div>

                            </div>

                        </div>
                    @endforeach

                </div>

            </section>
        @endforeach

        {{-- UTILISATEURS RÉCENTS --}}
        <section class="mt-5">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-3">
                <div>
                    <div class="ind-admin-kicker">ACTIVITÉ DES COMPTES</div>
                    <h2 class="h4 fw-bold mb-0">UTILISATEURS RÉCENTS<span class="text-danger">.</span></h2>
                </div>
            </div>

            <div class="ind-admin-table-wrap">

                <div class="table-responsive">
                    <table class="table align-middle mb-0">

                        <thead>
                            <tr>
                                <th>UTILISATEUR</th>
                                <th>RÔLE</th>
                                <th>STATUT</th>
                                <th>INSCRIPTION</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse ($recentUsers as $user)
                                <tr>
                                    <td>
                                        <strong>{{ $user->name }}</strong>
                                        <div class="small text-muted">
                                            {{ $user->email }}
                                        </div>
                                    </td>

                                    <td>
                                        {{ $user->role?->name ?? 'Non attribué' }}
                                    </td>

                                    <td>
                                        @if ($user->is_active)
                                            <span class="badge bg-success">ACTIF</span>
                                        @else
                                            <span class="badge bg-secondary">DÉSACTIVÉ</span>
                                        @endif
                                    </td>

                                    <td>
                                        {{ $user->created_at?->format('d/m/Y') }}
                                    </td>
                                </tr>

                            @empty

                                <tr>
                                    <td colspan="4" class="text-center py-4 text-muted">
                                        Aucun utilisateur pour le moment.
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>

                    </table>
                </div>

            </div>

        </section>

        {{-- RÉPARTITION DES RÔLES --}}
        <section class="mt-5">

            <div class="ind-admin-kicker">CONTRÔLE DES ACCÈS</div>
            <h2 class="h4 fw-bold mb-3">RÉPARTITION DES RÔLES<span class="text-danger">.</span></h2>

            <div class="row g-3">

                @foreach ($roles as $role)
                    <div class="col-6 col-md-4 col-xl-3">
                        <div class="ind-role-card">
                            <span>{{ $role->name }}</span>
                            <strong>{{ $role->users_count }}</strong>
                        </div>
                    </div>
                @endforeach

            </div>

        </section>

        <div class="ind-admin-signature mt-5">
            INDOCILE — LE WEB HORS DES RANGS.
            <span>ADMINISTRATION / QG</span>
        </div>

    </div>

    <style>
        .ind-admin {
            --ind-red: #D92727;
            --ind-black: #111;
            --ind-paper: #E8E3D5;
            --ind-muted: #777268;
        }

        .ind-admin-stat {
            background: var(--ind-black);
            color: var(--ind-paper);
            padding: 22px;
            min-height: 130px;
            border-bottom: 3px solid var(--ind-red);
        }

        .ind-admin-stat>div:first-child {
            color: #aaa;
            font-size: .75rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .08em;
        }

        .ind-admin-stat i {
            color: var(--ind-red);
            font-size: 1.4rem;
        }

        .ind-admin-stat-number {
            font-size: 2.5rem;
            font-weight: 900;
            line-height: 1;
            margin-top: 20px;
        }

        .ind-module-overview {
            padding: 25px;
            background: var(--ind-paper);
            border: 1px solid #d4cdbd;
            position: relative;
        }

        .ind-admin-kicker {
            color: var(--ind-red);
            font-size: .7rem;
            font-weight: 900;
            letter-spacing: .13em;
            margin-bottom: 7px;
        }

        .ind-module-counter {
            background: var(--ind-black);
            color: white;
            padding: 9px 13px;
            font-size: .75rem;
            font-weight: 900;
            letter-spacing: .06em;
        }

        .ind-module-progress {
            height: 8px;
            background: #c9c2b3;
            border-radius: 0;
        }

        .ind-module-progress .progress-bar {
            border-radius: 0;
        }

        .ind-status-dot {
            display: inline-block;
            width: 8px;
            height: 8px;
            margin-right: 5px;
            border-radius: 50%;
        }

        .ind-status-dot.available {
            background: #198754;
        }

        .ind-status-dot.development {
            background: var(--ind-red);
        }

        .ind-module-section-title {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid var(--ind-black);
            padding-bottom: 10px;
            margin-bottom: 17px;
            color: var(--ind-black);
            font-size: .78rem;
            font-weight: 900;
            letter-spacing: .1em;
        }

        .ind-module-section-title span:last-child {
            color: var(--ind-red);
        }

        .ind-module-card {
            height: 100%;
            min-height: 235px;
            padding: 21px;
            display: flex;
            flex-direction: column;
            background: #fff;
            border: 1px solid #dedbd3;
            border-bottom: 3px solid #c9c2b3;
            transition: transform .2s ease, border-color .2s ease;
        }

        .ind-module-card:hover {
            transform: translateY(-3px);
            border-bottom-color: var(--ind-red);
        }

        .ind-module-card.is-available {
            background: #fff;
            border-bottom-color: #198754;
        }

        .ind-module-card.is-development {
            background: #f1eee6;
        }

        .ind-module-icon {
            width: 48px;
            height: 48px;
            display: grid;
            place-items: center;
            background: var(--ind-black);
            color: var(--ind-paper);
            font-size: 1.4rem;
        }

        .ind-module-status {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: .58rem;
            font-weight: 900;
            letter-spacing: .04em;
        }

        .ind-module-status.available {
            color: #198754;
        }

        .ind-module-status.development {
            color: var(--ind-red);
        }

        .ind-module-card h3 {
            color: var(--ind-black);
            font-size: 1.2rem;
            font-weight: 900;
            margin-bottom: 8px;
        }

        .ind-module-card p {
            color: #777268;
            font-size: .86rem;
            line-height: 1.55;
            margin-bottom: 20px;
        }

        .ind-module-footer {
            margin-top: auto;
            padding-top: 13px;
            border-top: 1px solid #dedbd3;
        }

        .ind-module-footer a,
        .ind-module-footer span {
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: var(--ind-black);
            font-size: .68rem;
            font-weight: 900;
            letter-spacing: .06em;
            text-decoration: none;
        }

        .ind-module-footer a:hover {
            color: var(--ind-red);
        }

        .ind-module-footer span {
            color: #999287;
        }

        .ind-admin-table-wrap {
            background: white;
            border: 1px solid #dedbd3;
        }

        .ind-admin-table-wrap thead th {
            background: var(--ind-black);
            color: white;
            font-size: .68rem;
            letter-spacing: .08em;
            padding: 14px;
            white-space: nowrap;
        }

        .ind-admin-table-wrap tbody td {
            padding: 15px;
        }

        .ind-role-card {
            background: var(--ind-black);
            color: white;
            padding: 18px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-left: 3px solid var(--ind-red);
        }

        .ind-role-card span {
            font-size: .85rem;
            font-weight: 700;
        }

        .ind-role-card strong {
            font-size: 1.5rem;
        }

        .ind-admin-signature {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            padding-top: 18px;
            border-top: 1px solid #ccc5b8;
            color: #777268;
            font-size: .65rem;
            font-weight: 900;
            letter-spacing: .1em;
        }

        @media (max-width: 575.98px) {
            .ind-module-overview {
                padding: 18px;
            }

            .ind-module-card {
                min-height: 210px;
            }
        }
    </style>

</x-app-layout>
