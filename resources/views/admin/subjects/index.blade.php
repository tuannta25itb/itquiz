@extends('layouts.admin')

@section('title', 'Môn học')

@section('content')
<x-admin-head icon="journal-bookmark" color="success" title="Môn học" sub="Quản lý môn học và ảnh bìa">
    <x-slot:actions>
        <a href="{{ route('admin.subjects.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i>Thêm môn học
        </a>
    </x-slot:actions>
</x-admin-head>

<x-filter-bar placeholder="Tìm theo tên, slug, mô tả..." :reset="route('admin.subjects.index')"
              :count="$subjects->total()">
    <div class="col-6 col-md-2">
        <select name="has" class="form-select" onchange="this.form.submit()">
            <option value="">Mọi môn</option>
            <option value="with" @selected($has === 'with')>Đã có câu hỏi</option>
            <option value="without" @selected($has === 'without')>Chưa có câu hỏi</option>
        </select>
    </div>
    <div class="col-6 col-md-3">
        <select name="sort" class="form-select" onchange="this.form.submit()">
            <option value="latest" @selected($sort === 'latest')>Mới nhất</option>
            <option value="name" @selected($sort === 'name')>Tên A → Z</option>
            <option value="questions" @selected($sort === 'questions')>Nhiều câu hỏi nhất</option>
        </select>
    </div>
</x-filter-bar>

<div data-live-results>
<div class="card shadow-sm">
    <table class="table table-hover align-middle mb-0">
        <thead>
            <tr><th>Môn học</th><th>Slug</th><th>Số câu hỏi</th><th class="text-end">Thao tác</th></tr>
        </thead>
        <tbody>
            @forelse ($subjects as $subject)
                <tr>
                    <td>{{ $subject->icon }} {{ $subject->name }}</td>
                    <td><code>{{ $subject->slug }}</code></td>
                    <td>{{ $subject->questions_count }}</td>
                    <td class="text-end">
                        <a href="{{ route('admin.subjects.edit', $subject) }}"
                           class="btn btn-sm btn-outline-primary">Sửa</a>
                        <form action="{{ route('admin.subjects.destroy', $subject) }}" method="POST"
                              class="d-inline"
                              onsubmit="return confirm('Xóa môn này sẽ xóa luôn toàn bộ câu hỏi và lịch sử làm bài của nó. Tiếp tục?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Xóa</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center text-muted py-4">Chưa có môn học.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
</div>

<div class="mt-3">{{ $subjects->links() }}</div>
@endsection