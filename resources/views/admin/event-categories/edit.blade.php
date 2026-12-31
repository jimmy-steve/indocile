<x-app-layout>
    <x-slot name="header">
        <div>
            <div class="text-danger small fw-bold">INDOCILE / AGENDA CULTUREL</div>
            <h1 class="h2 fw-bold mb-0">MODIFIER LA CATÉGORIE<span class="text-danger">.</span></h1>
            <p class="text-muted mb-0">{{ $eventCategory->name }}</p>
        </div>
    </x-slot>

    <div class="container-fluid py-4">
        <form action="{{ route('admin.event-categories.update', $eventCategory) }}" method="POST"
            enctype="multipart/form-data">
            @csrf
            @method('PUT')

            @include('admin.event-categories._form')
        </form>
    </div>
</x-app-layout>
