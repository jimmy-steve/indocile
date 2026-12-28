<x-app-layout>
    <x-slot name="header">
        <div class="text-danger small fw-bold">INDOCILE / ORGANISATION</div>
        <h1 class="h2 fw-bold mb-0">MODIFIER LA CATÉGORIE<span class="text-danger">.</span></h1>
        <p class="text-muted mb-0">{{ $category->name }}</p>
    </x-slot>

    <div class="container px-4 py-4">
        @include('admin.partials.alerts')

        <form method="POST" action="{{ route('admin.categories.update', $category) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('admin.categories._form')
        </form>
    </div>
</x-app-layout>
