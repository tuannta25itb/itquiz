@props(['placeholder' => 'Tìm kiếm...', 'reset', 'count' => null])

<form method="GET" class="row g-2 mb-3 align-items-center" data-live-filter>
    <div class="col-12 col-md-4">
        <input type="search" name="q" value="{{ \App\Support\Filters::text(request(), 'q') }}"
               class="form-control" placeholder="{{ $placeholder }}" autocomplete="off">
    </div>

    {{ $slot }}

    <div class="col-12 col-md-auto">
        <button class="btn btn-primary">Lọc</button>
        <a href="{{ $reset }}" data-live-reset
           class="btn btn-outline-secondary {{ request()->except('page') ? '' : 'd-none' }}">Xóa lọc</a>
    </div>

    @if ($count !== null)
        <div class="col-12 text-muted small"><span data-live-count>{{ $count }}</span> kết quả</div>
    @endif
</form>