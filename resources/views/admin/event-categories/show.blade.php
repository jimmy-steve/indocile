<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <div class="text-danger small fw-bold">INDOCILE / AGENDA CULTUREL</div>
                <h1 class="h2 fw-bold mb-0">
                    {{ $eventCategory->name }}<span class="text-danger">.</span>
                </h1>
            </div>

            <a href="{{ route('admin.event-categories.edit', $eventCategory) }}" class="btn btn-danger fw-bold">
                <i class="bi bi-pencil me-1"></i> MODIFIER
            </a>
        </div>
    </x-slot>

    <div class="container-fluid py-4">
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm">
                    @if ($eventCategory->image)
                        <img src="{{ asset('storage/' . $eventCategory->image) }}" class="card-img-top" alt="">
                    @endif

                    <div class="card-body">
                        <div class="display-5 mb-3">
                            <i class="{{ $eventCategory->icon ?: 'bi bi-calendar-event' }}"></i>
                        </div>

                        <h2 class="h4 fw-bold">{{ $eventCategory->name }}</h2>

                        <p class="text-muted">{{ $eventCategory->description }}</p>

                        <div class="mb-2">
                            <strong>Slug :</strong>
                            <code>{{ $eventCategory->slug }}</code>
                        </div>

                        <div class="mb-2">
                            <strong>Ordre :</strong> {{ $eventCategory->sort_order }}
                        </div>

                        <div>
                            <strong>Statut :</strong>
                            @if ($eventCategory->is_active)
                                <span class="badge bg-success">Active</span>
                            @else
                                <span class="badge bg-secondary">Inactive</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-dark text-white py-3">
                        ÉVÉNEMENTS ASSOCIÉS
                    </div>

                    <div class="list-group list-group-flush">
                        @forelse($eventCategory->events as $event)
                            <a href="{{ route('admin.events.edit', $event) }}"
                                class="list-group-item list-group-item-action p-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <strong>{{ $event->name }}</strong>
                                        <div class="small text-muted">
                                            {{ $event->starts_at?->format('d/m/Y à H:i') }}
                                            · {{ $event->city }}
                                        </div>
                                    </div>

                                    <span class="badge bg-secondary">
                                        {{ $event->status_label }}
                                    </span>
                                </div>
                            </a>
                        @empty
                            <div class="p-4 text-muted text-center">
                                Aucun événement associé à cette catégorie.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <a href="{{ route('admin.event-categories.index') }}" class="btn btn-outline-secondary mt-4">
            <i class="bi bi-arrow-left me-1"></i> RETOUR AUX CATÉGORIES
        </a>
    </div>
</x-app-layout>
