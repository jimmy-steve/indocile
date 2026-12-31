<x-app-layout>
    <x-slot name="header">
        <div>
            <div class="text-danger small fw-bold">INDOCILE / AGENDA CULTUREL</div>
            <h1 class="h2 fw-bold mb-0">
                NOUVEL ÉVÉNEMENT<span class="text-danger">.</span>
            </h1>
            <p class="text-muted mb-0">Ajouter un rendez-vous à la scène indépendante.</p>
        </div>
    </x-slot>

    <div class="container-fluid py-4">
        @include('admin.events._form')
    </div>
</x-app-layout>
