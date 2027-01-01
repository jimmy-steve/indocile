<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <span class="fw-bold text-uppercase">
                <i class="bi bi-journal-richtext text-danger me-2"></i>
                Administration / Fanzines
            </span>
        </div>
    </x-slot>

    @include('admin.fanzines._styles')


    <div class="ind-module-nav mb-4">
        <a href="{{ route('admin.fanzines.index') }}" class="ind-module-nav-item active">
            <i class="bi bi-journal-richtext"></i>
            <span>Fanzines</span>
            <small>Publications</small>
        </a>

        <a href="{{ route('admin.fanzine-issues.index') }}" class="ind-module-nav-item">
            <i class="bi bi-journals"></i>
            <span>Numéros</span>
            <small>Éditions et archives</small>
        </a>

        <a href="{{ route('admin.fanzine-contributors.index') }}" class="ind-module-nav-item">
            <i class="bi bi-people"></i>
            <span>Collaborateurs</span>
            <small>Auteurs et créateurs</small>
        </a>
    </div>

    <div class="container-fluid py-4 ind-fanzines-admin">

        <div class="ind-admin-heading">
            <div>
                <div class="ind-kicker">Archives indépendantes / Administration</div>
                <h1 class="ind-page-title">Les fanzines.</h1>
                <p class="ind-admin-description">
                    Gère les publications indépendantes qui font vivre la scène.
                </p>
            </div>

            <a href="{{ route('admin.fanzines.create') }}" class="ind-btn ind-btn-primary">
                <i class="bi bi-plus-lg"></i>
                Ajouter un fanzine
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">
                <i class="bi bi-check-circle me-2"></i>
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-triangle me-2"></i>
                {{ session('error') }}
            </div>
        @endif

        <div class="row g-3 mb-4">
            <div class="col-6 col-xl-3">
                <div class="ind-stat">
                    <div class="ind-stat-label">Publications</div>
                    <span class="ind-stat-value">{{ $statistics['total'] ?? 0 }}</span>
                </div>
            </div>

            <div class="col-6 col-xl-3">
                <div class="ind-stat">
                    <div class="ind-stat-label">Publiés</div>
                    <span class="ind-stat-value">{{ $statistics['published'] ?? 0 }}</span>
                </div>
            </div>

            <div class="col-6 col-xl-3">
                <div class="ind-stat">
                    <div class="ind-stat-label">Brouillons</div>
                    <span class="ind-stat-value">{{ $statistics['drafts'] ?? 0 }}</span>
                </div>
            </div>

            <div class="col-6 col-xl-3">
                <div class="ind-stat">
                    <div class="ind-stat-label">À la une</div>
                    <span class="ind-stat-value">{{ $statistics['featured'] ?? 0 }}</span>
                </div>
            </div>
        </div>

        <div class="ind-panel mb-4">
            <form action="{{ route('admin.fanzines.index') }}" method="GET">
                <div class="ind-toolbar">
                    <div class="flex-grow-1">
                        <input type="search" name="search" class="form-control" value="{{ request('search') }}"
                            placeholder="Rechercher un titre, un éditeur...">
                    </div>

                    <div style="min-width: 180px;">
                        <select name="status" class="form-select">
                            <option value="">Tous les statuts</option>
                            @foreach (\App\Models\Fanzine::statuses() as $value => $label)
                                <option value="{{ $value }}" @selected(request('status') === $value)>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div style="min-width: 170px;">
                        <select name="filter" class="form-select">
                            <option value="">Toutes les publications</option>
                            <option value="featured" @selected(request('filter') === 'featured')>
                                À la une
                            </option>
                        </select>
                    </div>

                    <button type="submit" class="ind-btn ind-btn-primary">
                        <i class="bi bi-search"></i> Filtrer
                    </button>

                    <a href="{{ route('admin.fanzines.index') }}" class="ind-btn">
                        Réinitialiser
                    </a>
                </div>
            </form>
        </div>

        <div class="ind-panel">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                <div>
                    <h2 class="h5 fw-bold text-white mb-1">Répertoire des publications</h2>
                    <div class="ind-muted">
                        {{ $fanzines->total() }} résultat(s)
                    </div>
                </div>
            </div>

            @if ($fanzines->count())
                <div class="table-responsive">
                    <table class="ind-table">
                        <thead>
                            <tr>
                                <th>Couverture</th>
                                <th>Publication</th>
                                <th>Éditeur</th>
                                <th>Numéros</th>
                                <th>Statut</th>
                                <th>Vedette</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($fanzines as $fanzine)
                                <tr>
                                    <td>
                                        @if ($fanzine->cover_image)
                                            <img src="{{ asset('storage/' . $fanzine->cover_image) }}"
                                                alt="{{ $fanzine->cover_image_alt ?: $fanzine->name }}"
                                                class="ind-cover-thumb">
                                        @else
                                            <div class="ind-cover-placeholder">
                                                <i class="bi bi-journal"></i>
                                            </div>
                                        @endif
                                    </td>

                                    <td>
                                        <a href="{{ route('admin.fanzines.show', $fanzine) }}" class="ind-item-title">
                                            {{ $fanzine->name }}
                                        </a>

                                        @if ($fanzine->subtitle)
                                            <div class="ind-muted">{{ $fanzine->subtitle }}</div>
                                        @endif

                                        <div class="ind-muted">
                                            {{ $fanzine->country ?: 'Pays non précisé' }}
                                            @if ($fanzine->language)
                                                · {{ $fanzine->language }}
                                            @endif
                                        </div>
                                    </td>

                                    <td>
                                        {{ $fanzine->publisher ?: '—' }}
                                    </td>

                                    <td>
                                        <span class="fw-bold">{{ $fanzine->issues_count }}</span>
                                    </td>

                                    <td>
                                        <span class="ind-status ind-status-{{ $fanzine->status }}">
                                            {{ \App\Models\Fanzine::statuses()[$fanzine->status] ?? $fanzine->status }}
                                        </span>
                                    </td>

                                    <td>
                                        @if ($fanzine->is_featured)
                                            <span class="ind-featured">
                                                <i class="bi bi-star-fill"></i> À la une
                                            </span>
                                        @else
                                            <span class="ind-muted">Non</span>
                                        @endif
                                    </td>

                                    <td>
                                        <div class="d-flex justify-content-end gap-1 flex-wrap">
                                            <a href="{{ route('admin.fanzines.show', $fanzine) }}" class="ind-btn"
                                                title="Consulter">
                                                <i class="bi bi-eye"></i>
                                            </a>

                                            <a href="{{ route('admin.fanzines.edit', $fanzine) }}" class="ind-btn"
                                                title="Modifier">
                                                <i class="bi bi-pencil"></i>
                                            </a>

                                            <form action="{{ route('admin.fanzines.featured', $fanzine) }}"
                                                method="POST">
                                                @csrf
                                                @method('PATCH')

                                                <button type="submit" class="ind-btn"
                                                    title="{{ $fanzine->is_featured ? 'Retirer de la une' : 'Mettre à la une' }}">
                                                    <i
                                                        class="bi {{ $fanzine->is_featured ? 'bi-star-fill text-danger' : 'bi-star' }}"></i>
                                                </button>
                                            </form>

                                            <form action="{{ route('admin.fanzines.destroy', $fanzine) }}"
                                                method="POST"
                                                onsubmit="return confirm('Supprimer ce fanzine ? Cette action est irréversible.')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="ind-btn ind-btn-danger"
                                                    title="Supprimer">
                                                    <i class="bi bi-trash3"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $fanzines->links() }}
                </div>
            @else
                <div class="ind-empty">
                    <i class="bi bi-journal-x"></i>
                    <h3 class="h5 fw-bold text-white">Aucun fanzine trouvé.</h3>
                    <p>Le répertoire est encore vide. C'est le moment de le remplir.</p>
                    <a href="{{ route('admin.fanzines.create') }}" class="ind-btn ind-btn-primary">
                        Ajouter une publication
                    </a>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
