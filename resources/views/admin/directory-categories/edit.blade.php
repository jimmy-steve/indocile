<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <div class="text-danger small fw-bold">INDOCILE / RÉPERTOIRE INDÉPENDANT</div>
                <h1 class="h2 fw-bold mb-0">MODIFIER LA CATÉGORIE<span class="text-danger">.</span></h1>
                <p class="text-muted mb-0">{{ $directoryCategory->name }}</p>
            </div>

            <a href="{{ route('admin.directory-categories.show', $directoryCategory) }}"
                class="btn btn-outline-dark fw-bold">
                <i class="bi bi-eye me-1"></i> CONSULTER
            </a>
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

            @include('admin.directory-categories._form', [
                'category' => $directoryCategory,
            ])

        </div>
    </div>
</x-app-layout>
