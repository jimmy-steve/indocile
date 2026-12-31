<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <div class="text-danger small fw-bold">INDOCILE / RÉPERTOIRE INDÉPENDANT</div>
                <h1 class="h2 fw-bold mb-0">FICHE DE CATÉGORIE<span class="text-danger">.</span></h1>
                <p class="text-muted mb-0">{{ $directoryCategory->name }}</p>
            </div>

            <div class="d-flex gap-2">
                <a href="{{ route('admin.directory-categories.index') }}" class="btn btn-outline-dark">
                    <i class="bi bi-arrow-left me-1"></i> RETOUR
                </a>

                <a href="{{ route('admin.directory-categories.edit', $directoryCategory) }}"
                    class="btn btn-danger fw-bold">
                    <i class="bi bi-pencil me-1"></i> MODIFIER
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-4">
        <div class="container-fluid">

            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-4">

                            @if ($directoryCategory->image)
                                <img src="{{ asset('storage/' . $directoryCategory->image) }}"
                                    alt="{{ $directoryCategory->name }}" class="img-fluid rounded border mb-3">
                            @else
                                <div class="bg-light border rounded d-flex align-items-center justify-content-center mb-3"
                                    style="height: 140px;">
                                    <i class="{{ $directoryCategory->icon ?: 'bi bi-tag' }} display-3 text-muted"></i>
                                </div>
                            @endif

                            <h2 class="h4 fw-bold">{{ $directoryCategory->name }}</h2>

                            <p class="text-muted">
                                {{ $directoryCategory->description ?: 'Aucune description pour cette catégorie.' }}
                            </p>

                            <hr>

                            <p>
                                <strong>Identifiant :</strong><br>
                                <code>{{ $directoryCategory->slug }}</code>
                            </p>

                            <p>
                                <strong>Icône :</strong><br>
                                {{ $directoryCategory->icon ?: 'Aucune icône définie' }}
                            </p>

                            <p>
                                <strong>Ordre :</strong>
                                {{ $directoryCategory->sort_order }}
                            </p>

                            <p>
                                <strong>État :</strong>
                                @if ($directoryCategory->is_active)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-secondary">Inactive</span>
                                @endif
                            </p>

                            <p class="mb-0">
                                <strong>Fiches associées :</strong>
                                {{ $directoryCategory->entries->count() }}
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                            <span class="fw-bold">FICHES ASSOCIÉES</span>
                            <span class="badge bg-danger">{{ $directoryCategory->entries->count() }}</span>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>FICHE</th>
                                        <th>LOCALISATION</th>
                                        <th>STATUT</th>
                                        <th class="text-end">ACTION</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse ($directoryCategory->entries as $entry)
                                        <tr>
                                            <td>
                                                <div class="fw-bold">{{ $entry->name }}</div>
                                                @if ($entry->subtitle)
                                                    <small class="text-muted">{{ $entry->subtitle }}</small>
                                                @endif
                                            </td>

                                            <td>
                                                {{ $entry->city ?: '—' }}
                                                @if ($entry->region)
                                                    <small class="d-block text-muted">{{ $entry->region }}</small>
                                                @endif
                                            </td>

                                            <td>
                                                @if ($entry->status === 'published')
                                                    <span class="badge bg-success">Publié</span>
                                                @elseif ($entry->status === 'draft')
                                                    <span class="badge bg-secondary">Brouillon</span>
                                                @else
                                                    <span class="badge bg-dark">Archivé</span>
                                                @endif
                                            </td>

                                            <td class="text-end">
                                                <a href="{{ route('admin.directory-entries.show', $entry) }}"
                                                    class="btn btn-sm btn-outline-dark" title="Consulter la fiche">
                                                    <i class="bi bi-eye"></i>
                                                </a>

                                                <a href="{{ route('admin.directory-entries.edit', $entry) }}"
                                                    class="btn btn-sm btn-outline-primary" title="Modifier la fiche">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center py-5">
                                                <i class="bi bi-journal-x display-5 text-muted"></i>
                                                <p class="text-muted mt-3 mb-0">
                                                    Aucune fiche n'est associée à cette catégorie.
                                                </p>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="card-footer bg-white">
                            <a href="{{ route('admin.directory-entries.create') }}"
                                class="btn btn-danger btn-sm fw-bold">
                                <i class="bi bi-plus-lg me-1"></i> AJOUTER UNE FICHE
                            </a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
