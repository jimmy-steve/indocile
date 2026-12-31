<x-app-layout>

    <x-slot name="header">
        <div>
            <div class="text-danger small fw-bold">INDOCILE / CULTURE ET CRÉATION</div>
            <h1 class="h2 fw-bold mb-0">NOUVELLE FICHE<span class="text-danger">.</span></h1>
            <p class="text-muted mb-0">Ajouter un artiste, un groupe ou un collectif au répertoire.</p>
        </div>
    </x-slot>

    <div class="container py-4 artist-form-page">

        <a href="{{ route('admin.artists.index') }}" class="btn btn-outline-dark btn-sm mb-4">
            <i class="bi bi-arrow-left me-1"></i> RETOUR AU RÉPERTOIRE
        </a>

        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Certains champs nécessitent une correction.</strong>
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.artists.store') }}" enctype="multipart/form-data">
            @csrf

            @include('admin.artists.partials.form', ['artist' => null])

            <div class="d-flex justify-content-between flex-wrap gap-2 mt-4">
                <a href="{{ route('admin.artists.index') }}" class="btn btn-outline-secondary">
                    ANNULER
                </a>
                <button type="submit" class="btn btn-danger fw-bold px-4">
                    <i class="bi bi-check-lg me-1"></i> CRÉER LA FICHE
                </button>
            </div>
        </form>
    </div>

</x-app-layout>
