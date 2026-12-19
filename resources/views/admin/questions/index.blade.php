@extends('layouts.admin')

@section('title', 'Câu hỏi')

@section('content')
    <x-admin-head
        icon="patch-question"
        color="warning"
        title="Câu hỏi"
        sub="Ngân hàng câu hỏi trắc nghiệm"
    >
        <x-slot:actions>
            <a href="{{ route('admin.questions.import') }}" class="btn btn-outline-primary">
                <i class="bi bi-upload me-1"></i>Nhập CSV
            </a>

            <a href="{{ route('admin.imports.index') }}" class="btn btn-outline-secondary">
    <i class="bi bi-clock-history me-1"></i>Lịch sử nhập
</a>

            <a href="{{ route('admin.questions.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i>Thêm câu hỏi
            </a>
        </x-slot:actions>
    </x-admin-head>

    <x-filter-bar
        placeholder="Tìm theo nội dung câu hỏi..."
        :reset="route('admin.questions.index')"
        :count="$questions->total()"
    >
        <div class="col-6 col-md-3">
            <select name="subject_id" class="form-select" onchange="this.form.submit()">
                <option value="">-- Tất cả môn --</option>

                @foreach ($subjects as $s)
                    <option value="{{ $s->id }}" @selected($subjectId === $s->id)>
                        {{ $s->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-6 col-md-2">
            <select name="difficulty" class="form-select" onchange="this.form.submit()">
                <option value="">Mọi độ khó</option>
                <option value="easy" @selected($difficulty === 'easy')>Dễ</option>
                <option value="medium" @selected($difficulty === 'medium')>Trung bình</option>
                <option value="hard" @selected($difficulty === 'hard')>Khó</option>
            </select>
        </div>
    </x-filter-bar>

    @php
        $badge = [
            'easy' => 'success',
            'medium' => 'warning',
            'hard' => 'danger'
        ];

        $label = [
            'easy' => 'Dễ',
            'medium' => 'Trung bình',
            'hard' => 'Khó'
        ];
    @endphp

    <div data-live-results>
        <div class="card shadow-sm">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Câu hỏi</th>
                        <th>Môn</th>
                        <th>Độ khó</th>
                        <th class="text-end">Thao tác</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($questions as $q)
                        <tr>
                            <td>{{ $q->id }}</td>

                            <td>
                                {{ Str::limit($q->content, 80) }}
                            </td>

                            <td>{{ $q->subject->name }}</td>

                            <td>
                                <span class="badge bg-{{ $badge[$q->difficulty] }}">
                                    {{ $label[$q->difficulty] }}
                                </span>
                            </td>

                            <td class="text-end">
                                <a
                                    href="{{ route('admin.questions.edit', $q) }}"
                                    class="btn btn-sm btn-outline-primary"
                                >
                                    Sửa
                                </a>

                                <form
                                    action="{{ route('admin.questions.destroy', $q) }}"
                                    method="POST"
                                    class="d-inline"
                                    onsubmit="return confirm('Xóa câu hỏi này?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-sm btn-outline-danger">
                                        Xóa
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                Không có câu hỏi nào.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $questions->links() }}
        </div>
    </div>
@endsection