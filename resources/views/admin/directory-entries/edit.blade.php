<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <div class="text-danger small fw-bold">INDOCILE / RÉPERTOIRE INDÉPENDANT</div>
                <h1 class="h2 fw-bold mb-0">MODIFIER LA FICHE<span class="text-danger">.</span></h1>
                <p class="text-muted mb-0">{{ $entry->name }}</p>
            </div>

            <a href="{{ route('admin.directory-entries.show', $entry) }}" class="btn btn-outline-dark fw-bold">
                <i class="bi bi-eye me-1"></i> CONSULTER LA FICHE
            </a>
        </div>
    </x-slot>

    <div class="py-4">
        <div class="container-fluid">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <strong>Erreurs de validation :</strong>

                    @foreach ($errors->messages() as $field => $messages)
                        @foreach ($messages as $message)
                            <div>
                                Champ : <strong>{{ $field }}</strong>
                                — {{ $message }}
                            </div>
                        @endforeach
                    @endforeach
                </div>
            @endif

            @include('admin.directory-entries._form')
        </div>
    </div>
</x-app-layout>
