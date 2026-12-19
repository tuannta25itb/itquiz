@props(['height' => 36, 'text' => true, 'href' => '/'])

@php
    $find = function (string $base) {
        foreach (['png', 'webp', 'jpg', 'jpeg', 'svg'] as $ext) {
            if (file_exists(public_path("images/{$base}.{$ext}"))) {
                return "images/{$base}.{$ext}";
            }
        }
        return null;
    };

    $light = $find('logo');
    $dark  = $find('logo-dark') ?? $light;
    $parts = preg_split('/\s+/u', trim(config('app.name')), 2);
@endphp

<a href="{{ $href }}" class="site-logo d-inline-flex align-items-center text-decoration-none"
   aria-label="{{ config('app.name') }} - Trang chủ">
    @if ($light)
        <img src="{{ asset($light) }}" alt="" height="{{ $height }}" class="logo-img logo-light">
        <img src="{{ asset($dark) }}" alt="" height="{{ $height }}" class="logo-img logo-dark">
    @else
        <span class="brand-mark" style="width: {{ $height }}px; height: {{ $height }}px;">
            <i class="bi bi-mortarboard-fill"></i>
        </span>
    @endif

    @if ($text)
    @php $parts = preg_split('/\s+/u', trim(config('app.name')), 2); @endphp
    <span class="brand-text">
        @if (isset($parts[1]))
            <span class="brand-top">{{ $parts[0] }}</span>
            <span class="brand-bottom">{{ $parts[1] }}</span>
        @else
            <span class="brand-bottom">{{ $parts[0] }}</span>
        @endif
    </span>
@endif
</a>