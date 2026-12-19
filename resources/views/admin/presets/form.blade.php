@extends('layouts.admin')

@section('title', $preset->exists ? 'Sửa gói đề' : 'Thêm gói đề')

@section('content')
<h3 class="mb-3">{{ $preset->exists ? 'Sửa gói đề' : 'Thêm gói đề' }}</h3>

<div class="card shadow-sm" style="max-width: 600px;">
    <div class="card-body">
        <form method="POST"
              action="{{ $preset->exists ? route('admin.presets.update', $preset) : route('admin.presets.store') }}">
            @csrf
            @if ($preset->exists) @method('PUT') @endif

            <div class="mb-3">
                <label class="form-label">Tên gói</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $preset->name) }}">
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Số câu hỏi</label>
                    <input type="number" name="question_count" min="1" max="65535" class="form-control"
                           value="{{ old('question_count', $preset->question_count) }}">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Thời gian (phút)</label>
                    <input type="number" name="minutes" name="minutes" min="1" max="65535" class="form-control"
                           value="{{ old('minutes', $preset->minutes) }}">
                </div>
            </div>
            <div class="form-text mb-3">Nếu môn có ít câu hơn số câu của gói, thời gian giảm theo tỉ lệ.</div>

            <div class="mb-3">
                <label class="form-label">Thứ tự hiển thị</label>
                <input type="number" name="sort_order" class="form-control"
                       value="{{ old('sort_order', $preset->sort_order) }}">
            </div>

            <div class="form-check mb-3">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" class="form-check-input" id="active"
                       @checked(old('is_active', $preset->is_active))>
                <label class="form-check-label" for="active">Đang bật (người dùng thấy được)</label>
            </div>

            <button class="btn btn-primary">Lưu</button>
            <a href="{{ route('admin.presets.index') }}" class="btn btn-outline-secondary">Hủy</a>
        </form>
    </div>
</div>
@endsection