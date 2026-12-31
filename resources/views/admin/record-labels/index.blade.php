<x-app-layout>

    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <div class="text-danger small fw-bold">INDOCILE / CULTURE ET CRÉATION</div>
                <h1 class="h2 fw-bold mb-0">MAISONS DE DISQUES<span class="text-danger">.</span></h1>
                <p class="mb-0">Les labels et les structures qui font vivre la musique indépendante.</p>
            </div>

            <a href="{{ route('admin.record-labels.create') }}" class="btn btn-danger fw-bold">
                <i class="bi bi-plus-lg me-1"></i> NOUVEAU LABEL
            </a>
        </div>
    </x-slot>

    <div class="container-fluid px-4 px-lg-5 py-4 ind-labels">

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
            @foreach ([['MAISONS DE DISQUES', $totalLabels, 'bi-vinyl'], ['PUBLIÉES', $publishedLabels, 'bi-check-circle'], ['BROUILLONS', $draftLabels, 'bi-file-earmark'], ['EN VEDETTE', $featuredLabels, 'bi-star']] as $stat)
                <div class="col-6 col-xl-3">
                    <div class="label-stat">
                        <div class="d-flex justify-content-between">
                            <span>{{ $stat[0] }}</span>
                            <i class="bi {{ $stat[2] }}"></i>
                        </div>
                        <strong>{{ $stat[1] }}</strong>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="label-panel mb-4">
            <div class="label-kicker">EXPLORER LES LABELS</div>
            <h2 class="h5 fw-bold mb-3">RECHERCHER UNE MAISON DE DISQUES.</h2>

            <form method="GET" action="{{ route('admin.record-labels.index') }}">
                <div class="row g-3">
                    <div class="col-lg-6">
                        <label class="form-label small fw-bold">RECHERCHE</label>
                        <input type="search" name="search" class="form-control" value="{{ request('search') }}"
                            placeholder="Nom, description ou ville...">
                    </div>

                    <div class="col-md-4 col-lg-2">
                        <label class="form-label small fw-bold">STATUT</label>
                        <select name="status" class="form-select">
                            <option value="">Tous</option>
                            @foreach (\App\Models\RecordLabel::statuses() as $value => $label)
                                <option value="{{ $value }}" @selected(request('status') === $value)>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4 col-lg-2">
                        <label class="form-label small fw-bold">VED​ETTE</label>
                        <select name="featured" class="form-select">
                            <option value="">Tous</option>
                            <option value="yes" @selected(request('featured') === 'yes')>En vedette</option>
                            <option value="no" @selected(request('featured') === 'no')>Standard</option>
                        </select>
                    </div>

                    <div class="col-md-4 col-lg-2 d-flex align-items-end">
                        <button class="btn btn-dark w-100">
                            <i class="bi bi-search me-1"></i> FILTRER
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <div class="d-flex justify-content-between align-items-end flex-wrap gap-3 mb-3">
            <div>
                <div class="label-kicker">RÉSEAU INDÉPENDANT</div>
                <h2 class="h4 fw-bold mb-0">RÉPERTOIRE DES LABELS<span class="text-danger">.</span></h2>
            </div>
            <span class="small">{{ $labels->total() }} résultat(s)</span>
        </div>

        <div class="label-table-wrap">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>MAISON DE DISQUES</th>
                            <th>LOCALISATION</th>
                            <th>ALBUMS</th>
                            <th>STATUT</th>
                            <th>VED​ETTE</th>
                            <th class="text-end">ACTIONS</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($labels as $label)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        @if ($label->logo)
                                            <img src="{{ asset('storage/' . $label->logo) }}" class="label-logo"
                                                alt="Logo {{ $label->name }}">
                                        @else
                                            <div class="label-logo label-logo-placeholder">
                                                <i class="bi bi-vinyl"></i>
                                            </div>
                                        @endif

                                        <div>
                                            <strong>{{ $label->name }}</strong>
                                            <div class="small text-muted">{{ $label->website ?: $label->email }}</div>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    {{ collect([$label->city, $label->region, $label->country])->filter()->join(', ') ?:'—' }}
                                </td>

                                <td><span class="badge bg-dark">{{ $label->albums_count }}</span></td>

                                <td>
                                    @if ($label->status === 'published')
                                        <span class="badge bg-success">PUBLIÉ</span>
                                    @elseif ($label->status === 'archived')
                                        <span class="badge bg-secondary">ARCHIVÉ</span>
                                    @else
                                        <span class="badge bg-warning text-dark">BROUILLON</span>
                                    @endif
                                </td>

                                <td>
                                    @if ($label->is_featured)
                                        <i class="bi bi-star-fill text-warning"></i>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>

                                <td class="text-end">
                                    <a href="{{ route('admin.record-labels.edit', $label) }}"
                                        class="btn btn-sm btn-outline-dark" title="Modifier">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    <form method="POST" action="{{ route('admin.record-labels.destroy', $label) }}"
                                        class="d-inline"
                                        onsubmit="return confirm('Supprimer cette maison de disques ?')">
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
                                    <i class="bi bi-vinyl fs-2 d-block mb-2"></i>
                                    Aucune maison de disques enregistrée.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-4">{{ $labels->links() }}</div>

    </div>

    <style>
        .ind-labels {
            --label-red: #D92727;
            --label-black: #111;
            --label-paper: #E8E3D5;
        }

        .label-stat {
            background: var(--label-black);
            color: var(--label-paper);
            padding: 20px;
            min-height: 125px;
            border-bottom: 3px solid var(--label-red);
        }

        .label-stat span,
        .label-kicker {
            font-size: .68rem;
            font-weight: 900;
            letter-spacing: .1em;
        }

        .label-stat span {
            color: #aaa;
        }

        .label-stat i {
            color: var(--label-red);
            font-size: 1.3rem;
        }

        .label-stat strong {
            display: block;
            font-size: 2.2rem;
            margin-top: 14px;
        }

        .label-panel {
            padding: 24px;
            background: var(--label-paper);
            border: 1px solid #d4cdbd;
        }

        .label-kicker {
            color: var(--label-red);
            margin-bottom: 6px;
        }

        .label-table-wrap {
            background: white;
            border: 1px solid #dedbd3;
        }

        .label-table-wrap thead th {
            background: var(--label-black);
            color: white;
            font-size: .65rem;
            letter-spacing: .07em;
            padding: 15px;
            white-space: nowrap;
        }

        .label-table-wrap tbody td {
            padding: 13px 15px;
            font-size: .85rem;
        }

        .label-logo {
            width: 48px;
            height: 48px;
            object-fit: contain;
            flex-shrink: 0;
        }

        .label-logo-placeholder {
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
