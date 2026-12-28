<x-app-layout>
    <x-slot name="header">
        <div class="text-danger small fw-bold">INDOCILE / ORGANISATION</div>
        <h1 class="h2 fw-bold mb-0">MODIFIER L'ÉTIQUETTE<span class="text-danger">.</span></h1>
        <p class="text-muted mb-0">{{ $tag->name }}</p>
    </x-slot>

    <div class="container px-4 py-4">
        @include('admin.partials.alerts')

        <form method="POST" action="{{ route('admin.tags.update', $tag) }}">
            @csrf
            @method('PUT')
            @include('admin.tags._form')
        </form>
    </div>
</x-app-layout>
