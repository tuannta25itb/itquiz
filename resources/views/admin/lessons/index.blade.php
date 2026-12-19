@extends('layouts.admin')

@section('title', 'Bài học')

@section('content')
    <x-admin-head
        icon="play-btn-fill"
        color="danger"
        title="Bài học video"
        sub="Video YouTube theo từng môn"
    >
        <x-slot:actions>
            <a href="{{ route('admin.lessons.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i>Thêm bài học
            </a>
        </x-slot:actions>
    </x-admin-head>

    <x-filter-bar
        placeholder="Tìm theo tiêu đề, mô tả..."
        :reset="route('admin.lessons.index')"
        :count="$lessons->total()"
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
            <select name="status" class="form-select" onchange="this.form.submit()">
                <option value="">Mọi trạng thái</option>
                <option value="active" @selected($status === 'active')>
                    Đang bật
                </option>
                <option value="inactive" @selected($status === 'inactive')>
                    Đã tắt
                </option>
            </select>
        </div>
    </x-filter-bar>

    <div data-live-results>
        <div class="card shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Video</th>
                            <th>Tiêu đề</th>
                            <th>Môn</th>
                            <th>Thứ tự</th>
                            <th>Trạng thái</th>
                            <th class="text-end">Thao tác</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($lessons as $l)
                            <tr>
                                <td>
                                    <img
                                        src="{{ $l->thumbUrl() }}"
                                        alt=""
                                        width="96"
                                        class="rounded"
                                        loading="lazy"
                                    >
                                </td>

                                <td>
                                    <div class="fw-bold">
                                        {{ $l->title }}
                                    </div>

                                    <a
                                        href="{{ $l->watchUrl() }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="small text-decoration-none"
                                    >
                                        Mở trên YouTube ↗
                                    </a>
                                </td>

                                <td>
                                    {{ $l->subject->icon }} {{ $l->subject->name }}
                                </td>

                                <td>{{ $l->sort_order }}</td>

                                <td>
                                    <span class="badge bg-{{ $l->is_active ? 'success' : 'secondary' }}">
                                        {{ $l->is_active ? 'Đang bật' : 'Đã tắt' }}
                                    </span>
                                </td>

                                <td class="text-end text-nowrap">
                                    <a
                                        href="{{ route('admin.lessons.edit', $l) }}"
                                        class="btn btn-sm btn-outline-primary"
                                    >
                                        Sửa
                                    </a>

                                    <form
                                        action="{{ route('admin.lessons.destroy', $l) }}"
                                        method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('Xóa bài học này?')"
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
                                <td colspan="6" class="text-center text-muted py-4">
                                    {{ request()->except('page') ? 'Không tìm thấy bài học phù hợp.' : 'Chưa có bài học.' }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-3">
            {{ $lessons->links() }}
        </div>
    </div>
@endsection