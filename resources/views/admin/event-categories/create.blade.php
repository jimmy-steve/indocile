<x-app-layout>
    <x-slot name="header">
        <div>
            <div class="text-danger small fw-bold">INDOCILE / AGENDA CULTUREL</div>
            <h1 class="h2 fw-bold mb-0">NOUVELLE CATÉGORIE<span class="text-danger">.</span></h1>
            <p class="text-muted mb-0">Créer une catégorie pour classer les événements.</p>
        </div>
    </x-slot>

    <div class="container-fluid py-4">
        <form action="{{ route('admin.event-categories.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            @include('admin.event-categories._form')
        </form>
    </div>
</x-app-layout>
