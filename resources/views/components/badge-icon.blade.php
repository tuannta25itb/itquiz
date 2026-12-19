@props(['badge', 'size' => 56])

@if ($badge->imageUrl())
    <img src="{{ $badge->imageUrl() }}" alt="" loading="lazy"
         style="width: {{ $size }}px; height: {{ $size }}px; object-fit: contain;">
@else
    @if ($badge->icon)
        <span style="font-size: {{ $size * 0.8 }}px; line-height: 1;">
            {{ $badge->icon }}
        </span>
    @else
        <i class="bi bi-award-fill text-warning"
           style="font-size: {{ $size * 0.8 }}px; line-height: 1;"></i>
    @endif
@endif