<x-app-layout>

    <x-slot name="header">
        <div class="text-danger small fw-bold">INDOCILE / HISTORIQUE / RÉVISION</div>
        <h1 class="h2 fw-bold mb-0">ANCIENNE VERSION<span class="text-danger">.</span></h1>
    </x-slot>

    <div class="container-fluid px-4 px-lg-5 py-4">

        <div class="mb-4">
            <a href="{{ route('admin.revisions.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i>
                Retour aux révisions
            </a>

            @if ($revision->article)
                <a href="{{ route('admin.articles.edit', $revision->article) }}" class="btn btn-danger">
                    Voir l'article actuel
                    <i class="bi bi-arrow-up-right ms-1"></i>
                </a>
            @endif
        </div>

        <div class="row g-4">

            <div class="col-xl-8">
                <div class="ind-admin-panel p-4">

                    <div class="text-danger small fw-bold mb-2">
                        VERSION HISTORIQUE
                    </div>

                    <h1 class="h2 fw-bold">{{ $revision->title }}</h1>

                    @if ($revision->excerpt)
                        <p class="lead text-muted">{{ $revision->excerpt }}</p>
                    @endif

                    <hr>

                    <div class="article-content">
                        {!! nl2br(e($revision->body)) !!}
                    </div>

                </div>
            </div>

            <div class="col-xl-4">
                <div class="ind-admin-panel p-4">

                    <h2 class="h5 fw-bold mb-3">INFORMATIONS</h2>

                    <p>
                        <strong>Article :</strong><br>
                        {{ $revision->article?->title ?? 'Article supprimé' }}
                    </p>

                    <p>
                        <strong>Modifié par :</strong><br>
                        {{ $revision->user?->name ?? 'Utilisateur inconnu' }}
                    </p>

                    <p>
                        <strong>Date :</strong><br>
                        {{ $revision->created_at->format('d/m/Y à H:i') }}
                    </p>

                    <p>
                        <strong>Description :</strong><br>
                        {{ $revision->change_summary ?: 'Aucune description.' }}
                    </p>

                    <div class="alert alert-warning small mb-0">
                        <i class="bi bi-info-circle me-1"></i>
                        Cette version est conservée à titre historique.
                    </div>

                </div>
            </div>

        </div>

    </div>

</x-app-layout>
