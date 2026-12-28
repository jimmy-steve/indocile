@props([
    'eyebrow' => 'INDOCILE / ADMINISTRATION',
    'title' => 'GESTION',
    'description' => '',
    'actionUrl' => null,
    'actionLabel' => null,
    'actionIcon' => 'bi-plus-lg',
])

<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div>
        <div class="text-danger fw-bold small mb-1">
            {{ $eyebrow }}
        </div>

        <h1 class="h2 fw-black mb-1">
            {{ $title }}<span class="text-danger">.</span>
        </h1>

        @if ($description)
            <p class="mb-0">{{ $description }}</p>
        @endif
    </div>

    @if ($actionUrl && $actionLabel)
        <a href="{{ $actionUrl }}" class="btn btn-danger">
            <i class="bi {{ $actionIcon }} me-1"></i>
            {{ $actionLabel }}
        </a>
    @endif
</div>
