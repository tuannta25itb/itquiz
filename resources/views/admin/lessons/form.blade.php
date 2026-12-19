@extends('layouts.admin')

@section('title', $lesson->exists ? 'Sửa bài học' : 'Thêm bài học')

@section('content')
<h3 class="mb-3">{{ $lesson->exists ? 'Sửa bài học' : 'Thêm bài học' }}</h3>

<div class="card shadow-sm" style="max-width: 700px;">
    <div class="card-body">
        <form method="POST"
              action="{{ $lesson->exists ? route('admin.lessons.update', $lesson) : route('admin.lessons.store') }}">
            @csrf
            @if ($lesson->exists) @method('PUT') @endif

            <div class="mb-3">
                <label class="form-label">Môn học</label>
                <select name="subject_id" class="form-select">
                    @foreach ($subjects as $s)
                        <option value="{{ $s->id }}" @selected(old('subject_id', $lesson->subject_id) == $s->id)>
                            {{ $s->icon }} {{ $s->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Tiêu đề</label>
                <input type="text" name="title" class="form-control" value="{{ old('title', $lesson->title) }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Link YouTube</label>
                <input type="text" name="url" class="form-control"
                       value="{{ old('url', $lesson->exists ? $lesson->watchUrl() : '') }}"
                       placeholder="https://www.youtube.com/watch?v=...">
                <div class="form-text">Dán link video bất kỳ (youtube.com, youtu.be, shorts). Hệ thống tự lấy ID video.</div>
            </div>

            @if ($lesson->exists)
                <div class="ratio ratio-16x9 mb-3" style="max-width: 400px;">
                    <iframe src="{{ $lesson->embedUrl() }}" title="Xem trước" loading="lazy" allowfullscreen></iframe>
                </div>
            @endif

            <div class="mb-3">
                <label class="form-label">Mô tả</label>
                <textarea name="description" rows="3" class="form-control">{{ old('description', $lesson->description) }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Thứ tự trong môn</label>
                <input type="number" name="sort_order" class="form-control"
                       value="{{ old('sort_order', $lesson->sort_order) }}">
            </div>

            <div class="form-check mb-3">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" class="form-check-input" id="active"
                       @checked(old('is_active', $lesson->is_active))>
                <label class="form-check-label" for="active">Đang bật (người dùng thấy được)</label>
            </div>

            <button class="btn btn-primary">Lưu</button>
            <a href="{{ route('admin.lessons.index') }}" class="btn btn-outline-secondary">Hủy</a>
        </form>
    </div>
</div>
@endsection