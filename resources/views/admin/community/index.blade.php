<x-app-layout>

    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <div class="text-danger small fw-bold">INDOCILE / MODÉRATION</div>
                <h1 class="h2 fw-bold mb-0">COMMUNAUTÉ<span class="text-danger">.</span></h1>
                <p class="text-muted mb-0">Les conversations sont libres. La modération reste nécessaire.</p>
            </div>

            <a href="{{ route('admin.dashboard') }}" class="btn btn-dark">
                <i class="bi bi-arrow-left me-1"></i> Retour au QG
            </a>
        </div>
    </x-slot>

    <div class="container-fluid px-4 px-lg-5 py-4 ind-community-admin">

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <div class="row g-3 mb-4">
            @foreach ([['Toutes les publications', $statistics['total'], 'bi-chat-square-text'], ['Publiées', $statistics['published'], 'bi-check-circle'], ['En attente', $statistics['pending'], 'bi-hourglass-split'], ['Masquées', $statistics['hidden'], 'bi-eye-slash']] as $stat)
                <div class="col-6 col-xl-3">
                    <div class="ind-community-stat">
                        <span>{{ $stat[0] }}</span>
                        <i class="bi {{ $stat[2] }}"></i>
                        <strong>{{ $stat[1] }}</strong>
                    </div>
                </div>
            @endforeach
        </div>

        <section class="ind-community-panel">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
                <div>
                    <div class="ind-kicker">GESTION DES CONTENUS</div>
                    <h2 class="h4 fw-bold mb-0">PUBLICATIONS</h2>
                </div>

                <a href="{{ route('admin.reports.index') }}" class="btn btn-outline-danger">
                    <i class="bi bi-flag me-1"></i> Voir les signalements
                </a>
            </div>

            <form method="GET" action="{{ route('admin.community.index') }}" class="row g-2 mb-4">

                <div class="col-lg-5">
                    <input type="search" name="search" class="form-control" value="{{ request('search') }}"
                        placeholder="Rechercher une publication ou un membre...">
                </div>

                <div class="col-md-4 col-lg-3">
                    <select name="room" class="form-select">
                        <option value="">Tous les salons</option>
                        @foreach ($rooms as $room)
                            <option value="{{ $room->id }}" @selected(request('room') == $room->id)>
                                {{ $room->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4 col-lg-2">
                    <select name="status" class="form-select">
                        <option value="">Tous les statuts</option>
                        <option value="published" @selected(request('status') === 'published')>Publiées</option>
                        <option value="pending" @selected(request('status') === 'pending')>En attente</option>
                        <option value="hidden" @selected(request('status') === 'hidden')>Masquées</option>
                    </select>
                </div>

                <div class="col-md-4 col-lg-2 d-flex gap-2">
                    <button class="btn btn-danger flex-grow-1">
                        <i class="bi bi-search"></i>
                    </button>
                    <a href="{{ route('admin.community.index') }}" class="btn btn-outline-dark">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                </div>

            </form>

            <div class="table-responsive">
                <table class="table align-middle ind-community-table">
                    <thead>
                        <tr>
                            <th>PUBLICATION</th>
                            <th>AUTEUR</th>
                            <th>SALON</th>
                            <th>ACTIVITÉ</th>
                            <th>STATUT</th>
                            <th class="text-end">ACTIONS</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($posts as $post)
                            <tr>
                                <td style="min-width: 240px;">
                                    <strong>{{ $post->title ?: 'Publication sans titre' }}</strong>
                                    <div class="small text-muted mt-1">
                                        {{ \Illuminate\Support\Str::limit($post->body, 95) }}
                                    </div>

                                    @if ($post->is_pinned)
                                        <span class="badge bg-warning text-dark mt-2">
                                            <i class="bi bi-pin-angle-fill"></i> ÉPINGLÉE
                                        </span>
                                    @endif

                                    <div class="small text-muted mt-1">
                                        {{ $post->created_at?->format('d/m/Y à H:i') }}
                                    </div>
                                </td>

                                <td>
                                    {{ $post->user?->name ?? 'Compte supprimé' }}
                                </td>

                                <td>
                                    {{ $post->room?->name ?? 'Salon supprimé' }}
                                </td>

                                <td class="text-nowrap">
                                    <span title="Commentaires">
                                        <i class="bi bi-chat"></i>
                                        {{ $post->published_comments_count }}
                                    </span>
                                    <span class="ms-2" title="Réactions">
                                        <i class="bi bi-heart"></i>
                                        {{ $post->reactions_count }}
                                    </span>
                                </td>

                                <td>
                                    @if ($post->status === 'published')
                                        <span class="badge bg-success">PUBLIÉE</span>
                                    @elseif ($post->status === 'pending')
                                        <span class="badge bg-warning text-dark">EN ATTENTE</span>
                                    @else
                                        <span class="badge bg-secondary">MASQUÉE</span>
                                    @endif
                                </td>

                                <td class="text-end text-nowrap">

                                    @if (Route::has('communaute.posts.show') && $post->status === 'published')
                                        <a href="{{ route('communaute.posts.show', $post) }}"
                                            class="btn btn-sm btn-outline-dark" title="Voir">
                                            <i class="bi bi-box-arrow-up-right"></i>
                                        </a>
                                    @endif

                                    <form method="POST" action="{{ route('admin.community.pin', $post) }}"
                                        class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button class="btn btn-sm btn-outline-warning"
                                            title="{{ $post->is_pinned ? 'Désépingler' : 'Épingler' }}">
                                            <i class="bi bi-pin-angle"></i>
                                        </button>
                                    </form>

                                    <form method="POST" action="{{ route('admin.community.visibility', $post) }}"
                                        class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button class="btn btn-sm btn-outline-secondary"
                                            title="{{ $post->status === 'published' ? 'Masquer' : 'Publier' }}">
                                            <i
                                                class="bi {{ $post->status === 'published' ? 'bi-eye-slash' : 'bi-eye' }}"></i>
                                        </button>
                                    </form>

                                    <form method="POST" action="{{ route('admin.community.destroy', $post) }}"
                                        class="d-inline"
                                        onsubmit="return confirm('Supprimer définitivement cette publication de la communauté ?')">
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
                                    <i class="bi bi-chat-square display-6 d-block mb-2"></i>
                                    Aucune publication trouvée. Le calme avant la prochaine discussion.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                <x-ind-pagination :paginator="$posts" label="Publications" />
            </div>

        </section>

        <div class="ind-community-signature mt-5">
            INDOCILE — LE WEB HORS DES RANGS.
            <span>MODÉRATION / COMMUNAUTÉ</span>
        </div>

    </div>

    <style>
        .ind-community-admin {
            --ind-red: #D92727;
            --ind-black: #111;
            --ind-paper: #E8E3D5;
        }

        .ind-community-stat {
            position: relative;
            background: var(--ind-black);
            color: var(--ind-paper);
            padding: 20px;
            min-height: 125px;
            border-bottom: 3px solid var(--ind-red);
        }

        .ind-community-stat span {
            display: block;
            color: #aaa;
            font-size: .7rem;
            font-weight: 800;
            letter-spacing: .08em;
            text-transform: uppercase;
        }

        .ind-community-stat i {
            position: absolute;
            top: 17px;
            right: 18px;
            color: var(--ind-red);
            font-size: 1.3rem;
        }

        .ind-community-stat strong {
            display: block;
            margin-top: 15px;
            font-size: 2rem;
            line-height: 1;
        }

        .ind-community-panel {
            padding: 25px;
            background: #fff;
            border: 1px solid #dedbd3;
        }

        .ind-kicker {
            color: var(--ind-red);
            font-size: .7rem;
            font-weight: 900;
            letter-spacing: .12em;
            margin-bottom: 6px;
        }

        .ind-community-table thead th {
            padding: 13px;
            color: #fff;
            background: var(--ind-black);
            font-size: .68rem;
            letter-spacing: .07em;
            white-space: nowrap;
        }

        .ind-community-table tbody td {
            padding: 15px 13px;
        }

        .ind-community-signature {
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

        @media (max-width: 767px) {
            .ind-community-panel {
                padding: 15px;
            }
        }
    </style>

</x-app-layout>
