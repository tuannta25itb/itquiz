@extends('layouts.admin')

@section('title', $badge->exists ? 'Sửa huy hiệu' : 'Thêm huy hiệu')

@section('content')
<h3 class="mb-3">{{ $badge->exists ? 'Sửa huy hiệu' : 'Thêm huy hiệu' }}</h3>

<div class="card shadow-sm" style="max-width: 700px;">
    <div class="card-body">
        <form method="POST" enctype="multipart/form-data"
              action="{{ $badge->exists ? route('admin.badges.update', $badge) : route('admin.badges.store') }}">
            @csrf
            @if ($badge->exists) @method('PUT') @endif

            <div class="mb-3">
                <label class="form-label">Tên huy hiệu</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $badge->name) }}"
                       placeholder="Ví dụ: Chuỗi {n} ngày">
                @unless ($badge->exists)
                    <div class="form-text">
                        Dùng <code>{n}</code> để chèn mốc vào tên. Tạo nhiều mốc cùng lúc mà không dùng <code>{n}</code>
                        thì hệ thống tự thêm số mốc vào cuối tên.
                    </div>
                @endunless
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Loại thành tích</label>
                    <select name="metric" class="form-select">
                        @foreach (\App\Models\Badge::METRICS as $key => $m)
                            <option value="{{ $key }}" @selected(old('metric', $badge->metric) === $key)>{{ $m['label'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 mb-3">
    <label class="form-label">{{ $badge->exists ? 'Mốc cần đạt' : 'Mốc cần đạt' }}</label>
    @if ($badge->exists)
        <input type="number" name="threshold" class="form-control"
               value="{{ old('threshold', $badge->threshold) }}">
    @else
        <input type="text" name="threshold" class="form-control"
               value="{{ old('threshold') }}" placeholder="Ví dụ: 3, 7, 10">
        <div class="form-text">Nhập nhiều mốc cách nhau bằng dấu phẩy, mỗi mốc tạo một huy hiệu.</div>
    @endif
</div>
            </div>

            @if ($badge->exists)
                <div class="form-text mb-3">
                    Đổi loại hoặc mốc chỉ ảnh hưởng người chưa đạt. Người đã có huy hiệu vẫn giữ nguyên.
                </div>
            @endif

            <div class="mb-3">
                <label class="form-label">Mô tả (bỏ trống để tự sinh từ điều kiện)</label>
                <input type="text" name="description" class="form-control" maxlength="160"
                       value="{{ old('description', $badge->description) }}">
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Emoji dự phòng</label>
                    <input type="text" name="icon" class="form-control" maxlength="10"
                           value="{{ old('icon', $badge->icon) }}" placeholder="🏅">
                </div>
                <div class="col-md-8 mb-3">
                    <label class="form-label">Ảnh {{ $badge->exists ? '(bỏ trống nếu giữ nguyên)' : '(tùy chọn)' }}</label>
                    <input type="file" name="image" class="form-control" accept="image/png,image/jpeg,image/webp">
                    <div class="form-text">Hình vuông, tối thiểu 64x64 (khuyên dùng 256x256), tối đa 2 MB. Có ảnh thì dùng ảnh, không thì dùng emoji.</div>
                </div>
            </div>

            @if ($badge->exists && $badge->image_path)
                <div class="d-flex align-items-center gap-3 mb-3">
                    <x-badge-icon :badge="$badge" :size="64" />
                    <div class="form-check">
                        <input type="checkbox" name="remove_image" value="1" class="form-check-input" id="rm">
                        <label class="form-check-label" for="rm">Gỡ ảnh, quay về emoji</label>
                    </div>
                </div>
            @endif

            <div class="form-check mb-3">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" class="form-check-input" id="active"
                       @checked(old('is_active', $badge->is_active))>
                <label class="form-check-label" for="active">Đang bật (được cấp và hiện trên hồ sơ)</label>
            </div>

            <button class="btn btn-primary">Lưu</button>
            <a href="{{ route('admin.badges.index') }}" class="btn btn-outline-secondary">Hủy</a>
        </form>
    </div>
</div>
@endsection