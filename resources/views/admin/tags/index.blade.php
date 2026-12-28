<x-app-layout>

    <x-slot name="header">
        <div class="text-danger small fw-bold">INDOCILE / ORGANISATION</div>
        <h1 class="h2 fw-bold mb-0">ÉTIQUETTES<span class="text-danger">.</span></h1>
        <p class="mb-0">Les mots-clés qui relient les idées.</p>
    </x-slot>

    <div class="container-fluid px-4 px-lg-5 py-4">

        @include('admin.partials.alerts')

        <div class="d-flex justify-content-between align-items-center mb-4">
            <span class="text-muted">
                {{ $tags->total() }} étiquettes
            </span>

            <a href="{{ route('admin.tags.create') }}" class="btn btn-danger">
                <i class="bi bi-plus-lg me-1"></i> Nouvelle étiquette
            </a>
        </div>

        <div class="ind-admin-panel">
            <div class="table-responsive">
                <table class="table align-middle mb-0">

                    <thead class="table-dark">
                        <tr>
                            <th>ÉTIQUETTE</th>
                            <th>DESCRIPTION</th>
                            <th>ARTICLES ASSOCIÉS</th>
                            <th class="text-end">ACTIONS</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($tags as $tag)
                            <tr>
                                <td>
                                    <strong>{{ $tag->name }}</strong>
                                    <div class="small text-muted">{{ $tag->slug }}</div>
                                </td>

                                <td>{{ Str::limit($tag->description, 90) ?: '—' }}</td>

                                <td>{{ $tag->articles_count }}</td>

                                <td class="text-end text-nowrap">
                                    <a href="{{ route('admin.tags.edit', $tag) }}"
                                        class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    <form method="POST" action="{{ route('admin.tags.destroy', $tag) }}"
                                        class="d-inline"
                                        onsubmit="return confirm('Supprimer cette étiquette ? Elle sera détachée de ses articles.')">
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
                                <td colspan="4" class="text-center py-5">
                                    Aucune étiquette pour le moment.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            <div class="p-3">
                {{ $tags->links() }}
            </div>
        </div>

    </div>

</x-app-layout>
