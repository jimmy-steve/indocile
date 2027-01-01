<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <span class="text-danger fw-bold small" style="letter-spacing:.16em">INDOCILE / COMMUNAUTÉ</span>
                <h1 class="fw-black mb-1">MODIFIER LA PUBLICATION</h1>
                <p class="text-muted mb-0">
                    {{ $post->title ?: 'Publication sans titre' }}
                </p>
            </div>

            <a href="{{ route('admin.community-posts.show', ['post' => $post->id]) }}" class="btn btn-outline-dark">
                <i class="bi bi-eye me-1"></i> Voir la publication
            </a>
        </div>
    </x-slot>

    <div class="container-fluid py-4">
        <div class="mb-4">
            <a href="{{ route('admin.community.index') }}" class="text-decoration-none text-muted">
                <i class="bi bi-arrow-left me-1"></i> Retour aux publications
            </a>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Certains champs doivent être corrigés.</strong>
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.community-posts.update', ['post' => $post->id]) }}">
            @csrf
            @method('PUT')

            @include('admin.community-posts._form', [
                'submitLabel' => 'Enregistrer les modifications',
            ])
        </form>
    </div>
</x-app-layout>
