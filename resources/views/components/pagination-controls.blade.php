@props(['paginator', 'perPageOptions' => null, 'position' => 'bottom'])

@php
    // Generate dynamic per_page options based on total count
    $totalCount = $paginator->total();
    $dynamicOptions = $perPageOptions ?? \App\Services\PaginationService::getDynamicPerPageOptions($totalCount);
    $shouldShowSelector = $totalCount > 1 && count($dynamicOptions) > 1;
@endphp

@if($position === 'top')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-3 gap-2">
    @if($shouldShowSelector)
    <div class="d-flex align-items-center order-2 order-md-1">
        <label class="form-label me-2 mb-0" style="color: var(--text-color);">Show:</label>
        <select class="form-select form-select-sm" style="width: auto;" onchange="changePerPage(this.value)">
            @foreach($dynamicOptions as $option)
                <option value="{{ $option }}" {{ request('per_page', 15) == $option ? 'selected' : '' }}>
                    {{ \App\Services\PaginationService::getPerPageLabel($option, $totalCount) }}
                </option>
            @endforeach
        </select>
        <span class="ms-2" style="color: var(--text-muted);">entries</span>
    </div>
    @else
    <div class="order-2 order-md-1"></div>
    @endif
    
    <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center gap-2 order-1 order-md-2">
        <span class="text-nowrap" style="color: var(--text-muted); font-size: 0.875rem;">
            Showing {{ $paginator->firstItem() ?? 0 }} to {{ $paginator->lastItem() ?? 0 }} of {{ $paginator->total() }} entries
        </span>
    </div>
</div>
@else
<div class="d-flex justify-content-center mt-3">
    {{ $paginator->appends(request()->query())->links() }}
</div>
@endif

<script>
function changePerPage(perPage) {
    const url = new URL(window.location);
    url.searchParams.set('per_page', perPage);
    url.searchParams.set('page', 1); // Reset to first page
    window.location.href = url.toString();
}
</script>

<style>
/* Pagination dark mode styles */
[data-theme="dark"] .pagination .page-link {
    background-color: var(--card-bg);
    border-color: var(--border-color);
    color: var(--text-color);
}

[data-theme="dark"] .pagination .page-link:hover {
    background-color: var(--bg-color);
    border-color: var(--border-color);
    color: var(--text-color);
}

[data-theme="dark"] .pagination .page-item.active .page-link {
    background-color: #0d6efd;
    border-color: #0d6efd;
    color: #fff;
}

[data-theme="dark"] .pagination .page-item.disabled .page-link {
    background-color: var(--card-bg);
    border-color: var(--border-color);
    color: var(--text-muted);
}

/* Responsive pagination controls */
@media (max-width: 768px) {
    .pagination {
        justify-content: center;
        margin-top: 1rem;
    }
    
    .pagination .page-link {
        padding: 0.375rem 0.5rem;
        font-size: 0.875rem;
    }
}
</style>