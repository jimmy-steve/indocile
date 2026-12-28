<x-app-layout>

    <x-slot name="header">
        <div class="text-danger small fw-bold">INDOCILE / HISTORIQUE</div>
        <h1 class="h2 fw-bold mb-0">RÉVISIONS<span class="text-danger">.</span></h1>
        <p class="mb-0">Chaque modification laisse une trace.</p>
    </x-slot>

    <div class="container-fluid px-4 px-lg-5 py-4">

        @include('admin.partials.alerts')

        <form method="GET" class="row g-2 mb-4">
            <div class="col-md-6">
                <input type="search" name="search" value="{{ request('search') }}" class="form-control"
                    placeholder="Rechercher par titre d'article...">
            </div>

            <div class="col-auto">
                <button class="btn btn-dark">
                    <i class="bi bi-search me-1"></i>
                    Rechercher
                </button>
            </div>

            @if (request()->filled('search'))
                <div class="col-auto">
                    <a href="{{ route('admin.revisions.index') }}" class="btn btn-outline-secondary">
                        Effacer
                    </a>
                </div>
            @endif
        </form>

        <div class="ind-admin-panel">

            <div class="table-responsive">
                <table class="table align-middle mb-0">

                    <thead class="table-dark">
                        <tr>
                            <th>ARTICLE</th>
                            <th>MODIFICATION</th>
                            <th>UTILISATEUR</th>
                            <th>DATE</th>
                            <th class="text-end">ACTION</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($revisions as $revision)
                            <tr>
                                <td>
                                    <strong>{{ $revision->article?->title ?? 'Article supprimé' }}</strong>
                                </td>

                                <td>
                                    {{ $revision->change_summary ?: 'Modification sans description' }}
                                </td>

                                <td>
                                    {{ $revision->user?->name ?? 'Utilisateur inconnu' }}
                                </td>

                                <td>
                                    {{ $revision->created_at->format('d/m/Y H:i') }}
                                </td>

                                <td class="text-end">
                                    <a href="{{ route('admin.revisions.show', $revision) }}"
                                        class="btn btn-sm btn-outline-dark">
                                        <i class="bi bi-eye me-1"></i>
                                        Consulter
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <i class="bi bi-clock-history fs-1 text-muted"></i>
                                    <p class="mt-2 mb-0">Aucune révision enregistrée.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            <div class="p-3">
                {{ $revisions->links() }}
            </div>

        </div>

    </div>

</x-app-layout>
