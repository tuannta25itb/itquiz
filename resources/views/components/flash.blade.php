@foreach (['success' => ['success', 'check-circle-fill'], 'error' => ['danger', 'exclamation-triangle-fill']] as $key => [$type, $icon])
    @if (session($key))
        <div class="alert alert-{{ $type }} alert-dismissible fade show d-flex align-items-center gap-2 shadow-sm flash-alert"
             role="alert" data-auto="{{ $key === 'success' ? 1 : 0 }}">
            <i class="bi bi-{{ $icon }}"></i>
            <div>{{ session($key) }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Đóng"></button>
        </div>
    @endif
@endforeach