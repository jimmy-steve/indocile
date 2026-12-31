<x-app-layout>

    <x-slot name="header">
        <div>
            <div class="text-danger small fw-bold">INDOCILE / CULTURE ET CRÉATION</div>
            <h1 class="h2 fw-bold mb-0">NOUVEAU GENRE<span class="text-danger">.</span></h1>
            <p class="text-muted mb-0">Ajouter une nouvelle catégorie musicale.</p>
        </div>
    </x-slot>

    <div class="container py-4">

        <form method="POST" action="{{ route('admin.genres.store') }}" enctype="multipart/form-data">
            @csrf

            @include('admin.genres.partials.form')

            <div class="d-flex gap-2 mt-4">
                <button class="btn btn-danger fw-bold">CRÉER LE GENRE</button>
                <a href="{{ route('admin.genres.index') }}" class="btn btn-outline-dark">ANNULER</a>
            </div>
        </form>

    </div>

</x-app-layout>