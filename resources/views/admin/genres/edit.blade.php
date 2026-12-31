<x-app-layout>

    <x-slot name="header">
        <div>
            <div class="text-danger small fw-bold">INDOCILE / CULTURE ET CRÉATION</div>
            <h1 class="h2 fw-bold mb-0">MODIFIER UN GENRE<span class="text-danger">.</span></h1>
            <p class="text-muted mb-0">{{ $genre->name }}</p>
        </div>
    </x-slot>

    <div class="container py-4">

        <form method="POST" action="{{ route('admin.genres.update', $genre) }}" enctype="multipart/form-data">

            @csrf
            @method('PUT')

            @include('admin.genres.partials.form')

            <div class="d-flex gap-2 mt-4">
                <button class="btn btn-danger fw-bold">ENREGISTRER</button>
                <a href="{{ route('admin.genres.index') }}" class="btn btn-outline-dark">ANNULER</a>
            </div>
        </form>

    </div>

</x-app-layout>
