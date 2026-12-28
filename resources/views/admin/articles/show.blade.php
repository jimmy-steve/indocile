<x-app-layout>

    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <div class="text-danger small fw-bold">INDOCILE / ÉDITORIAL / APERÇU</div>
                <h1 class="h2 fw-bold mb-0">ARTICLE<span class="text-danger">.</span></h1>
            </div>

            <a href="{{ route('admin.articles.edit', $article) }}" class="btn btn-danger">
                <i class="bi bi-pencil me-1"></i> Modifier
            </a>
        </div>
    </x-slot>

    <div class="container-fluid px-4 px-lg-5 py-4">

        @include('admin.partials.alerts')

        <div class="row g-4">

            <div class="col-xl-8">
                <div class="ind-admin-panel p-4">

                    <div class="small text-danger fw-bold mb-2">
                        {{ $article->category?->name ?? 'SANS CATÉGORIE' }}
                    </div>

                    <h1 class="display-5 fw-bold">{{ $article->title }}</h1>

                    @if ($article->subtitle)
                        <p class="fs-5 text-muted">{{ $article->subtitle }}</p>
                    @endif

                    <div class="small text-muted mb-4">
                        Par {{ $article->author?->name ?? 'Auteur inconnu' }}
                        · {{ $article->created_at->format('d/m/Y') }}
                    </div>

                    @if ($article->featured_image)
                        <img src="{{ asset('storage/' . $article->featured_image) }}"
                            alt="{{ $article->featured_image_alt }}" class="img-fluid mb-4">
                    @endif

                    @if ($article->excerpt)
                        <p class="lead">{{ $article->excerpt }}</p>
                    @endif

                    <div class="article-content">
                        {!! nl2br(e($article->body)) !!}
                    </div>

                    <hr>

                    <div class="d-flex flex-wrap gap-2">
                        @foreach ($article->tags as $tag)
                            <span class="badge bg-dark">{{ $tag->name }}</span>
                        @endforeach
                    </div>

                </div>
            </div>

            <div class="col-xl-4">

                <div class="ind-admin-panel p-4 mb-4">
                    <h2 class="h5 fw-bold">INFORMATIONS</h2>

                    <p><strong>Statut :</strong>
                        {{ \App\Models\Article::statuses()[$article->status] ?? $article->status }}</p>
                    <p><strong>Publication :</strong>
                        {{ $article->published_at?->format('d/m/Y H:i') ?? 'Non publié' }}</p>
                    <p><strong>Vues :</strong> {{ number_format($article->views_count) }}</p>
                    <p><strong>Vedette :</strong> {{ $article->is_featured ? 'Oui' : 'Non' }}</p>

                    <a href="{{ route('admin.revisions.index', ['search' => $article->title]) }}"
                        class="btn btn-outline-dark w-100">
                        <i class="bi bi-clock-history me-1"></i>
                        Historique des révisions
                    </a>
                </div>

            </div>

        </div>

    </div>

</x-app-layout>
