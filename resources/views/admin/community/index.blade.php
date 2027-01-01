<x-app-layout>

    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <div class="text-danger small fw-bold">INDOCILE / MODÉRATION</div>
                <h1 class="h2 fw-bold mb-0">COMMUNAUTÉ<span class="text-danger">.</span></h1>
                <p class="text-muted mb-0">
                    Les conversations sont libres. La modération reste nécessaire.
                </p>
            </div>

            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.dashboard') }}" class="btn btn-dark">
                    <i class="bi bi-arrow-left me-1"></i> Retour au QG
                </a>

                <a href="{{ route('admin.community-posts.create') }}" class="btn btn-danger">
                    <i class="bi bi-plus-lg me-1"></i> Nouvelle publication
                </a>
            </div>
        </div>
    </x-slot>

    <div class="container-fluid px-4 px-lg-5 py-4 ind-community-admin">

        {{-- Messages --}}
        @if (session('success'))
            <div class="alert alert-success">
                <i class="bi bi-check-circle me-2"></i>
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        {{-- Statistiques --}}
        <div class="row g-3 mb-4">

            @foreach ([['Toutes les publications', $statistics['total'], 'bi-chat-square-text'], ['Publiées', $statistics['published'], 'bi-check-circle'], ['En attente', $statistics['pending'], 'bi-hourglass-split'], ['Masquées', $statistics['hidden'], 'bi-eye-slash'], ['Épinglées', $statistics['pinned'] ?? 0, 'bi-pin-angle-fill']] as $stat)
                <div class="col-6 col-xl">
                    <div class="ind-community-stat">
                        <span>{{ $stat[0] }}</span>
                        <i class="bi {{ $stat[2] }}"></i>
                        <strong>{{ $stat[1] }}</strong>
                    </div>
                </div>
            @endforeach

        </div>

        {{-- Tableau des publications --}}
        <section class="ind-community-panel">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

                <div>
                    <div class="ind-kicker">GESTION DES CONTENUS</div>
                    <h2 class="h4 fw-bold mb-0">PUBLICATIONS</h2>
                    <small class="text-muted">
                        Gestion éditoriale et modération du quartier.
                    </small>
                </div>

                <div class="d-flex flex-wrap gap-2">

                    <a href="{{ route('admin.reports.index') }}" class="btn btn-outline-danger">
                        <i class="bi bi-flag me-1"></i>
                        Voir les signalements
                    </a>

                    <a href="{{ route('admin.community-posts.create') }}" class="btn btn-dark">
                        <i class="bi bi-plus-lg me-1"></i>
                        Créer une publication
                    </a>

                </div>
            </div>

            {{-- Filtres --}}
            <form method="GET" action="{{ route('admin.community-posts.index') }}" class="row g-2 mb-4">

                <div class="col-lg-5">
                    <input type="search" name="search" class="form-control" value="{{ request('search') }}"
                        placeholder="Rechercher une publication...">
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

                        @foreach (\App\Models\CommunityPost::statuses() as $value => $label)
                            <option value="{{ $value }}" @selected(request('status') === $value)>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4 col-lg-2 d-flex gap-2">
                    <button type="submit" class="btn btn-danger flex-grow-1">
                        <i class="bi bi-search"></i>
                    </button>

                    <a href="{{ route('admin.community-posts.index') }}" class="btn btn-outline-dark">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                </div>

            </form>

            {{-- Tableau --}}
            <div class="table-responsive">

                <table class="table align-middle ind-community-table">

                    <thead>
                        <tr>
                            <th>PUBLICATION</th>
                            <th>AUTEUR</th>
                            <th>SALON</th>
                            <th>ACTIVITÉ</th>
                            <th>STATUT</th>
                            <th>OPTIONS</th>
                            <th class="text-end">ACTIONS</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($posts as $post)
                            @php
                                $cover = $post->mediaCollection('cover')->first();

                                $imageUrl =
                                    $cover?->url ?? ($post->image_path ? asset('storage/' . $post->image_path) : null);

                                $statusLabel = \App\Models\CommunityPost::statuses()[$post->status] ?? $post->status;
                            @endphp

                            <tr>

                                {{-- Publication --}}
                                <td style="min-width:280px;">

                                    <div class="d-flex align-items-start gap-3">

                                        @if ($imageUrl)
                                            <img src="{{ $imageUrl }}" class="ind-community-thumb"
                                                alt="{{ $cover?->alt_text ?? '' }}">
                                        @else
                                            <div class="ind-community-thumb ind-community-no-image">
                                                <i class="bi bi-image"></i>
                                            </div>
                                        @endif

                                        <div>

                                            <a href="{{ route('admin.community-posts.show', ['post' => $post->id]) }}"
                                                class="ind-community-post-title">
                                                {{ $post->title ?: 'Publication sans titre' }}
                                            </a>

                                            <div class="small text-muted mt-1">
                                                {{ \Illuminate\Support\Str::limit(strip_tags($post->body), 95) }}
                                            </div>

                                            @if ($post->is_pinned)
                                                <span class="badge bg-warning text-dark mt-2">
                                                    <i class="bi bi-pin-angle-fill"></i>
                                                    ÉPINGLÉE
                                                </span>
                                            @endif

                                            <div class="small text-muted mt-1">
                                                {{ $post->created_at?->format('d/m/Y à H:i') }}
                                            </div>

                                        </div>

                                    </div>

                                </td>

                                {{-- Auteur --}}
                                <td>
                                    <div class="fw-semibold">
                                        {{ $post->user?->name ?? 'Compte supprimé' }}
                                    </div>
                                </td>

                                {{-- Salon --}}
                                <td>
                                    {{ $post->room?->name ?? 'Salon supprimé' }}
                                </td>

                                {{-- Activité --}}
                                <td class="text-nowrap">

                                    <span title="Commentaires publiés">
                                        <i class="bi bi-chat"></i>
                                        {{ $post->published_comments_count }}
                                    </span>

                                    <span class="ms-2" title="Réactions">
                                        <i class="bi bi-heart"></i>
                                        {{ $post->reactions_count }}
                                    </span>

                                    <span class="ms-2" title="Signalements">
                                        <i class="bi bi-flag"></i>
                                        {{ $post->reports_count }}
                                    </span>

                                </td>

                                {{-- Statut --}}
                                <td>

                                    @if ($post->status === 'published')
                                        <span class="badge bg-success">PUBLIÉE</span>
                                    @elseif ($post->status === 'pending')
                                        <span class="badge bg-warning text-dark">EN ATTENTE</span>
                                    @else
                                        <span class="badge bg-secondary">MASQUÉE</span>
                                    @endif

                                </td>

                                {{-- Options --}}
                                <td class="small">

                                    @if ($post->is_pinned)
                                        <span class="d-block text-danger fw-bold">
                                            <i class="bi bi-pin-angle-fill"></i>
                                            Épinglée
                                        </span>
                                    @endif

                                    @if ($post->allow_comments)
                                        <span class="text-muted">
                                            <i class="bi bi-chat-dots"></i>
                                            Commentaires ouverts
                                        </span>
                                    @else
                                        <span class="text-muted">
                                            <i class="bi bi-chat-dots"></i>
                                            Commentaires fermés
                                        </span>
                                    @endif

                                </td>

                                {{-- Actions --}}
                                <td class="text-end text-nowrap">

                                    {{-- Voir la publication publique --}}
                                    @if (Route::has('communaute.posts.show') && $post->status === 'published')
                                        <a href="{{ route('communaute.posts.show', $post) }}"
                                            class="btn btn-sm btn-outline-dark" target="_blank"
                                            rel="noopener noreferrer" title="Voir sur le site">
                                            <i class="bi bi-box-arrow-up-right"></i>
                                        </a>
                                    @endif

                                    {{-- Fiche administration --}}
                                    <a href="{{ route('admin.community-posts.show', ['post' => $post->id]) }}"
                                        class="btn btn-sm btn-outline-secondary" title="Consulter">
                                        <i class="bi bi-eye"></i>
                                    </a>

                                    {{-- Modifier --}}
                                    <a href="{{ route('admin.community-posts.edit', ['post' => $post->id]) }}"
                                        class="btn btn-sm btn-outline-primary" title="Modifier">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    {{-- Épingler / désépingler --}}
                                    <form method="POST" action="{{ route('admin.community.pin', $post) }}"
                                        class="d-inline">

                                        @csrf
                                        @method('PATCH')

                                        <button type="submit" class="btn btn-sm btn-outline-warning"
                                            title="{{ $post->is_pinned ? 'Désépingler' : 'Épingler' }}">

                                            <i class="bi bi-pin-angle"></i>

                                        </button>

                                    </form>

                                    {{-- Publier / masquer --}}
                                    <form method="POST" action="{{ route('admin.community.visibility', $post) }}"
                                        class="d-inline">

                                        @csrf
                                        @method('PATCH')

                                        <button type="submit" class="btn btn-sm btn-outline-secondary"
                                            title="{{ $post->status === 'published' ? 'Masquer' : 'Publier' }}">

                                            <i
                                                class="bi {{ $post->status === 'published' ? 'bi-eye-slash' : 'bi-eye' }}"></i>

                                        </button>

                                    </form>

                                    {{-- Supprimer --}}
                                    <form method="POST"
                                        action="{{ route('admin.community-posts.destroy', ['post' => $post->id]) }}"
                                        class="d-inline"
                                        onsubmit="return confirm('Supprimer cette publication de la communauté ?')">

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
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="bi bi-chat-square display-6 d-block mb-2"></i>
                                    Aucune publication trouvée.
                                    Le calme avant la prochaine discussion.
                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- Pagination INDOCILE --}}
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

        .ind-community-thumb {
            width: 66px;
            height: 58px;
            flex: 0 0 66px;
            object-fit: cover;
            background: #eee;
        }

        .ind-community-no-image {
            display: flex;
            align-items: center;
            justify-content: center;
            color: #aaa;
            font-size: 1.4rem;
        }

        .ind-community-post-title {
            color: #171717;
            font-weight: 800;
            text-decoration: none;
        }

        .ind-community-post-title:hover {
            color: var(--ind-red);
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
