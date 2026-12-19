@props(['icon', 'title', 'sub' => null, 'color' => 'primary', 'actions' => null])

<div class="admin-head d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div class="d-flex align-items-center gap-3">
        <span class="page-title-icon text-{{ $color }}"><i class="bi bi-{{ $icon }}"></i></span>
        <div>
            <h1 class="h4 mb-0">{{ $title }}</h1>
            @if ($sub) <p class="text-muted small mb-0">{{ $sub }}</p> @endif
        </div>
    </div>

    @if ($actions && $actions->isNotEmpty())
        <div class="d-flex flex-wrap gap-2">{{ $actions }}</div>
    @endif
</div>