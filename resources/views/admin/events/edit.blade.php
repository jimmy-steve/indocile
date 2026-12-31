<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <div class="text-danger small fw-bold">INDOCILE / AGENDA CULTUREL</div>
                <h1 class="h2 fw-bold mb-0">
                    MODIFIER L'ÉVÉNEMENT<span class="text-danger">.</span>
                </h1>
                <p class="text-muted mb-0">{{ $event->name }}</p>
            </div>

            <a href="{{ route('admin.events.show', $event) }}" class="btn btn-outline-dark">
                <i class="bi bi-eye me-1"></i> CONSULTER
            </a>
        </div>
    </x-slot>

    <div class="container-fluid py-4">
        @include('admin.events._form')
    </div>
</x-app-layout>
