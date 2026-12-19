@extends('layouts.admin')

@section('title', $reward->exists ? 'Sửa phần thưởng' : 'Thêm phần thưởng')

@section('content')
<h3 class="mb-3">{{ $reward->exists ? 'Sửa phần thưởng' : 'Thêm phần thưởng' }}</h3>

<div class="card shadow-sm" style="max-width: 700px;">
    <div class="card-body">
        <form method="POST" enctype="multipart/form-data"
              action="{{ $reward->exists ? route('admin.rewards.update', $reward) : route('admin.rewards.store') }}">
            @csrf
            @if ($reward->exists) @method('PUT') @endif

            <div class="mb-3">
                <label class="form-label">Loại</label>
                @if ($reward->exists)
                    <input type="text" class="form-control" disabled
                           value="{{ $reward->type === 'frame' ? 'Khung avatar' : 'Ảnh nền hồ sơ' }}">
                    <div class="form-text">Không đổi được loại sau khi tạo.</div>
                @else
                    <select name="type" class="form-select">
                        <option value="frame" @selected(old('type', $reward->type) === 'frame')>Khung avatar</option>
                        <option value="background" @selected(old('type', $reward->type) === 'background')>Ảnh nền hồ sơ</option>
                    </select>
                @endif
            </div>

            <div class="mb-3">
                <label class="form-label">Tên</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $reward->name) }}">
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Mở khóa bằng</label>
                    <select name="unlock_type" class="form-select">
                        <option value="level" @selected(old('unlock_type', $reward->unlock_type) === 'level')>Level</option>
                        <option value="streak" @selected(old('unlock_type', $reward->unlock_type) === 'streak')>Chuỗi kỷ lục (ngày)</option>
                        <option value="rank" @selected(old('unlock_type', $reward->unlock_type) === 'rank')>Thành tích xếp hạng (chỉ trao qua luật)</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Giá trị cần đạt</label>
                    <input type="number" name="unlock_value" class="form-control"
                           value="{{ old('unlock_value', $reward->unlock_value) }}">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Thứ tự hiển thị</label>
                <input type="number" name="sort_order" class="form-control"
                       value="{{ old('sort_order', $reward->sort_order) }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Ảnh {{ $reward->exists ? '(bỏ trống nếu giữ nguyên)' : '' }}</label>

                @if ($reward->exists && $reward->image_path)
                    <div class="mb-2">
                        @if ($reward->type === 'frame')
                            <x-avatar :user="auth()->user()" :size="80" :frame="$reward" />
                        @else
                          <div class="{{ $reward->coverClass() }} rounded"
     style="width: 240px; aspect-ratio: 3/1; {{ $reward->coverStyle() }}"></div>
                        @endif
                        <small class="text-muted d-block mt-1">Ảnh hiện tại</small>
                    </div>
                @endif

                <input type="file" name="image" class="form-control" accept="image/png,image/jpeg,image/webp">
                <div class="form-text">
                    <strong>Khung:</strong> PNG/WebP nền trong suốt, hình vuông (khuyên dùng 512x512), tối đa 2 MB.
                    Vòng khung chỉ nằm trong 12% ngoài cùng mỗi cạnh; phần giữa (76%) để trong suốt cho avatar lộ ra.<br>
                    <strong>Ảnh nền:</strong> tỉ lệ 3:1, khuyên dùng 1500×500, đặt nội dung chính ở giữa.
                </div>
            </div>

            @if ($reward->exists && $reward->image_path && $reward->hasCssFallback())
                <div class="form-check mb-3">
                    <input type="checkbox" name="remove_image" value="1" class="form-check-input" id="rm">
                    <label class="form-check-label" for="rm">Gỡ ảnh, quay về hình CSS mặc định</label>
                </div>
            @endif

            <button class="btn btn-primary">Lưu</button>
            <a href="{{ route('admin.rewards.index') }}" class="btn btn-outline-secondary">Hủy</a>
        </form>
    </div>
</div>
@endsection