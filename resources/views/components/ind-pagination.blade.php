@props(['paginator', 'label' => 'Résultats'])

@if ($paginator->hasPages())
    <div class="ind-pagination">

        <div class="ind-pagination-info">
            {{ $label }} —
            <strong>{{ $paginator->firstItem() ?? 0 }}</strong>
            à
            <strong>{{ $paginator->lastItem() ?? 0 }}</strong>
            sur
            <strong>{{ $paginator->total() }}</strong>
        </div>

        <div>
            {{ $paginator->onEachSide(1)->links() }}
        </div>

    </div>
@endif
