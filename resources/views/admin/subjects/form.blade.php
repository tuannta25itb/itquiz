@extends('layouts.admin')

@section('title', $subject->exists ? 'Sửa môn học' : 'Thêm môn học')

@section('content')
<h3 class="mb-3">{{ $subject->exists ? 'Sửa môn học' : 'Thêm môn học' }}</h3>

<div class="card shadow-sm" style="max-width: 640px;">
    <div class="card-body">
        <form method="POST" enctype="multipart/form-data"
              action="{{ $subject->exists ? route('admin.subjects.update', $subject) : route('admin.subjects.store') }}">
            @csrf
            @if ($subject->exists) @method('PUT') @endif

            <div class="mb-3">
                <label class="form-label">Tên môn học</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $subject->name) }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Emoji dự phòng</label>
                <input type="text" name="icon" class="form-control" maxlength="10"
                       value="{{ old('icon', $subject->icon) }}" placeholder="🌐">
                <div class="form-text">Hiện khi môn chưa có ảnh bìa.</div>
            </div>

            <div class="mb-3">
                <label class="form-label">Mô tả</label>
                <textarea name="description" rows="3" class="form-control">{{ old('description', $subject->description) }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Ảnh bìa {{ $subject->exists ? '(bỏ trống nếu giữ nguyên)' : '(tùy chọn)' }}</label>

                @if ($subject->exists)
                    <div class="mb-2" style="max-width: 320px;">
                       <x-subject-cover :subject="$subject" :rounded="true" />
                    </div>
                @endif

                <input type="file" name="cover" class="form-control" accept="image/png,image/jpeg,image/webp">
<div class="form-text">
    Ảnh <strong>16:9</strong>, khuyên dùng <strong>1280×720 px</strong> (JPG hoặc WebP), tối đa 3 MB.
    Đặt nội dung chính ở giữa ảnh, chừa lề khoảng 10% mỗi cạnh.
</div>
            </div>

            @if ($subject->exists && $subject->cover_path)
                <div class="form-check mb-3">
                    <input type="checkbox" name="remove_cover" value="1" class="form-check-input" id="rm">
                    <label class="form-check-label" for="rm">Gỡ ảnh bìa, quay về nền màu và emoji</label>
                </div>
            @endif

            <button class="btn btn-primary">Lưu</button>
            <a href="{{ route('admin.subjects.index') }}" class="btn btn-outline-secondary">Hủy</a>
        </form>
    </div>
</div>
@endsection