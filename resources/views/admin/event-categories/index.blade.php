<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <div class="text-danger small fw-bold">INDOCILE / AGENDA CULTUREL</div>
                <h1 class="h2 fw-bold mb-0">
                    CATÉGORIES D'ÉVÉNEMENTS<span class="text-danger">.</span>
                </h1>
                <p class="text-muted mb-0">
                    Organiser les événements de la scène culturelle indépendante.
                </p>
            </div>

            <a href="{{ route('admin.event-categories.create') }}" class="btn btn-danger fw-bold">
                <i class="bi bi-plus-lg me-1"></i> NOUVELLE CATÉGORIE
            </a>
        </div>
    </x-slot>

    {{-- NAVIGATION DU MODULE ÉVÉNEMENTS --}}
    <div class="container-fluid pt-4">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 border-bottom pb-3">

            <div class="d-flex flex-wrap gap-2">

                <a href="{{ route('admin.events.index') }}"
                    class="btn btn-sm fw-bold {{ request()->routeIs('admin.events.*') ? 'btn-danger' : 'btn-outline-dark' }}">
                    <i class="bi bi-calendar-event me-1"></i>
                    ÉVÉNEMENTS
                </a>

                <a href="{{ route('admin.event-categories.index') }}"
                    class="btn btn-sm fw-bold {{ request()->routeIs('admin.event-categories.*') ? 'btn-danger' : 'btn-outline-dark' }}">
                    <i class="bi bi-tags me-1"></i>
                    CATÉGORIES
                </a>

            </div>

            <div class="d-flex flex-wrap gap-2">

                <a href="{{ route('admin.events.create') }}" class="btn btn-sm btn-outline-danger">
                    <i class="bi bi-plus-lg me-1"></i>
                    NOUVEL ÉVÉNEMENT
                </a>

                <a href="{{ route('admin.event-categories.create') }}" class="btn btn-sm btn-outline-danger">
                    <i class="bi bi-plus-lg me-1"></i>
                    NOUVELLE CATÉGORIE
                </a>

            </div>

        </div>
    </div>

    <div class="container-fluid py-4">

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="text-muted small fw-bold">CATÉGORIES</div>
                        <div class="display-6 fw-bold">{{ $categories->total() }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-dark text-white py-3">
                <strong>RÉPERTOIRE DES CATÉGORIES</strong>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>CATÉGORIE</th>
                            <th>IDENTIFIANT</th>
                            <th>ÉVÉNEMENTS</th>
                            <th>ORDRE</th>
                            <th>STATUT</th>
                            <th class="text-end">ACTIONS</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($categories as $category)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        @if ($category->image)
                                            <img src="{{ asset('storage/' . $category->image) }}" alt=""
                                                width="48" height="48" class="rounded object-fit-cover">
                                        @else
                                            <div class="bg-light rounded d-flex align-items-center justify-content-center"
                                                style="width:48px;height:48px">
                                                <i class="{{ $category->icon ?: 'bi bi-calendar-event' }} fs-4"></i>
                                            </div>
                                        @endif

                                        <div>
                                            <strong>{{ $category->name }}</strong>
                                            <div class="small text-muted">
                                                {{ Str::limit($category->description, 65) }}
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                <td><code>{{ $category->slug }}</code></td>

                                <td>
                                    <span class="badge bg-secondary">
                                        {{ $category->events_count }}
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

                                <td class="text-end">
                                    <a href="{{ route('admin.event-categories.show', $category) }}"
                                        class="btn btn-sm btn-outline-dark" title="Consulter">
                                        <i class="bi bi-eye"></i>
                                    </a>

                                    <a href="{{ route('admin.event-categories.edit', $category) }}"
                                        class="btn btn-sm btn-outline-primary" title="Modifier">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    <form action="{{ route('admin.event-categories.destroy', $category) }}"
                                        method="POST" class="d-inline"
                                        onsubmit="return confirm('Supprimer cette catégorie ?')">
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
                                    Aucune catégorie créée pour le moment.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="card-footer bg-white">
                {{ $categories->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
