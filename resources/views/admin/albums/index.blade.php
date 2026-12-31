<x-app-layout>

    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <div class="text-danger small fw-bold">INDOCILE / CENTRE MUSICAL</div>

                <h1 class="h2 fw-bold mb-0">
                    ALBUMS ET MUSIQUE<span class="text-danger">.</span>
                </h1>

                <p class="mb-0">
                    Les disques, les sorties et les créations de la scène indépendante.
                </p>
            </div>

            <a href="{{ route('admin.albums.create') }}" class="btn btn-danger fw-bold">
                <i class="bi bi-plus-lg me-1"></i> NOUVEL ALBUM
            </a>
        </div>
    </x-slot>

    <main class="container-fluid py-4 px-lg-4 album-admin">

        {{-- MESSAGE --}}
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        {{-- NAVIGATION DU CENTRE MUSICAL --}}
        <div class="artist-navigation mb-4">
            <div class="artist-kicker">CENTRE DE GESTION</div>

            <div class="d-flex flex-wrap gap-2 mt-3">

                <a href="{{ route('admin.artists.index') }}" class="artist-nav-link">
                    <i class="bi bi-people"></i>
                    Artistes et groupes
                </a>

                <a href="{{ route('admin.albums.index') }}" class="artist-nav-link active">
                    <i class="bi bi-disc"></i>
                    Albums
                </a>

                <a href="{{ route('admin.genres.index') }}" class="artist-nav-link">
                    <i class="bi bi-tags"></i>
                    Genres
                </a>

                <a href="{{ route('admin.record-labels.index') }}" class="artist-nav-link">
                    <i class="bi bi-vinyl"></i>
                    Maisons de disques
                </a>

            </div>

            <p class="small mb-0 mt-3">
                Archives musicales, albums, EP, singles et productions indépendantes.
            </p>
        </div>

        {{-- STATISTIQUES --}}
        <div class="row g-3 mb-4">

            <div class="col-md-3">
                <div class="album-stat">
                    <span>TOTAL DES ALBUMS</span>
                    <strong>{{ $stats['total'] }}</strong>
                </div>
            </div>

            <div class="col-md-3">
                <div class="album-stat">
                    <span>PUBLICATIONS</span>
                    <strong>{{ $stats['published'] }}</strong>
                </div>
            </div>

            <div class="col-md-3">
                <div class="album-stat">
                    <span>BROUILLONS</span>
                    <strong>{{ $stats['draft'] }}</strong>
                </div>
            </div>

            <div class="col-md-3">
                <div class="album-stat">
                    <span>EN VEDETTE</span>
                    <strong>{{ $stats['featured'] }}</strong>
                </div>
            </div>

        </div>

        {{-- FILTRES --}}
        <div class="album-panel mb-4">

            <form method="GET" action="{{ route('admin.albums.index') }}">

                <div class="row g-3 align-items-end">

                    <div class="col-lg-5">
                        <label class="form-label">Recherche</label>

                        <input type="search" name="search" class="form-control" value="{{ request('search') }}"
                            placeholder="Titre, description ou numéro de catalogue...">
                    </div>

                    <div class="col-lg-2">
                        <label class="form-label">Type</label>

                        <select name="type" class="form-select">
                            <option value="">Tous les types</option>

                            @foreach ($types as $key => $label)
                                <option value="{{ $key }}" @selected(request('type') === $key)>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-lg-2">
                        <label class="form-label">Statut</label>

                        <select name="status" class="form-select">
                            <option value="">Tous les statuts</option>

                            @foreach ($statuses as $key => $label)
                                <option value="{{ $key }}" @selected(request('status') === $key)>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-lg-2">
                        <label class="form-label">Vedette</label>

                        <select name="featured" class="form-select">
                            <option value="">Tous</option>
                            <option value="1" @selected(request('featured') === '1')>
                                En vedette
                            </option>
                            <option value="0" @selected(request('featured') === '0')>
                                Standard
                            </option>
                        </select>
                    </div>

                    <div class="col-lg-1 d-flex gap-2">
                        <button class="btn btn-dark w-100" title="Filtrer">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>

                </div>

            </form>

        </div>

        {{-- TABLEAU --}}
        <div class="album-panel">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <span class="artist-kicker">ARCHIVES MUSICALES</span>
                    <h2 class="album-section-title">Catalogue des albums</h2>
                </div>

                <span class="small text-muted">
                    {{ $albums->total() }} résultat(s)
                </span>
            </div>

            <div class="table-responsive">

                <table class="table album-table align-middle">

                    <thead>
                        <tr>
                            <th>ALBUM</th>
                            <th>ARTISTES</th>
                            <th>TYPE</th>
                            <th>SORTIE</th>
                            <th>MAISON DE DISQUES</th>
                            <th>PISTES</th>
                            <th>STATUT</th>
                            <th class="text-end">ACTIONS</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($albums as $album)

                            <tr>

                                <td>
                                    <div class="d-flex align-items-center gap-3">

                                        @if ($album->cover_image)
                                            <img src="{{ asset('storage/' . $album->cover_image) }}"
                                                alt="{{ $album->cover_image_alt ?: $album->title }}"
                                                class="album-cover-thumb">
                                        @else
                                            <div class="album-cover-placeholder">
                                                <i class="bi bi-disc"></i>
                                            </div>
                                        @endif

                                        <div>
                                            <strong>{{ $album->title }}</strong>

                                            @if ($album->subtitle)
                                                <div class="small text-muted">
                                                    {{ $album->subtitle }}
                                                </div>
                                            @endif

                                            @if ($album->is_featured)
                                                <span class="badge bg-warning text-dark mt-1">
                                                    <i class="bi bi-star-fill"></i>
                                                    Vedette
                                                </span>
                                            @endif
                                        </div>

                                    </div>
                                </td>

                                <td>
                                    @forelse ($album->artists as $artist)
                                        <div class="small">
                                            {{ $artist->name }}
                                        </div>
                                    @empty
                                        <span class="small">Non associé</span>
                                    @endforelse
                                </td>

                                <td>
                                    {{ $types[$album->type] ?? $album->type }}
                                </td>

                                <td>
                                    {{ $album->release_date?->format('Y-m-d') ?? '—' }}
                                </td>

                                <td>
                                    {{ $album->recordLabel?->name ?? '—' }}
                                </td>

                                <td>
                                    {{ $album->tracks_count }}
                                </td>

                                <td>
                                    @if ($album->status === 'published')
                                        <span class="badge bg-success">Publié</span>
                                    @elseif ($album->status === 'draft')
                                        <span class="badge bg-secondary">Brouillon</span>
                                    @else
                                        <span class="badge bg-dark">Archivé</span>
                                    @endif
                                </td>

                                <td class="text-end">

                                    <a href="{{ route('admin.albums.edit', $album) }}"
                                        class="btn btn-sm btn-outline-dark" title="Modifier">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    <form action="{{ route('admin.albums.destroy', $album) }}" method="POST"
                                        class="d-inline" onsubmit="return confirm('Supprimer cet album ?');">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-sm btn-outline-danger"
                                            title="Supprimer">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="8" class="text-center py-5">
                                    <i class="bi bi-disc display-5 text-muted"></i>

                                    <h5 class="mt-3">Aucun album trouvé</h5>

                                    <p class="text-muted">
                                        Commencez à construire le catalogue musical INDOCILE.
                                    </p>

                                    <a href="{{ route('admin.albums.create') }}" class="btn btn-danger">
                                        Ajouter un premier album
                                    </a>
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <div class="mt-3">
                {{ $albums->links() }}
            </div>

        </div>

    </main>

    <style>
        .artist-topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        .artist-topbar h1 {
            font-family: 'Anton', sans-serif;
            font-size: 1.8rem;
            margin: 5px 0 0;
        }

        .artist-kicker {
            font-size: .7rem;
            font-weight: 800;
            letter-spacing: .15em;
            color: #a52d2d;
        }

        .artist-navigation,
        .album-panel {
            background: #fffaf2;
            border: 1px solid #ded5c7;
            padding: 22px;
            border-radius: 3px;
        }

        .artist-nav-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 14px;
            background: #f1e9dc;
            color: #242424;
            text-decoration: none;
            font-size: .85rem;
            font-weight: 700;
            border: 1px solid #ded5c7;
            transition: .2s;
        }

        .artist-nav-link:hover,
        .artist-nav-link.active {
            background: #a52d2d;
            border-color: #a52d2d;
            color: white;
        }

        .album-stat {
            background: #222;
            color: #fffaf2;
            padding: 20px;
            min-height: 105px;
        }

        .album-stat span {
            display: block;
            font-size: .68rem;
            letter-spacing: .12em;
            font-weight: 700;
            color: #c9bca9;
        }

        .album-stat strong {
            display: block;
            font-family: 'Anton', sans-serif;
            font-size: 2rem;
            margin-top: 5px;
        }

        .album-section-title {
            font-family: 'Anton', sans-serif;
            font-size: 1.5rem;
            margin-top: 5px;
        }

        .album-table thead th {
            font-size: .68rem;
            letter-spacing: .08em;
            color: #776c60;
            border-bottom: 2px solid #252525;
            white-space: nowrap;
        }

        .album-table tbody td {
            border-color: #e7dfd3;
        }

        .album-cover-thumb,
        .album-cover-placeholder {
            width: 58px;
            height: 58px;
            object-fit: cover;
            flex-shrink: 0;
        }

        .album-cover-placeholder {
            display: flex;
            align-items: center;
            justify-content: center;
            background: #252525;
            color: #fffaf2;
            font-size: 1.5rem;
        }
    </style>

</x-app-layout>
