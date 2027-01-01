<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <span class="cp-kicker">INDOCILE / QUARTIER GÉNÉRAL</span>
                <h1 class="cp-page-title">PUBLICATIONS</h1>
                <p class="text-muted mb-0">Le quartier prend la parole.</p>
            </div>

            <a href="{{ route('admin.community-posts.create') }}" class="btn btn-danger">
                <i class="bi bi-plus-lg me-1"></i> Nouvelle publication
            </a>
        </div>
    </x-slot>

    <style>
        .cp-kicker {
            font-size: .7rem;
            letter-spacing: .18em;
            font-weight: 800;
            color: #e45b36;
        }

        .cp-page-title {
            font-weight: 900;
            letter-spacing: -.055em;
            margin: .25rem 0;
        }

        .cp-stat {
            background: #191919;
            color: #fff;
            border: 1px solid #333;
            padding: 20px;
            height: 100%;
        }

        .cp-stat small {
            color: #aaa;
            text-transform: uppercase;
            letter-spacing: .12em;
            font-size: .68rem;
        }

        .cp-stat strong {
            display: block;
            font-size: 2rem;
            font-weight: 900;
            margin-top: 5px;
        }

        .cp-panel {
            background: #fff;
            border: 1px solid #e8e1d8;
            padding: 20px;
        }

        .cp-table th {
            font-size: .68rem;
            text-transform: uppercase;
            letter-spacing: .1em;
            color: #777;
            white-space: nowrap;
        }

        .cp-table td {
            vertical-align: middle;
        }

        .cp-thumb {
            width: 66px;
            height: 56px;
            object-fit: cover;
            background: #eee;
        }

        .cp-status {
            display: inline-block;
            padding: 5px 9px;
            font-size: .7rem;
            font-weight: 800;
            text-transform: uppercase;
        }

        .cp-published {
            background: #d9f2df;
            color: #176b34;
        }

        .cp-pending {
            background: #fff0c9;
            color: #805900;
        }

        .cp-hidden {
            background: #eee;
            color: #555;
        }

        .cp-post-title {
            font-weight: 800;
            color: #171717;
            text-decoration: none;
        }

        .cp-post-title:hover {
            color: #d9482b;
        }

        .cp-filter-label {
            font-size: .7rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .08em;
        }
    </style>

    <div class="container-fluid py-4">

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="row g-3 mb-4">
            <div class="col-6 col-xl">
                <div class="cp-stat">
                    <small>Total publications</small>
                    <strong>{{ $statistics['total'] }}</strong>
                </div>
            </div>
            <div class="col-6 col-xl">
                <div class="cp-stat">
                    <small>Publiées</small>
                    <strong>{{ $statistics['published'] }}</strong>
                </div>
            </div>
            <div class="col-6 col-xl">
                <div class="cp-stat">
                    <small>En attente</small>
                    <strong>{{ $statistics['pending'] }}</strong>
                </div>
            </div>
            <div class="col-6 col-xl">
                <div class="cp-stat">
                    <small>Masquées</small>
                    <strong>{{ $statistics['hidden'] }}</strong>
                </div>
            </div>
            <div class="col-6 col-xl">
                <div class="cp-stat">
                    <small>Épinglées</small>
                    <strong>{{ $statistics['pinned'] }}</strong>
                </div>
            </div>
        </div>

        <div class="cp-panel mb-4">
            <form method="GET" action="{{ route('admin.community-posts.index') }}">
                <div class="row g-3 align-items-end">
                    <div class="col-lg-5">
                        <label class="cp-filter-label mb-2">Rechercher</label>
                        <input type="search" name="search" class="form-control" value="{{ request('search') }}"
                            placeholder="Titre ou contenu...">
                    </div>

                    <div class="col-lg-3">
                        <label class="cp-filter-label mb-2">Salon</label>
                        <select name="room" class="form-select">
                            <option value="">Tous les salons</option>
                            @foreach ($rooms as $room)
                                <option value="{{ $room->id }}" @selected(request('room') == $room->id)>
                                    {{ $room->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-lg-2">
                        <label class="cp-filter-label mb-2">Statut</label>
                        <select name="status" class="form-select">
                            <option value="">Tous</option>
                            @foreach (\App\Models\CommunityPost::statuses() as $value => $label)
                                <option value="{{ $value }}" @selected(request('status') === $value)>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-lg-2 d-flex gap-2">
                        <button class="btn btn-dark flex-grow-1" type="submit">
                            <i class="bi bi-search"></i> Filtrer
                        </button>
                        <a href="{{ route('admin.community-posts.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-x-lg"></i>
                        </a>
                    </div>
                </div>
            </form>
        </div>

        <div class="cp-panel">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <span class="cp-kicker">ESPACE COMMUNAUTAIRE</span>
                    <h2 class="h5 fw-bold mb-0">Toutes les publications</h2>
                </div>
                <span class="text-muted small">{{ $posts->total() }} résultat(s)</span>
            </div>

            <div class="table-responsive">
                <table class="table cp-table align-middle">
                    <thead>
                        <tr>
                            <th>Publication</th>
                            <th>Salon</th>
                            <th>Auteur</th>
                            <th>Interactions</th>
                            <th>Statut</th>
                            <th>Options</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($posts as $post)
                            @php
                                $cover = $post->mediaCollection('cover')->first();
                                $imageUrl =
                                    $cover?->url ?? ($post->image_path ? asset('storage/' . $post->image_path) : null);

                                $statusClass = match ($post->status) {
                                    'published' => 'cp-published',
                                    'pending' => 'cp-pending',
                                    default => 'cp-hidden',
                                };
                            @endphp

                            <tr>
                                <td style="min-width:260px">
                                    <div class="d-flex align-items-center gap-3">
                                        @if ($imageUrl)
                                            <img src="{{ $imageUrl }}" class="cp-thumb"
                                                alt="{{ $cover?->alt_text ?? '' }}">
                                        @else
                                            <div class="cp-thumb d-flex align-items-center justify-content-center">
                                                <i class="bi bi-image text-muted fs-4"></i>
                                            </div>
                                        @endif

                                        <div>
                                            <a href="{{ route('admin.community-posts.show', ['post' => $post->id]) }}"
                                                class="cp-post-title">
                                                {{ $post->title ?: 'Publication sans titre' }}
                                            </a>
                                            <div class="small text-muted">
                                                {{ \Illuminate\Support\Str::limit(strip_tags($post->body), 75) }}
                                            </div>
                                            <div class="small text-muted">
                                                {{ $post->created_at?->format('d/m/Y à H:i') }}
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                <td>{{ $post->room?->name ?? 'Salon supprimé' }}</td>
                                <td>{{ $post->user?->name ?? 'Utilisateur supprimé' }}</td>

                                <td class="small text-muted">
                                    <div><i class="bi bi-chat me-1"></i>{{ $post->comments_count }}</div>
                                    <div><i class="bi bi-heart me-1"></i>{{ $post->reactions_count }}</div>
                                    <div><i class="bi bi-flag me-1"></i>{{ $post->reports_count }}</div>
                                </td>

                                <td>
                                    <span class="cp-status {{ $statusClass }}">
                                        {{ \App\Models\CommunityPost::statuses()[$post->status] ?? $post->status }}
                                    </span>
                                </td>

                                <td class="small">
                                    @if ($post->is_pinned)
                                        <span class="d-block text-danger fw-bold"><i class="bi bi-pin-angle-fill"></i>
                                            Épinglée</span>
                                    @endif
                                    @if ($post->allow_comments)
                                        <span class="text-muted"><i class="bi bi-chat-dots"></i> Commentaires
                                            ouverts</span>
                                    @else
                                        <span class="text-muted"><i class="bi bi-chat-dots"></i> Commentaires
                                            fermés</span>
                                    @endif
                                </td>

                                <td class="text-end text-nowrap">
                                    <a href="{{ route('admin.community-posts.show', ['post' => $post->id]) }}"
                                        class="btn btn-sm btn-outline-dark" title="Voir">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.community-posts.edit', ['post' => $post->id]) }}"
                                        class="btn btn-sm btn-outline-primary" title="Modifier">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form method="POST"
                                        action="{{ route('admin.community-posts.destroy', ['post' => $post->id]) }}"
                                        class="d-inline" onsubmit="return confirm('Retirer cette publication ?')">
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
                                    <i class="bi bi-chat-square-text fs-1 d-block mb-2"></i>
                                    Aucune publication trouvée.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $posts->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
