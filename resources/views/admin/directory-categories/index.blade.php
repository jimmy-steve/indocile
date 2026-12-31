<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <div class="text-danger small fw-bold">INDOCILE / RÉPERTOIRE INDÉPENDANT</div>
                <h1 class="h2 fw-bold mb-0">
                    CATÉGORIES<span class="text-danger">.</span>
                </h1>
                <p class="text-muted mb-0">
                    Organiser les lieux, les organismes et les ressources culturelles.
                </p>
            </div>

            <div class="d-flex gap-2">
                <a href="{{ route('admin.directory-entries.index') }}" class="btn btn-outline-dark fw-bold">
                    <i class="bi bi-journal-richtext me-1"></i> LES FICHES
                </a>

                <a href="{{ route('admin.directory-categories.create') }}" class="btn btn-danger fw-bold">
                    <i class="bi bi-plus-lg me-1"></i> NOUVELLE CATÉGORIE
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-4">
        <div class="container-fluid">

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                    <span class="fw-bold">CLASSIFICATION DU RÉPERTOIRE</span>
                    <span class="badge bg-danger">{{ $categories->total() }} catégorie(s)</span>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>CATÉGORIE</th>
                                <th>IDENTIFIANT</th>
                                <th>FICHES ASSOCIÉES</th>
                                <th>ORDRE</th>
                                <th>ÉTAT</th>
                                <th class="text-end">ACTIONS</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($categories as $category)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-3">
                                            @if ($category->image)
                                                <img src="{{ asset('storage/' . $category->image) }}"
                                                    alt="{{ $category->name }}" class="rounded border"
                                                    style="width: 48px; height: 48px; object-fit: cover;">
                                            @else
                                                <div class="rounded border bg-light d-flex align-items-center justify-content-center"
                                                    style="width: 48px; height: 48px;">
                                                    <i class="{{ $category->icon ?: 'bi bi-tag' }} fs-4 text-muted"></i>
                                                </div>
                                            @endif

                                            <div>
                                                <div class="fw-bold">{{ $category->name }}</div>
                                                <small class="text-muted">
                                                    {{ $category->description ? \Illuminate\Support\Str::limit($category->description, 75) : 'Aucune description' }}
                                                </small>
                                            </div>
                                        </div>
                                    </td>

                                    <td><code>{{ $category->slug }}</code></td>

                                    <td>
                                        <span class="badge bg-light text-dark border">
                                            {{ $category->entries_count }} fiche(s)
                                        </span>
                                    </td>

                                    <td>{{ $category->sort_order }}</td>

                                    <td>
                                        @if ($category->is_active)
                                            <span class="badge bg-success">Active</span>
                                        @else
                                            <span class="badge bg-secondary">Inactive</span>
                                        @endif
                                    </td>

                                    <td class="text-end text-nowrap">
                                        <a href="{{ route('admin.directory-categories.show', $category) }}"
                                            class="btn btn-sm btn-outline-dark" title="Consulter">
                                            <i class="bi bi-eye"></i>
                                        </a>

                                        <a href="{{ route('admin.directory-categories.edit', $category) }}"
                                            class="btn btn-sm btn-outline-primary" title="Modifier">
                                            <i class="bi bi-pencil"></i>
                                        </a>

                                        <form action="{{ route('admin.directory-categories.destroy', $category) }}"
                                            method="POST" class="d-inline"
                                            onsubmit="return confirm('Supprimer cette catégorie ? Les associations avec les fiches seront également supprimées.');">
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
                                    <td colspan="6" class="text-center py-5">
                                        <i class="bi bi-tags display-5 text-muted"></i>
                                        <h5 class="mt-3">Aucune catégorie créée.</h5>
                                        <p class="text-muted">Commence par organiser ton répertoire.</p>
                                        <a href="{{ route('admin.directory-categories.create') }}"
                                            class="btn btn-danger">
                                            Créer une catégorie
                                        </a>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($categories->hasPages())
                    <div class="card-footer bg-white">
                        {{ $categories->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
