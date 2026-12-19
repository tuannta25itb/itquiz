@props(['href' => '/auth/google', 'label' => 'Tiếp tục với Google'])

<a href="{{ $href }}"
   class="btn btn-outline-secondary w-100 d-flex align-items-center justify-content-center gap-2 hover-lift">
    <i class="bi bi-google" style="color: #4285f4;"></i>
    {{ $label }}
</a>