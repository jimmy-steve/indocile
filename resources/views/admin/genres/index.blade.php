<x-app-layout>

    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <div class="text-danger small fw-bold">INDOCILE / CULTURE ET CRÉATION</div>
                <h1 class="h2 fw-bold mb-0">GENRES MUSICAUX<span class="text-danger">.</span></h1>
                <p class="mb-0">Classer les sons, les scènes et les influences indépendantes.</p>
            </div>

            <a href="{{ route('admin.genres.create') }}" class="btn btn-danger fw-bold">
                <i class="bi bi-plus-lg me-1"></i> NOUVEAU GENRE
            </a>
        </div>
    </x-slot>

    <div class="container-fluid px-4 px-lg-5 py-4 ind-genres">

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        {{-- NAVIGATION DU CENTRE MUSICAL --}}
        <div class="artist-navigation mb-4">

            <div class="artist-kicker">CENTRE DE GESTION</div>

            <div class="d-flex flex-wrap gap-2 mt-3">

                {{-- ARTISTES ET GROUPES --}}
                <a href="{{ route('admin.artists.index') }}"
                    class="artist-nav-link {{ request()->routeIs('admin.artists.*') ? 'active' : '' }}">
                    <i class="bi bi-people"></i>
                    Artistes et groupes
                </a>

                {{-- ALBUMS --}}
                <a href="{{ route('admin.albums.index') }}"
                    class="artist-nav-link {{ request()->routeIs('admin.albums.*') ? 'active' : '' }}">
                    <i class="bi bi-disc"></i>
                    Albums
                </a>

                {{-- GENRES --}}
                <a href="{{ route('admin.genres.index') }}"
                    class="artist-nav-link {{ request()->routeIs('admin.genres.*') ? 'active' : '' }}">
                    <i class="bi bi-tags"></i>
                    Genres
                </a>

                {{-- MAISONS DE DISQUES --}}
                <a href="{{ route('admin.record-labels.index') }}"
                    class="artist-nav-link {{ request()->routeIs('admin.record-labels.*') ? 'active' : '' }}">
                    <i class="bi bi-vinyl"></i>
                    Maisons de disques
                </a>

            </div>

            <p class="small mb-0 mt-3">
                Gérez les artistes, les groupes, les membres, les albums,
                les genres musicaux et les maisons de disques de la scène indépendante.
            </p>

        </div>

        <div class="row g-3 mb-4">
            @foreach ([['GENRES', $totalGenres, 'bi-tags'], ['ACTIFS', $activeGenres, 'bi-check-circle'], ['INACTIFS', $inactiveGenres, 'bi-pause-circle'], ['GENRES PRINCIPAUX', $parentGenres, 'bi-diagram-3']] as $stat)
                <div class="col-6 col-xl-3">
                    <div class="genre-stat">
                        <div class="d-flex justify-content-between">
                            <span>{{ $stat[0] }}</span>
                            <i class="bi {{ $stat[2] }}"></i>
                        </div>
                        <strong>{{ $stat[1] }}</strong>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="genre-panel mb-4">
            <div class="genre-kicker">EXPLORER LA CLASSIFICATION</div>
            <h2 class="h5 fw-bold mb-3">RECHERCHER UN GENRE.</h2>

            <form method="GET" action="{{ route('admin.genres.index') }}">
                <div class="row g-3">
                    <div class="col-lg-7">
                        <label class="form-label small fw-bold">RECHERCHE</label>
                        <input type="search" name="search" class="form-control" value="{{ request('search') }}"
                            placeholder="Nom ou description...">
                    </div>

                    <div class="col-md-4 col-lg-3">
                        <label class="form-label small fw-bold">STATUT</label>
                        <select name="status" class="form-select">
                            <option value="">Tous</option>
                            <option value="active" @selected(request('status') === 'active')>Actifs</option>
                            <option value="inactive" @selected(request('status') === 'inactive')>Inactifs</option>
                        </select>
                    </div>

                    <div class="col-md-2 d-flex align-items-end">
                        <button class="btn btn-dark w-100">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <div class="d-flex justify-content-between align-items-end flex-wrap gap-3 mb-3">
            <div>
                <div class="genre-kicker">BASE MUSICALE</div>
                <h2 class="h4 fw-bold mb-0">CLASSIFICATION<span class="text-danger">.</span></h2>
            </div>
            <span class="small">{{ $genres->total() }} résultat(s)</span>
        </div>

        <div class="genre-table-wrap">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>GENRE</th>
                            <th>SOUS-GENRE DE</th>
                            <th>ARTISTES</th>
                            <th>ALBUMS</th>
                            <th>STATUT</th>
                            <th class="text-end">ACTIONS</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($genres as $genre)
                            <tr>
                                <td>
                                    <strong>{{ $genre->name }}</strong>
                                    <div class="small text-muted">{{ $genre->slug }}</div>
                                </td>

                                <td>{{ $genre->parent?->name ?? 'Genre principal' }}</td>

                                <td><span class="badge bg-dark">{{ $genre->artists_count }}</span></td>

                                <td><span class="badge bg-dark">{{ $genre->albums_count }}</span></td>

                                <td>
                                    @if ($genre->is_active)
                                        <span class="badge bg-success">ACTIF</span>
                                    @else
                                        <span class="badge bg-secondary">INACTIF</span>
                                    @endif
                                </td>

                                <td class="text-end">
                                    <a href="{{ route('admin.genres.edit', $genre) }}"
                                        class="btn btn-sm btn-outline-dark" title="Modifier">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    <form method="POST" action="{{ route('admin.genres.destroy', $genre) }}"
                                        class="d-inline" onsubmit="return confirm('Supprimer ce genre musical ?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" title="Supprimer">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    Aucun genre musical trouvé.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-4">{{ $genres->links() }}</div>

    </div>

    <style>
        .ind-genres {
            --genre-red: #D92727;
            --genre-black: #111;
            --genre-paper: #E8E3D5;
        }

        .genre-stat {
            background: var(--genre-black);
            color: var(--genre-paper);
            padding: 20px;
            min-height: 125px;
            border-bottom: 3px solid var(--genre-red);
        }

        .genre-stat span,
        .genre-kicker {
            font-size: .68rem;
            font-weight: 900;
            letter-spacing: .1em;
        }

        .genre-stat span {
            color: #aaa;
        }

        .genre-stat i {
            color: var(--genre-red);
            font-size: 1.3rem;
        }

        .genre-stat strong {
            display: block;
            font-size: 2.2rem;
            margin-top: 14px;
        }

        .genre-panel {
            padding: 24px;
            background: var(--genre-paper);
            border: 1px solid #d4cdbd;
        }

        .genre-kicker {
            color: var(--genre-red);
            margin-bottom: 6px;
        }

        .genre-table-wrap {
            background: white;
            border: 1px solid #dedbd3;
        }

        .genre-table-wrap thead th {
            background: var(--genre-black);
            color: white;
            font-size: .65rem;
            letter-spacing: .07em;
            padding: 15px;
            white-space: nowrap;
        }

        .genre-table-wrap tbody td {
            padding: 14px 15px;
            font-size: .85rem;
        }

        .artist-navigation {
            padding: 22px;
            background: #fff;
            border: 1px solid #dedbd3;
            border-left: 4px solid #D92727;
        }

        .artist-nav-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 11px 15px;
            background: #111;
            color: #fff;
            text-decoration: none;
            font-size: .78rem;
            font-weight: 800;
            transition: .2s ease;
        }

        .artist-nav-link:hover,
        .artist-nav-link.active {
            background: #D92727;
            color: #fff;
        }

        .artist-nav-link.disabled {
            background: #eeeae1;
            color: #888;
            cursor: not-allowed;
        }

        .artist-nav-link small {
            font-size: .58rem;
            text-transform: uppercase;
            font-weight: 900;
        }
    </style>

</x-app-layout>
