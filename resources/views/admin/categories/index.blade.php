<x-app-layout>

    <x-slot name="header">
        <div class="text-danger small fw-bold">INDOCILE / ORGANISATION</div>
        <h1 class="h2 fw-bold mb-0">CATÉGORIES<span class="text-danger">.</span></h1>
        <p class="mb-0">Classer les idées sans les enfermer.</p>
    </x-slot>

    <div class="container-fluid px-4 px-lg-5 py-4">

        @include('admin.partials.alerts')

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <strong>{{ $categories->total() }}</strong>
                <span class="text-muted">catégories répertoriées</span>
            </div>

            <a href="{{ route('admin.categories.create') }}" class="btn btn-danger">
                <i class="bi bi-plus-lg me-1"></i> Nouvelle catégorie
            </a>
        </div>

        <div class="ind-admin-panel">
            <div class="table-responsive">
                <table class="table align-middle mb-0">

                    <thead class="table-dark">
                        <tr>
                            <th>CATÉGORIE</th>
                            <th>PARENTE</th>
                            <th>ARTICLES</th>
                            <th>ORDRE</th>
                            <th>STATUT</th>
                            <th class="text-end">ACTIONS</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($categories as $category)
                            <tr>
                                <td>
                                    <strong>{{ $category->name }}</strong>
                                    <div class="small text-muted">{{ $category->slug }}</div>
                                </td>

                                <td>{{ $category->parent?->name ?? 'Principale' }}</td>

                                <td>{{ $category->articles_count }}</td>

                                <td>{{ $category->sort_order }}</td>

                                <td>
                                    <span class="badge bg-{{ $category->is_active ? 'success' : 'secondary' }}">
                                        {{ $category->is_active ? 'ACTIVE' : 'INACTIVE' }}
                                    </span>
                                </td>

                                <td class="text-end text-nowrap">
                                    <a href="{{ route('admin.categories.edit', $category) }}"
                                        class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    <form method="POST" action="{{ route('admin.categories.destroy', $category) }}"
                                        class="d-inline" onsubmit="return confirm('Supprimer cette catégorie ?')">
                                        @csrf
                                        @method('DELETE')

                                        <button class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    Aucune catégorie pour le moment.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            <div class="p-3">
                {{ $categories->links() }}
            </div>
        </div>

    </div>
</x-app-layout>
