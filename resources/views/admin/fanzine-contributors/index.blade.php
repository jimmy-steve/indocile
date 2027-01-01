<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <span class="fw-bold text-uppercase">
                <i class="bi bi-people text-danger me-2"></i>
                Administration / Fanzines / Collaborateurs
            </span>
        </div>
    </x-slot>

    @include('admin.fanzine-contributors._styles')

    <div class="container-fluid py-4 fz-contributors">

        <div class="fz-heading">
            <div>
                <div class="fz-kicker">Archives indépendantes / Administration</div>
                <h1 class="fz-title">Les collaborateurs.</h1>
                <p class="fz-description">
                    Les personnes derrière les publications indépendantes.
                </p>
            </div>

            <a href="{{ route('admin.fanzine-contributors.create') }}" class="fz-btn fz-btn-primary">
                <i class="bi bi-plus-lg"></i>
                Ajouter un collaborateur
            </a>
        </div>

        <div class="d-flex flex-wrap gap-2 mb-4">
            <a href="{{ route('admin.fanzines.index') }}" class="fz-btn">
                <i class="bi bi-journal-richtext"></i> Fanzines
            </a>

            <a href="{{ route('admin.fanzine-issues.index') }}" class="fz-btn">
                <i class="bi bi-journals"></i> Numéros
            </a>

            <a href="{{ route('admin.fanzine-contributors.index') }}" class="fz-btn fz-btn-primary">
                <i class="bi bi-people"></i> Collaborateurs
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">
                <i class="bi bi-check-circle me-2"></i>
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="row g-3 mb-4">
            <div class="col-6 col-xl-3">
                <div class="fz-stat">
                    <div class="fz-stat-label">Collaborateurs</div>
                    <span class="fz-stat-value">{{ $statistics['total'] }}</span>
                </div>
            </div>

            <div class="col-6 col-xl-3">
                <div class="fz-stat">
                    <div class="fz-stat-label">Actifs</div>
                    <span class="fz-stat-value">{{ $statistics['active'] }}</span>
                </div>
            </div>

            <div class="col-6 col-xl-3">
                <div class="fz-stat">
                    <div class="fz-stat-label">Inactifs</div>
                    <span class="fz-stat-value">{{ $statistics['inactive'] }}</span>
                </div>
            </div>

            <div class="col-6 col-xl-3">
                <div class="fz-stat">
                    <div class="fz-stat-label">Avec publications</div>
                    <span class="fz-stat-value">{{ $statistics['with_issues'] }}</span>
                </div>
            </div>
        </div>

        <div class="fz-panel mb-4">
            <form action="{{ route('admin.fanzine-contributors.index') }}" method="GET">
                <div class="fz-toolbar">

                    <div class="flex-grow-1">
                        <input type="search" name="search" class="form-control" value="{{ request('search') }}"
                            placeholder="Rechercher un nom, courriel...">
                    </div>

                    <div style="min-width:190px">
                        <select name="type" class="form-select">
                            <option value="">Toutes les spécialités</option>
                            @foreach ($types as $value => $label)
                                <option value="{{ $value }}" @selected(request('type') === $value)>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div style="min-width:160px">
                        <select name="status" class="form-select">
                            <option value="">Tous les statuts</option>
                            <option value="active" @selected(request('status') === 'active')>
                                Actifs
                            </option>
                            <option value="inactive" @selected(request('status') === 'inactive')>
                                Inactifs
                            </option>
                        </select>
                    </div>

                    <button type="submit" class="fz-btn fz-btn-primary">
                        <i class="bi bi-search"></i> Filtrer
                    </button>

                    <a href="{{ route('admin.fanzine-contributors.index') }}" class="fz-btn">
                        Réinitialiser
                    </a>
                </div>
            </form>
        </div>

        <div class="fz-panel">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                <div>
                    <h2 class="fz-section-title mb-1">Répertoire des créateurs</h2>
                    <div class="fz-muted">
                        {{ $contributors->total() }} collaborateur(s)
                    </div>
                </div>
            </div>

            @if ($contributors->count())
                <div class="table-responsive">
                    <table class="fz-table">
                        <thead>
                            <tr>
                                <th>Portrait</th>
                                <th>Collaborateur</th>
                                <th>Spécialité</th>
                                <th>Numéros</th>
                                <th>Statut</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($contributors as $contributor)
                                <tr>
                                    <td>
                                        @if ($contributor->avatar)
                                            <img src="{{ asset('storage/' . $contributor->avatar) }}"
                                                alt="{{ $contributor->name }}" class="fz-avatar">
                                        @else
                                            <div class="fz-avatar fz-avatar-placeholder">
                                                <i class="bi bi-person-fill"></i>
                                            </div>
                                        @endif
                                    </td>

                                    <td>
                                        <a href="{{ route('admin.fanzine-contributors.show', $contributor) }}"
                                            class="text-white fw-bold text-decoration-none">
                                            {{ $contributor->name }}
                                        </a>

                                        @if ($contributor->email)
                                            <div class="fz-muted">
                                                {{ $contributor->email }}
                                            </div>
                                        @endif
                                    </td>

                                    <td>
                                        <span class="fz-type">
                                            {{ $types[$contributor->contributor_type] ?? 'Autre' }}
                                        </span>
                                    </td>

                                    <td>
                                        <strong>{{ $contributor->issues_count }}</strong>
                                    </td>

                                    <td>
                                        <span
                                            class="fz-status {{ $contributor->is_active ? 'fz-status-active' : 'fz-status-inactive' }}">
                                            {{ $contributor->is_active ? 'Actif' : 'Inactif' }}
                                        </span>
                                    </td>

                                    <td>
                                        <div class="d-flex justify-content-end gap-1 flex-wrap">
                                            <a href="{{ route('admin.fanzine-contributors.show', $contributor) }}"
                                                class="fz-btn" title="Consulter">
                                                <i class="bi bi-eye"></i>
                                            </a>

                                            <a href="{{ route('admin.fanzine-contributors.edit', $contributor) }}"
                                                class="fz-btn" title="Modifier">
                                                <i class="bi bi-pencil"></i>
                                            </a>

                                            <form
                                                action="{{ route('admin.fanzine-contributors.destroy', $contributor) }}"
                                                method="POST"
                                                onsubmit="return confirm('Supprimer ce collaborateur ?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="fz-btn fz-btn-danger" title="Supprimer">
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
                    {{ $contributors->links() }}
                </div>
            @else
                <div class="fz-empty">
                    <i class="bi bi-person-exclamation"></i>
                    <h3 class="h5 fw-bold text-white mt-3">
                        Aucun collaborateur trouvé.
                    </h3>
                    <p>Ajoute les créateurs qui participent aux fanzines.</p>

                    <a href="{{ route('admin.fanzine-contributors.create') }}" class="fz-btn fz-btn-primary">
                        Ajouter un collaborateur
                    </a>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
