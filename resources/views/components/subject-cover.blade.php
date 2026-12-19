@props(['subject', 'ratio' => '16/9', 'rounded' => false])

<div class="subject-cover {{ $rounded ? 'rounded' : '' }}" style="aspect-ratio: {{ $ratio }};">
    @if ($subject->coverUrl())
        <img src="{{ $subject->coverUrl() }}" alt="{{ $subject->name }}" loading="lazy" decoding="async">
    @else
        <div class="subject-cover-fallback" style="--h: {{ ($subject->id * 47) % 360 }}">
            <span>{{ $subject->icon ?: '📘' }}</span>
        </div>
    @endif
</div>