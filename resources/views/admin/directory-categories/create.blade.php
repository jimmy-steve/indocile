<x-app-layout>
    <x-slot name="header">
        <div>
            <div class="text-danger small fw-bold">INDOCILE / RÉPERTOIRE INDÉPENDANT</div>
            <h1 class="h2 fw-bold mb-0">NOUVELLE CATÉGORIE<span class="text-danger">.</span></h1>
            <p class="text-muted mb-0">Créer une nouvelle famille de ressources culturelles.</p>
        </div>
    </x-slot>

    <div class="py-4">
        <div class="container-fluid">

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

            @include('admin.directory-categories._form')

        </div>
    </div>
</x-app-layout>
