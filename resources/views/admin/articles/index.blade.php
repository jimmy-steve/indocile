<x-app-layout>

    <x-slot name="header">
        <div class="text-danger small fw-bold">INDOCILE / ÉDITORIAL</div>
        <h1 class="h2 fw-bold mb-0">ARTICLES<span class="text-danger">.</span></h1>
        <p class="mb-0">Le contenu. Les idées. Les publications.</p>
    </x-slot>

    <div class="container-fluid px-4 px-lg-5 py-4">

        @include('admin.partials.alerts')

        <div class="row g-3 mb-4">
            @foreach ([['TOTAL', $statistics['total'], 'bi-files'], ['PUBLIÉS', $statistics['published'], 'bi-check-circle'], ['BROUILLONS', $statistics['drafts'], 'bi-pencil'], ['ARCHIVÉS', $statistics['archived'], 'bi-archive']] as [$label, $value, $icon])
                <div class="col-6 col-xl-3">
                    <div class="ind-admin-stat">
                        <div class="d-flex justify-content-between">
                            <span>{{ $label }}</span>
                            <i class="bi {{ $icon }}"></i>
                        </div>
                        <div class="ind-admin-stat-number">{{ $value }}</div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="d-flex justify-content-between flex-wrap gap-3 mb-3">
            <form method="GET" class="row g-2 flex-grow-1">

                <div class="col-md-5">
                    <input type="search" name="search" class="form-control" value="{{ request('search') }}"
                        placeholder="Rechercher un article...">
                </div>

                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="">Tous les statuts</option>
                        @foreach ($statuses ?? \App\Models\Article::statuses() as $key => $label)
                            <option value="{{ $key }}" @selected(request('status') === $key)>
                                {{ $label }}
                            </option>
                        @endforeach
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

                <div class="col-md-1">
                    <button class="btn btn-dark w-100" aria-label="Rechercher">
                        <i class="bi bi-search"></i>
                    </button>
                </div>

            </form>

            <a href="{{ route('admin.articles.create') }}" class="btn btn-danger">
                <i class="bi bi-plus-lg me-1"></i>
                Nouvel article
            </a>
        </div>

        <div class="ind-admin-panel">
            <div class="table-responsive">
                <table class="table align-middle mb-0">

                    <thead class="table-dark">
                        <tr>
                            <th>ARTICLE</th>
                            <th>CATÉGORIE</th>
                            <th>AUTEUR</th>
                            <th>STATUT</th>
                            <th>DATE</th>
                            <th class="text-end">ACTIONS</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($articles as $article)
                            <tr>
                                <td>
                                    <strong>{{ $article->title }}</strong>
                                    @if ($article->is_featured)
                                        <span class="badge bg-warning text-dark ms-1">VEDette</span>
                                    @endif
                                    <div class="small text-muted">{{ $article->slug }}</div>
                                </td>

                                <td>{{ $article->category?->name ?? '—' }}</td>

                                <td>{{ $article->author?->name ?? '—' }}</td>

                                <td>
                                    @php
                                        $statusColors = [
                                            'published' => 'success',
                                            'draft' => 'secondary',
                                            'review' => 'warning',
                                            'scheduled' => 'info',
                                            'archived' => 'dark',
                                        ];
                                    @endphp

                                    <span class="badge bg-{{ $statusColors[$article->status] ?? 'secondary' }}">
                                        {{ \App\Models\Article::statuses()[$article->status] ?? $article->status }}
                                    </span>
                                </td>

                                <td>
                                    {{ $article->published_at?->format('d/m/Y') ?? $article->created_at?->format('d/m/Y') }}
                                </td>

                                <td class="text-end text-nowrap">
                                    <a href="{{ route('admin.articles.show', $article) }}"
                                        class="btn btn-sm btn-outline-dark" title="Consulter">
                                        <i class="bi bi-eye"></i>
                                    </a>

                                    <a href="{{ route('admin.articles.edit', $article) }}"
                                        class="btn btn-sm btn-outline-primary" title="Modifier">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    <form action="{{ route('admin.articles.destroy', $article) }}" method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('Déplacer cet article dans les éléments supprimés ?')">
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
                                <td colspan="6" class="text-center py-5">
                                    <i class="bi bi-journal-x fs-1 text-muted"></i>
                                    <p class="fw-bold mt-2 mb-1">Aucun article trouvé.</p>
                                    <p class="text-muted small">C'est le moment d'écrire quelque chose.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            <div class="p-3">
                {{ $articles->links() }}
            </div>
        </div>

    </div>

</x-app-layout>
