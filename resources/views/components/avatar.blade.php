@props(['user', 'size' => 48, 'frame' => false])

@php
    $f         = $frame === false ? $user->frame : $frame;
    $frameUrl  = $f?->imageUrl();
    $cls       = $f ? ($frameUrl ? 'frame-img' : 'frame-' . $f->slug) : '';
    $avatarUrl = $user->avatarUrl();
@endphp

<span class="avatar-wrap {{ $cls }}" style="--size: {{ $size }}px">
    @if ($avatarUrl)
        <img src="{{ $avatarUrl }}" alt="{{ $user->name }}" class="avatar-face avatar-photo" loading="lazy">
    @else
        <span class="avatar-face" style="background: hsl({{ ($user->id * 47) % 360 }} 65% 48%)">
            {{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}
        </span>
    @endif

    @if ($frameUrl)
        <img src="{{ $frameUrl }}" alt="" class="avatar-frame-img" loading="lazy" decoding="async">
    @endif
</span>