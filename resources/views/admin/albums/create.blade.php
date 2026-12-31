<x-app-layout>

    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <span class="artist-kicker">INDOCILE / CENTRE MUSICAL</span>
                <h1 class="h3 mb-0">NOUVEL ALBUM</h1>
            </div>

            <a href="{{ route('admin.albums.index') }}" class="btn btn-outline-dark">
                <i class="bi bi-arrow-left"></i>
                Retour au catalogue
            </a>
        </div>
    </x-slot>

    <main class="container py-4">

        <div class="album-form-panel">

            <div class="mb-4">
                <span class="artist-kicker">NOUVELLE PRODUCTION</span>
                <h2 class="album-form-title">Créer une fiche musicale</h2>
                <p class="text-muted mb-0">
                    Enregistrez une sortie musicale dans le catalogue indépendant.
                </p>
            </div>

            <form action="{{ route('admin.albums.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                @include('admin.albums.partials.form')

                <div class="d-flex justify-content-between flex-wrap gap-2 mt-4">
                    <a href="{{ route('admin.albums.index') }}" class="btn btn-outline-secondary">
                        Annuler
                    </a>

                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-check-lg"></i>
                        Créer l'album
                    </button>
                </div>

            </form>

        </div>

    </main>

    @include('admin.albums.partials.styles')

</x-app-layout>
