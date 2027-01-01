<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <div class="text-danger small fw-bold">INDOCILE / CULTURE ET CRÉATION</div>
                <h1 class="h2 fw-bold mb-0">
                    LE RÉPERTOIRE<span class="text-danger">.</span>
                </h1>
                <p class="text-muted mb-0">
                    Les ressources, les lieux et les acteurs de la culture indépendante.
                </p>
            </div>

            <div class="d-flex gap-2 flex-wrap">
                <a href="{{ route('admin.directory-categories.index') }}" class="btn btn-outline-dark fw-bold">
                    <i class="bi bi-tags me-1"></i> GÉRER LES CATÉGORIES
                </a>

                @if ($categories->where('is_active', true)->isNotEmpty())
                    <a href="{{ route('admin.directory-entries.create') }}" class="btn btn-danger fw-bold">
                        <i class="bi bi-plus-lg me-1"></i> AJOUTER UNE FICHE
                    </a>
                @else
                    <a href="{{ route('admin.directory-categories.create') }}" class="btn btn-danger fw-bold">
                        <i class="bi bi-plus-lg me-1"></i> CRÉER UNE CATÉGORIE
                    </a>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="directory-admin py-4">
        <div class="container-fluid">

            {{-- MESSAGES --}}
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="bi bi-check-circle me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            {{-- INTRODUCTION ET STATISTIQUES --}}
            <div class="directory-intro mb-4">
                <div>
                    <span class="directory-eyebrow">LE BOTTIN CULTUREL INDÉPENDANT</span>
                    <h2>Un réseau. Des ressources. Une scène.</h2>
                    <p>
                        Découvrez et répertoriez les organisations, les lieux, les médias,
                        les collectifs et les initiatives qui font vivre la culture indépendante.
                    </p>
                </div>

                <div class="directory-stats">
                    <div>
                        <strong>{{ $entries->total() }}</strong>
                        <span>FICHES</span>
                    </div>
                    <div>
                        <strong>{{ $categories->where('is_active', true)->count() }}</strong>
                        <span>CATÉGORIES</span>
                    </div>
                </div>
            </div>

            <div class="row g-4">

                {{-- COLONNE DES CATÉGORIES --}}
                <aside class="col-xl-3 col-lg-4">

                    <div class="directory-sidebar">

                        <div class="directory-sidebar-heading">
                            <div>
                                <span>EXPLORER</span>
                                <h3>CATÉGORIES</h3>
                            </div>
                            <a href="{{ route('admin.directory-categories.index') }}" title="Gérer les catégories">
                                <i class="bi bi-gear"></i>
                            </a>
                        </div>

                        <a href="{{ route('admin.directory-entries.index', request()->except('category', 'page')) }}"
                            class="directory-category-link {{ !request('category') ? 'active' : '' }}">
                            <span class="directory-category-icon">
                                <i class="bi bi-grid"></i>
                            </span>
                            <span class="directory-category-name">Toutes les fiches</span>
                            <span class="directory-category-count">{{ $entries->total() }}</span>
                        </a>

                        <div class="directory-category-list">
                            @forelse ($categories as $category)
                                <a href="{{ route('admin.directory-entries.index', array_merge(request()->except('page'), ['category' => $category->id])) }}"
                                    class="directory-category-link {{ (string) request('category') === (string) $category->id ? 'active' : '' }}">

                                    <span class="directory-category-icon">
                                        @if ($category->icon)
                                            <i class="{{ $category->icon }}"></i>
                                        @else
                                            <i class="bi bi-folder2"></i>
                                        @endif
                                    </span>

                                    <span class="directory-category-name">
                                        {{ $category->name }}
                                        @if (!$category->is_active)
                                            <small class="text-muted"> (inactive)</small>
                                        @endif
                                    </span>

                                    <span class="directory-category-count">
                                        {{ $category->entries_count }}
                                    </span>
                                </a>
                            @empty
                                <div class="directory-empty-category">
                                    <i class="bi bi-folder-x"></i>
                                    <p>Aucune catégorie créée.</p>
                                    <a href="{{ route('admin.directory-categories.create') }}"
                                        class="btn btn-danger btn-sm">
                                        Créer une catégorie
                                    </a>
                                </div>
                            @endforelse
                        </div>

                        <a href="{{ route('admin.directory-categories.create') }}" class="directory-add-category">
                            <i class="bi bi-plus-circle me-2"></i>
                            Ajouter une catégorie
                        </a>

                        <div class="directory-sidebar-divider"></div>

                        <div class="directory-sidebar-heading">
                            <div>
                                <span>RACCOURCIS</span>
                                <h3>PUBLICATION</h3>
                            </div>
                        </div>

                        <a href="{{ route('admin.directory-entries.index', array_merge(request()->except(['page', 'status']), ['status' => 'published'])) }}"
                            class="directory-shortcut">
                            <i class="bi bi-check-circle text-success"></i>
                            Fiches publiées
                        </a>

                        <a href="{{ route('admin.directory-entries.index', array_merge(request()->except(['page', 'status']), ['status' => 'draft'])) }}"
                            class="directory-shortcut">
                            <i class="bi bi-pencil-square text-secondary"></i>
                            Brouillons
                        </a>

                        <a href="{{ route('admin.directory-entries.index', array_merge(request()->except(['page', 'featured']), ['featured' => 1])) }}"
                            class="directory-shortcut">
                            <i class="bi bi-star-fill text-warning"></i>
                            Fiches à la une
                        </a>

                    </div>

                </aside>

                {{-- CONTENU PRINCIPAL --}}
                <main class="col-xl-9 col-lg-8">

                    {{-- BARRE DE RECHERCHE ET FILTRES --}}
                    <div class="directory-toolbar mb-4">

                        <form method="GET" action="{{ route('admin.directory-entries.index') }}">

                            <div class="directory-search">
                                <i class="bi bi-search"></i>
                                <input type="search" name="search" value="{{ request('search') }}"
                                    placeholder="Rechercher un organisme, un lieu, une ville...">

                                @if (request('category'))
                                    <input type="hidden" name="category" value="{{ request('category') }}">
                                @endif

                                <button type="submit">RECHERCHER</button>
                            </div>

                            <div class="row g-2 mt-2">

                                <div class="col-md-3">
                                    <select name="status" class="form-select">
                                        <option value="">Tous les statuts</option>
                                        <option value="published" @selected(request('status') === 'published')>Publié</option>
                                        <option value="draft" @selected(request('status') === 'draft')>Brouillon</option>
                                        <option value="archived" @selected(request('status') === 'archived')>Archivé</option>
                                    </select>
                                </div>

                                <div class="col-md-3">
                                    <select name="category" class="form-select">
                                        <option value="">Toutes les catégories</option>
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id }}" @selected((string) request('category') === (string) $category->id)>
                                                {{ $category->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-3">
                                    <select name="region" class="form-select">
                                        <option value="">Toutes les régions</option>
                                        @foreach ($entries->getCollection()->pluck('region')->filter()->unique()->sort() as $region)
                                            <option value="{{ $region }}" @selected(request('region') === $region)>
                                                {{ $region }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-3">
                                    <select name="featured" class="form-select">
                                        <option value="">Toutes les fiches</option>
                                        <option value="1" @selected(request('featured') === '1')>À la une</option>
                                        <option value="0" @selected(request('featured') === '0')>Standard</option>
                                    </select>
                                </div>

                            </div>

                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3">
                                <span class="text-muted small">
                                    {{ $entries->total() }} résultat(s) trouvé(s)
                                </span>

                                @if (request()->hasAny(['search', 'status', 'category', 'region', 'featured']))
                                    <a href="{{ route('admin.directory-entries.index') }}" class="directory-reset">
                                        <i class="bi bi-x-circle me-1"></i>
                                        Effacer les filtres
                                    </a>
                                @endif
                            </div>

                        </form>

                    </div>

                    {{-- TITRE DES RÉSULTATS --}}
                    <div class="directory-results-heading">
                        <div>
                            <span>LE RÉPERTOIRE INDOCILE</span>
                            <h3>
                                @if (request('category'))
                                    {{ $categories->firstWhere('id', request('category'))?->name ?? 'Résultats' }}
                                @else
                                    Toutes les ressources
                                @endif
                            </h3>
                        </div>

                        <span class="directory-results-count">
                            {{ $entries->total() }} FICHE(S)
                        </span>
                    </div>

                    {{-- CARTES DES FICHES --}}
                    <div class="row g-3">

                        @forelse ($entries as $entry)
                            <div class="col-xl-4 col-md-6">

                                <article class="directory-entry-card">

                                    <div class="directory-entry-visual">

                                        @php
                                            // Médias associés depuis la médiathèque.
                                            $coverMedia = $entry->media->firstWhere('pivot.collection_name', 'cover');

                                            $logoMedia = $entry->media->firstWhere('pivot.collection_name', 'logo');

                                            // Priorité aux médias de la médiathèque.
                                            $coverUrl =
                                                $coverMedia?->url ??
                                                ($entry->cover_image
                                                    ? Storage::disk('public')->url($entry->cover_image)
                                                    : null);

                                            $logoUrl =
                                                $logoMedia?->url ??
                                                ($entry->logo ? Storage::disk('public')->url($entry->logo) : null);

                                            $coverAlt =
                                                $coverMedia?->pivot?->alt_text_override ?:
                                                $coverMedia?->alt_text ?:
                                                $entry->cover_image_alt ?:
                                                $entry->name;

                                            $logoAlt = $logoMedia?->alt_text ?: $entry->name;
                                        @endphp

                                        {{-- IMAGE DE COUVERTURE --}}
                                        @if ($coverUrl)
                                            <img src="{{ $coverUrl }}" alt="{{ $coverAlt }}"
                                                loading="lazy">

                                            {{-- LOGO --}}
                                        @elseif ($logoUrl)
                                            <div class="directory-logo-background">
                                                <img src="{{ $logoUrl }}" alt="{{ $logoAlt }}"
                                                    loading="lazy">
                                            </div>

                                            {{-- IMAGE PAR DÉFAUT --}}
                                        @else
                                            <div class="directory-placeholder">
                                                <i class="bi bi-buildings"></i>
                                            </div>
                                        @endif

                                        {{-- À LA UNE --}}
                                        @if ($entry->is_featured)
                                            <span class="directory-featured">
                                                <i class="bi bi-star-fill me-1"></i>
                                                À LA UNE
                                            </span>
                                        @endif

                                        {{-- STATUT --}}
                                        @if ($entry->status === 'published')
                                            <span class="directory-status published">PUBLIÉ</span>
                                        @elseif ($entry->status === 'draft')
                                            <span class="directory-status draft">BROUILLON</span>
                                        @else
                                            <span class="directory-status archived">ARCHIVÉ</span>
                                        @endif

                                    </div>

                                    <div class="directory-entry-body">

                                        <div class="directory-entry-categories">
                                            @foreach ($entry->categories as $category)
                                                <span>{{ $category->name }}</span>
                                            @endforeach
                                        </div>

                                        <h4>{{ $entry->name }}</h4>

                                        @if ($entry->subtitle)
                                            <p class="directory-entry-subtitle">
                                                {{ $entry->subtitle }}
                                            </p>
                                        @endif

                                        <p class="directory-entry-description">
                                            {{ \Illuminate\Support\Str::limit(strip_tags($entry->description), 115) }}
                                        </p>

                                        <div class="directory-entry-location">
                                            <i class="bi bi-geo-alt"></i>
                                            {{ collect([$entry->city, $entry->region, $entry->country])->filter()->join(', ') ?:'Localisation non précisée' }}
                                        </div>

                                        <div class="directory-entry-footer">
                                            <span>
                                                <i class="bi bi-eye me-1"></i>
                                                {{ number_format($entry->views_count, 0, ',', ' ') }}
                                            </span>

                                            <div class="d-flex gap-1">
                                                <a href="{{ route('admin.directory-entries.show', $entry) }}"
                                                    class="btn btn-sm btn-outline-dark" title="Consulter">
                                                    <i class="bi bi-eye"></i>
                                                </a>

                                                <a href="{{ route('admin.directory-entries.edit', $entry) }}"
                                                    class="btn btn-sm btn-outline-danger" title="Modifier">
                                                    <i class="bi bi-pencil"></i>
                                                </a>

                                                <form action="{{ route('admin.directory-entries.destroy', $entry) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Supprimer cette fiche du répertoire ?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-secondary"
                                                        title="Supprimer">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </div>

                                    </div>

                                </article>

                            </div>
                        @empty

                            <div class="col-12">
                                <div class="directory-no-results">
                                    <i class="bi bi-journal-x"></i>
                                    <h4>Aucune fiche trouvée.</h4>
                                    <p>
                                        Essaie de modifier tes filtres ou ajoute une nouvelle ressource au répertoire.
                                    </p>

                                    @if ($categories->where('is_active', true)->isNotEmpty())
                                        <a href="{{ route('admin.directory-entries.create') }}"
                                            class="btn btn-danger fw-bold">
                                            <i class="bi bi-plus-lg me-1"></i>
                                            Ajouter une fiche
                                        </a>
                                    @else
                                        <a href="{{ route('admin.directory-categories.create') }}"
                                            class="btn btn-danger fw-bold">
                                            Créer une première catégorie
                                        </a>
                                    @endif
                                </div>
                            </div>

                        @endforelse

                    </div>

                    {{-- PAGINATION --}}
                    @if ($entries->hasPages())
                        <div class="directory-pagination mt-4">
                            {{ $entries->links() }}
                        </div>
                    @endif

                </main>

            </div>
        </div>
    </div>

    <style>
        .directory-admin {
            color: #242424;
        }

        .directory-intro {
            background: #191919;
            color: #fff;
            padding: 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 25px;
            flex-wrap: wrap;
            border-left: 6px solid #dc3545;
        }

        .directory-eyebrow,
        .directory-sidebar-heading span,
        .directory-results-heading>div>span {
            color: #e35b68;
            font-size: .7rem;
            font-weight: 800;
            letter-spacing: 1.5px;
        }

        .directory-intro h2 {
            font-size: clamp(1.5rem, 3vw, 2.2rem);
            font-weight: 900;
            text-transform: uppercase;
            margin: 8px 0;
        }

        .directory-intro p {
            color: #bbb;
            margin: 0;
            max-width: 650px;
        }

        .directory-stats {
            display: flex;
            gap: 35px;
        }

        .directory-stats div {
            display: flex;
            flex-direction: column;
        }

        .directory-stats strong {
            font-size: 2rem;
            font-weight: 900;
            line-height: 1;
        }

        .directory-stats span {
            font-size: .65rem;
            color: #aaa;
            font-weight: 800;
            letter-spacing: 1px;
            margin-top: 6px;
        }

        .directory-sidebar {
            background: #fff;
            border: 1px solid #e7e7e7;
            padding: 22px;
            position: sticky;
            top: 20px;
        }

        .directory-sidebar-heading,
        .directory-results-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 18px;
        }

        .directory-sidebar-heading h3,
        .directory-results-heading h3 {
            font-size: 1.1rem;
            font-weight: 900;
            margin: 3px 0 0;
            text-transform: uppercase;
        }

        .directory-sidebar-heading>a {
            color: #555;
            font-size: 1.15rem;
        }

        .directory-category-link {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #444;
            text-decoration: none;
            padding: 11px 9px;
            border-bottom: 1px solid #eee;
            transition: .2s;
        }

        .directory-category-link:hover,
        .directory-category-link.active {
            background: #f9eeee;
            color: #b92335;
        }

        .directory-category-icon {
            width: 28px;
            text-align: center;
            font-size: 1.05rem;
        }

        .directory-category-name {
            flex: 1;
            font-size: .86rem;
            font-weight: 700;
        }

        .directory-category-count {
            background: #eee;
            color: #555;
            font-size: .7rem;
            font-weight: 800;
            padding: 3px 7px;
            border-radius: 3px;
        }

        .directory-category-link.active .directory-category-count {
            background: #dc3545;
            color: #fff;
        }

        .directory-add-category {
            display: block;
            color: #b92335;
            font-size: .8rem;
            font-weight: 800;
            text-decoration: none;
            padding: 15px 5px 5px;
        }

        .directory-empty-category {
            text-align: center;
            padding: 25px 10px;
            color: #777;
        }

        .directory-empty-category>i {
            font-size: 2rem;
        }

        .directory-empty-category p {
            font-size: .85rem;
        }

        .directory-sidebar-divider {
            border-top: 1px solid #ddd;
            margin: 22px 0;
        }

        .directory-shortcut {
            display: block;
            color: #444;
            text-decoration: none;
            padding: 9px 5px;
            font-size: .85rem;
            font-weight: 600;
        }

        .directory-shortcut:hover {
            color: #dc3545;
        }

        .directory-toolbar {
            background: #fff;
            border: 1px solid #e7e7e7;
            padding: 20px;
        }

        .directory-search {
            display: flex;
            align-items: center;
            gap: 12px;
            border: 1px solid #ddd;
            padding: 5px 6px 5px 14px;
        }

        .directory-search>i {
            color: #888;
        }

        .directory-search input {
            border: 0;
            outline: 0;
            box-shadow: none;
            flex: 1;
            min-width: 0;
            padding: 9px 0;
        }

        .directory-search button {
            border: 0;
            background: #dc3545;
            color: #fff;
            font-size: .72rem;
            font-weight: 900;
            padding: 12px 18px;
        }

        .directory-toolbar .form-select {
            border-radius: 0;
            font-size: .83rem;
        }

        .directory-reset {
            color: #c02b3c;
            text-decoration: none;
            font-size: .8rem;
            font-weight: 700;
        }

        .directory-results-heading {
            margin-bottom: 18px;
        }

        .directory-results-count {
            background: #222;
            color: #fff;
            font-size: .7rem;
            font-weight: 800;
            padding: 7px 10px;
        }

        .directory-entry-card {
            height: 100%;
            background: #fff;
            border: 1px solid #e5e5e5;
            transition: transform .2s, box-shadow .2s;
        }

        .directory-entry-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, .09);
        }

        .directory-entry-visual {
            height: 155px;
            position: relative;
            background: #ece9e3;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .directory-entry-visual>img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .directory-logo-background {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f5f2ed;
        }

        .directory-logo-background img {
            max-width: 70%;
            max-height: 75%;
            object-fit: contain;
        }

        .directory-placeholder {
            color: #aaa;
            font-size: 3.5rem;
        }

        .directory-featured,
        .directory-status {
            position: absolute;
            top: 10px;
            font-size: .6rem;
            font-weight: 900;
            padding: 5px 8px;
        }

        .directory-featured {
            left: 10px;
            background: #f4c542;
            color: #222;
        }

        .directory-status {
            right: 10px;
        }

        .directory-status.published {
            background: #d7f2df;
            color: #176b35;
        }

        .directory-status.draft {
            background: #eee;
            color: #555;
        }

        .directory-status.archived {
            background: #222;
            color: #fff;
        }

        .directory-entry-body {
            padding: 17px;
        }

        .directory-entry-categories {
            display: flex;
            flex-wrap: wrap;
            gap: 5px;
            margin-bottom: 10px;
        }

        .directory-entry-categories span {
            color: #b52b3b;
            background: #f9eeee;
            font-size: .62rem;
            font-weight: 800;
            padding: 4px 7px;
            text-transform: uppercase;
        }

        .directory-entry-body h4 {
            font-size: 1.05rem;
            font-weight: 900;
            margin: 0 0 5px;
        }

        .directory-entry-subtitle {
            font-size: .8rem;
            color: #777;
            margin-bottom: 8px;
        }

        .directory-entry-description {
            font-size: .82rem;
            color: #666;
            line-height: 1.55;
            min-height: 62px;
            margin: 10px 0;
        }

        .directory-entry-location {
            font-size: .76rem;
            color: #777;
            padding: 10px 0;
            border-top: 1px solid #eee;
        }

        .directory-entry-location i {
            color: #dc3545;
            margin-right: 4px;
        }

        .directory-entry-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-top: 1px solid #eee;
            padding-top: 12px;
            color: #888;
            font-size: .75rem;
        }

        .directory-no-results {
            text-align: center;
            background: #fff;
            border: 1px dashed #ccc;
            padding: 65px 20px;
        }

        .directory-no-results>i {
            font-size: 3rem;
            color: #aaa;
        }

        .directory-no-results h4 {
            font-weight: 900;
            margin-top: 15px;
        }

        .directory-no-results p {
            color: #777;
        }

        .directory-pagination {
            background: #fff;
            padding: 15px;
            border: 1px solid #eee;
        }

        @media (max-width: 991px) {
            .directory-sidebar {
                position: static;
            }
        }

        @media (max-width: 575px) {
            .directory-intro {
                padding: 22px;
            }

            .directory-stats {
                width: 100%;
                justify-content: flex-start;
            }

            .directory-search {
                flex-wrap: wrap;
            }

            .directory-search button {
                width: 100%;
            }
        }
    </style>
</x-app-layout>
