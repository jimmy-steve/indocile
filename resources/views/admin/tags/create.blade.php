<x-app-layout>
    <x-slot name="header">
        <div class="text-danger small fw-bold">INDOCILE / ORGANISATION</div>
        <h1 class="h2 fw-bold mb-0">NOUVELLE ÉTIQUETTE<span class="text-danger">.</span></h1>
    </x-slot>

    <div class="container px-4 py-4">
        @include('admin.partials.alerts')

        <form method="POST" action="{{ route('admin.tags.store') }}">
            @csrf
            @include('admin.tags._form')
        </form>
    </div>
</x-app-layout>
