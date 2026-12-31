<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <div class="text-danger small fw-bold">INDOCILE / SCÈNE ET COMMUNAUTÉ</div>
                <h1 class="h2 fw-bold mb-0">
                    ÉVÉNEMENTS ET AGENDA<span class="text-danger">.</span>
                </h1>
                <p class="text-muted mb-0">
                    Concerts, expositions, lancements et rendez-vous culturels.
                </p>
            </div>

            <a href="{{ route('admin.events.create') }}" class="btn btn-danger fw-bold">
                <i class="bi bi-plus-lg me-1"></i> NOUVEL ÉVÉNEMENT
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
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- STATISTIQUES --}}
        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="text-muted small fw-bold">ÉVÉNEMENTS</div>
                        <div class="display-6 fw-bold">{{ $stats['total'] }}</div>
                        <i class="bi bi-calendar-event text-danger"></i>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="text-muted small fw-bold">PUBLIÉS</div>
                        <div class="display-6 fw-bold text-success">{{ $stats['published'] }}</div>
                        <i class="bi bi-check-circle text-success"></i>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="text-muted small fw-bold">BROUILLONS</div>
                        <div class="display-6 fw-bold">{{ $stats['drafts'] }}</div>
                        <i class="bi bi-pencil-square text-warning"></i>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="text-muted small fw-bold">À VENIR</div>
                        <div class="display-6 fw-bold text-primary">{{ $stats['upcoming'] }}</div>
                        <i class="bi bi-calendar-check text-primary"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- FILTRES --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <form method="GET" action="{{ route('admin.events.index') }}">
                    <div class="row g-3 align-items-end">

                        <div class="col-lg-3">
                            <label class="form-label fw-bold">Recherche</label>
                            <input type="text" name="search" class="form-control" value="{{ request('search') }}"
                                placeholder="Nom, lieu ou ville...">
                        </div>

                        <div class="col-lg-2">
                            <label class="form-label fw-bold">Statut</label>
                            <select name="status" class="form-select">
                                <option value="">Tous les statuts</option>
                                <option value="draft" @selected(request('status') === 'draft')>Brouillon</option>
                                <option value="published" @selected(request('status') === 'published')>Publié</option>
                                <option value="cancelled" @selected(request('status') === 'cancelled')>Annulé</option>
                                <option value="archived" @selected(request('status') === 'archived')>Archivé</option>
                            </select>
                        </div>

                        <div class="col-lg-2">
                            <label class="form-label fw-bold">Catégorie</label>
                            <select name="category" class="form-select">
                                <option value="">Toutes</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" @selected(request('category') == $category->id)>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-lg-2">
                            <label class="form-label fw-bold">Ville</label>
                            <select name="city" class="form-select">
                                <option value="">Toutes</option>
                                @foreach ($cities as $city)
                                    <option value="{{ $city }}" @selected(request('city') === $city)>
                                        {{ $city }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-lg-1">
                            <label class="form-label fw-bold">Du</label>
                            <input type="date" name="date_from" class="form-control"
                                value="{{ request('date_from') }}">
                        </div>

                        <div class="col-lg-1">
                            <label class="form-label fw-bold">Au</label>
                            <input type="date" name="date_to" class="form-control"
                                value="{{ request('date_to') }}">
                        </div>

                        <div class="col-lg-1 d-grid">
                            <button class="btn btn-dark" type="submit" title="Filtrer">
                                <i class="bi bi-search"></i>
                            </button>
                        </div>
                    </div>

                    <div class="mt-3">
                        <a href="{{ route('admin.events.index') }}" class="small text-muted">
                            <i class="bi bi-x-circle me-1"></i>Réinitialiser les filtres
                        </a>
                    </div>
                </form>
            </div>
        </div>

        {{-- LISTE --}}
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 d-flex justify-content-between">
                <strong>RÉPERTOIRE DES ÉVÉNEMENTS</strong>
                <span class="text-muted small">{{ $events->total() }} résultat(s)</span>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>ÉVÉNEMENT</th>
                            <th>DATE</th>
                            <th>LIEU</th>
                            <th>CATÉGORIES</th>
                            <th>STATUT</th>
                            <th class="text-end">ACTIONS</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($events as $event)
                            <tr>
                                <td style="min-width: 230px;">
                                    <div class="d-flex align-items-center gap-3">
                                        @if ($event->poster)
                                            <img src="{{ Storage::disk('public')->url($event->poster) }}"
                                                alt="{{ $event->name }}" class="rounded"
                                                style="width:58px;height:70px;object-fit:cover;">
                                        @else
                                            <div class="bg-light rounded d-flex align-items-center justify-content-center"
                                                style="width:58px;height:70px;">
                                                <i class="bi bi-calendar-event fs-3 text-muted"></i>
                                            </div>
                                        @endif

                                        <div>
                                            <a href="{{ route('admin.events.show', $event) }}"
                                                class="fw-bold text-dark text-decoration-none">
                                                {{ $event->name }}
                                            </a>

                                            @if ($event->is_featured)
                                                <div class="small text-danger fw-bold">
                                                    <i class="bi bi-star-fill"></i> À LA UNE
                                                </div>
                                            @endif

                                            <div class="small text-muted">
                                                {{ $event->subtitle }}
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <strong>{{ $event->starts_at->timezone($event->timezone)->format('d/m/Y') }}</strong>
                                    @unless ($event->is_all_day)
                                        <div class="small text-muted">
                                            {{ $event->starts_at->timezone($event->timezone)->format('H:i') }}
                                        </div>
                                    @else
                                        <div class="small text-muted">Toute la journée</div>
                                    @endunless
                                </td>

                                <td>
                                    {{ $event->location_name }}
                                    <div class="small text-muted">{{ $event->city }}</div>
                                </td>

                                <td>
                                    @foreach ($event->categories as $category)
                                        <span class="badge bg-light text-dark border mb-1">
                                            {{ $category->name }}
                                        </span>
                                    @endforeach
                                </td>

                                <td>
                                    @php
                                        $statusColors = [
                                            'draft' => 'secondary',
                                            'published' => 'success',
                                            'cancelled' => 'danger',
                                            'archived' => 'dark',
                                        ];
                                    @endphp

                                    <span class="badge bg-{{ $statusColors[$event->status] ?? 'secondary' }}">
                                        {{ $event->status_label }}
                                    </span>
                                </td>

                                <td class="text-end">
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('admin.events.show', $event) }}"
                                            class="btn btn-outline-secondary" title="Consulter">
                                            <i class="bi bi-eye"></i>
                                        </a>

                                        <a href="{{ route('admin.events.edit', $event) }}"
                                            class="btn btn-outline-primary" title="Modifier">
                                            <i class="bi bi-pencil"></i>
                                        </a>

                                        <form action="{{ route('admin.events.destroy', $event) }}" method="POST"
                                            onsubmit="return confirm('Supprimer cet événement ?');">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-outline-danger" title="Supprimer">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <i class="bi bi-calendar-x display-5 text-muted"></i>
                                    <h5 class="mt-3">Aucun événement trouvé</h5>
                                    <p class="text-muted">Modifie les filtres ou crée ton premier événement.</p>
                                    <a href="{{ route('admin.events.create') }}" class="btn btn-danger">
                                        Ajouter un événement
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="card-body">
                {{ $events->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
