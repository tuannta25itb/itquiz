@props(['icon', 'title', 'sub' => null, 'color' => 'primary'])

<div class="page-title d-flex align-items-center gap-3 mb-4">
    <span class="page-title-icon text-{{ $color }}"><i class="bi bi-{{ $icon }}"></i></span>
    <div>
        <h1 class="h3 mb-0">{{ $title }}</h1>
        @if ($sub) <p class="text-muted mb-0">{{ $sub }}</p> @endif
    </div>
</div>