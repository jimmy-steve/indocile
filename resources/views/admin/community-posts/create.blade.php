<x-app-layout>
    <x-slot name="header">
        <div>
            <span class="text-danger fw-bold small" style="letter-spacing:.16em">INDOCILE / COMMUNAUTÉ</span>
            <h1 class="fw-black mb-1">NOUVELLE PUBLICATION</h1>
            <p class="text-muted mb-0">Créer une nouvelle prise de parole dans le quartier.</p>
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

        <form method="POST" action="{{ route('admin.community-posts.store') }}">
            @csrf

            @include('admin.community-posts._form', [
                'submitLabel' => 'Créer la publication',
            ])
        </form>
    </div>
</x-app-layout>
