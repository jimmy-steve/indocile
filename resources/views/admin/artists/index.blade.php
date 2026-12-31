<x-app-layout>

    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <div class="text-danger small fw-bold">INDOCILE / CULTURE ET CRÉATION</div>
                <h1 class="h2 fw-bold mb-0">ARTISTES ET GROUPES<span class="text-danger">.</span></h1>
                <p class="mb-0">Les voix, les visages et les projets de la scène indépendante.</p>
            </div>

            <a href="{{ route('admin.artists.create') }}" class="btn btn-danger fw-bold">
                <i class="bi bi-plus-lg me-1"></i> NOUVELLE FICHE
            </a>

        </div>
    </x-slot>

    <div class="container-fluid px-4 px-lg-5 py-4 ind-artists">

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


        {{-- STATISTIQUES --}}
        <div class="row g-3 mb-4">
            @foreach ([['ARTISTES ET GROUPES', $totalArtists, 'bi-music-note-list'], ['PUBLIÉS', $publishedArtists, 'bi-check-circle'], ['BROUILLONS', $draftArtists, 'bi-file-earmark'], ['EN VEDETTE', $featuredArtists, 'bi-star']] as $stat)
                <div class="col-6 col-xl-3">
                    <div class="artist-stat">
                        <div class="d-flex justify-content-between">
                            <span>{{ $stat[0] }}</span>
                            <i class="bi {{ $stat[2] }}"></i>
                        </div>
                        <strong>{{ $stat[1] }}</strong>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- FILTRES --}}
        <div class="artist-panel mb-4">
            <div class="artist-kicker">EXPLORER LE RÉPERTOIRE</div>
            <h2 class="h5 fw-bold mb-3">RECHERCHER UNE FICHE.</h2>

            <form method="GET" action="{{ route('admin.artists.index') }}">
                <div class="row g-3">
                    <div class="col-lg-5">
                        <label class="form-label fw-bold small">RECHERCHE</label>
                        <input type="search" name="search" class="form-control" value="{{ request('search') }}"
                            placeholder="Nom, sous-titre ou ville...">
                    </div>

                    <div class="col-md-4 col-lg-2">
                        <label class="form-label fw-bold small">TYPE</label>
                        <select name="type" class="form-select">
                            <option value="">Tous les types</option>
                            @foreach (\App\Models\Artist::types() as $value => $label)
                                <option value="{{ $value }}" @selected(request('type') === $value)>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4 col-lg-2">
                        <label class="form-label fw-bold small">STATUT</label>
                        <select name="status" class="form-select">
                            <option value="">Tous les statuts</option>
                            @foreach (\App\Models\Artist::statuses() as $value => $label)
                                <option value="{{ $value }}" @selected(request('status') === $value)>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4 col-lg-2">
                        <label class="form-label fw-bold small">VED​ETTE</label>
                        <select name="featured" class="form-select">
                            <option value="">Tous</option>
                            <option value="yes" @selected(request('featured') === 'yes')>En vedette</option>
                            <option value="no" @selected(request('featured') === 'no')>Standard</option>
                        </select>
                    </div>

                    <div class="col-lg-1 d-flex align-items-end">
                        <button class="btn btn-dark w-100" title="Rechercher">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                </div>
            </form>
        </div>

        {{-- LISTE --}}
        <div class="artist-list-header">
            <div>
                <div class="artist-kicker">BASE CULTURELLE</div>
                <h2 class="h4 fw-bold mb-0">RÉPERTOIRE<span class="text-danger">.</span></h2>
            </div>
            <span class="small">{{ $artists->total() }} résultat(s)</span>
        </div>

        <div class="artist-table-wrap">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>ARTISTE / GROUPE</th>
                            <th>TYPE</th>
                            <th>LOCALISATION</th>
                            <th>ALBUMS</th>
                            <th>STATUT</th>
                            <th>VED​ETTE</th>
                            <th class="text-end">ACTIONS</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($artists as $artist)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        @if ($artist->profile_image)
                                            <img src="{{ asset('storage/' . $artist->profile_image) }}"
                                                class="artist-avatar"
                                                alt="{{ $artist->profile_image_alt ?: $artist->name }}">
                                        @else
                                            <div class="artist-avatar artist-avatar-placeholder">
                                                <i class="bi bi-music-note"></i>
                                            </div>
                                        @endif

                                        <div>
                                            <strong>{{ $artist->name }}</strong>
                                            <div class="small text-muted">{{ $artist->subtitle }}</div>
                                        </div>
                                    </div>
                                </td>

                                <td>{{ \App\Models\Artist::types()[$artist->type] ?? $artist->type }}</td>

                                <td>
                                    {{ collect([$artist->city, $artist->region])->filter()->join(', ') ?:'—' }}
                                </td>

                                <td>
                                    <span class="badge bg-dark">{{ $artist->albums_count }}</span>
                                </td>

                                <td>
                                    @if ($artist->isPublished())
                                        <span class="badge bg-success">PUBLIÉ</span>
                                    @elseif ($artist->status === 'archived')
                                        <span class="badge bg-secondary">ARCHIVÉ</span>
                                    @else
                                        <span class="badge bg-warning text-dark">BROUILLON</span>
                                    @endif
                                </td>

                                <td>
                                    @if ($artist->is_featured)
                                        <i class="bi bi-star-fill text-warning"></i>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>

                                <td class="text-end">
                                    <a href="{{ route('admin.artists.edit', $artist) }}"
                                        class="btn btn-sm btn-outline-dark" title="Modifier">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    <form method="POST" action="{{ route('admin.artists.destroy', $artist) }}"
                                        class="d-inline" onsubmit="return confirm('Supprimer cette fiche artiste ?')">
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
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="bi bi-music-note-list fs-2 d-block mb-2"></i>
                                    Aucune fiche artiste trouvée.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-4">
            {{ $artists->links() }}
        </div>

    </div>

    <style>
        .ind-artists {
            --artist-red: #D92727;
            --artist-black: #111;
            --artist-paper: #E8E3D5;
        }

        .artist-stat {
            background: var(--artist-black);
            color: var(--artist-paper);
            padding: 20px;
            min-height: 125px;
            border-bottom: 3px solid var(--artist-red);
        }

        .artist-stat span {
            font-size: .68rem;
            font-weight: 900;
            letter-spacing: .08em;
            color: #aaa;
        }

        .artist-stat i {
            color: var(--artist-red);
            font-size: 1.3rem;
        }

        .artist-stat strong {
            display: block;
            font-size: 2.2rem;
            margin-top: 14px;
            line-height: 1;
        }

        .artist-panel {
            padding: 24px;
            background: var(--artist-paper);
            border: 1px solid #d4cdbd;
        }

        .artist-kicker {
            font-size: .68rem;
            font-weight: 900;
            letter-spacing: .13em;
            color: var(--artist-red);
            margin-bottom: 6px;
        }

        .artist-list-header {
            display: flex;
            justify-content: space-between;
            align-items: end;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 15px;
        }

        .artist-table-wrap {
            background: white;
            border: 1px solid #dedbd3;
        }

        .artist-table-wrap thead th {
            background: var(--artist-black);
            color: white;
            font-size: .65rem;
            letter-spacing: .07em;
            padding: 15px;
            white-space: nowrap;
        }

        .artist-table-wrap tbody td {
            padding: 13px 15px;
            font-size: .85rem;
        }

        .artist-avatar {
            width: 48px;
            height: 48px;
            object-fit: cover;
            flex-shrink: 0;
        }

        .artist-avatar-placeholder {
            display: grid;
            place-items: center;
            background: #171717;
            color: #eee;
            font-size: 1.3rem;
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
