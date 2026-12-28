<x-app-layout>

    <x-slot name="header">
        <div class="text-danger small fw-bold">INDOCILE / ÉDITORIAL</div>
        <h1 class="h2 fw-bold mb-0">MODIFIER L'ARTICLE<span class="text-danger">.</span></h1>
        <p class="text-muted mb-0">{{ $article->title }}</p>
    </x-slot>

    <div class="container-fluid px-4 px-lg-5 py-4">

        @include('admin.partials.alerts')

        <form action="{{ route('admin.articles.update', $article) }}" method="POST" enctype="multipart/form-data">

            @csrf
            @method('PUT')

            @include('admin.articles._form')

        </form>

    </div>

</x-app-layout>
