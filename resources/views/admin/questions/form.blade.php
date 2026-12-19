@extends('layouts.admin')

@section('title', $question->exists ? 'Sửa câu hỏi' : 'Thêm câu hỏi')

@section('content')
@php
    $opts = $question->exists ? $question->options->sortBy('id')->values() : collect();
    $correct = (int) old('correct', $question->exists ? $opts->search(fn ($o) => $o->is_correct) : 0);
@endphp

<h3 class="mb-3">{{ $question->exists ? 'Sửa câu hỏi' : 'Thêm câu hỏi' }}</h3>

<div class="card shadow-sm" style="max-width: 800px;">
    <div class="card-body">
        <form method="POST"
              action="{{ $question->exists ? route('admin.questions.update', $question) : route('admin.questions.store') }}">
            @csrf
            @if ($question->exists)
                @method('PUT')
            @endif

            <div class="row">
                <div class="col-md-8 mb-3">
                    <label class="form-label">Môn học</label>
                    <select name="subject_id" class="form-select">
                        @foreach ($subjects as $s)
                            <option value="{{ $s->id }}"
                                @selected(old('subject_id', $question->subject_id) == $s->id)>
                                {{ $s->icon }} {{ $s->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Độ khó</label>
                    <select name="difficulty" class="form-select">
                        @foreach (['easy' => 'Dễ', 'medium' => 'Trung bình', 'hard' => 'Khó'] as $value => $text)
                            <option value="{{ $value }}"
                                @selected(old('difficulty', $question->difficulty) === $value)>{{ $text }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Nội dung câu hỏi</label>
                <textarea name="content" rows="3" class="form-control">{{ old('content', $question->content) }}</textarea>
            </div>

            <label class="form-label">Các đáp án (chọn nút tròn ở đáp án đúng)</label>
            @for ($i = 0; $i < 4; $i++)
                <div class="input-group mb-2">
                    <div class="input-group-text">
                        <input class="form-check-input mt-0" type="radio" name="correct"
                               value="{{ $i }}" @checked($correct === $i)>
                    </div>
                    <input type="text" name="options[{{ $i }}]" class="form-control"
                           placeholder="Đáp án {{ chr(65 + $i) }}"
                           value="{{ old("options.$i", $opts[$i]->content ?? '') }}">
                </div>
            @endfor

            <div class="mb-3 mt-3">
                <label class="form-label">Giải thích (hiện sau khi nộp bài)</label>
                <textarea name="explanation" rows="2" class="form-control">{{ old('explanation', $question->explanation) }}</textarea>
            </div>

            <button class="btn btn-primary">Lưu</button>
            <a href="{{ route('admin.questions.index') }}" class="btn btn-outline-secondary">Hủy</a>
        </form>
    </div>
</div>
@endsection