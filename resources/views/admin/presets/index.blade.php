@extends('layouts.admin')

@section('title', 'Gói đề')

@section('content')
    <x-admin-head
        icon="sliders"
        color="info"
        title="Gói đề"
        sub="Số câu và thời gian làm bài"
    >
        <x-slot:actions>
            <a href="{{ route('admin.presets.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i>Thêm gói đề
            </a>
        </x-slot:actions>
    </x-admin-head>

    <x-filter-bar
        placeholder="Tìm theo tên gói..."
        :reset="route('admin.presets.index')"
        :count="$presets->count()"
    >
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

        <div class="col-6 col-md-3">
            <select name="sort" class="form-select" onchange="this.form.submit()">
                <option value="order" @selected($sort === 'order')>
                    Theo thứ tự hiển thị
                </option>
                <option value="count" @selected($sort === 'count')>
                    Nhiều câu nhất
                </option>
                <option value="minutes" @selected($sort === 'minutes')>
                    Thời gian dài nhất
                </option>
                <option value="used" @selected($sort === 'used')>
                    Dùng nhiều nhất
                </option>
            </select>
        </div>
    </x-filter-bar>

    {{-- Khu vực kết quả tìm kiếm trực tiếp --}}
    <div data-live-results>
        <div class="card shadow-sm">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Thứ tự</th>
                        <th>Tên</th>
                        <th>Số câu</th>
                        <th>Thời gian</th>
                        <th>Lượt dùng</th>
                        <th>Trạng thái</th>
                        <th class="text-end">Thao tác</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($presets as $p)
                        <tr>
                            <td>{{ $p->sort_order }}</td>

                            <td class="fw-bold">
                                {{ $p->name }}
                            </td>

                            <td>{{ $p->question_count }}</td>

                            <td>{{ $p->minutes }} phút</td>

                            <td>{{ $p->attempts_count }}</td>

                            <td>
                                <span class="badge bg-{{ $p->is_active ? 'success' : 'secondary' }}">
                                    {{ $p->is_active ? 'Đang bật' : 'Đã tắt' }}
                                </span>
                            </td>

                            <td class="text-end">
                                <a
                                    href="{{ route('admin.presets.edit', $p) }}"
                                    class="btn btn-sm btn-outline-primary"
                                >
                                    Sửa
                                </a>

                                <form
                                    action="{{ route('admin.presets.destroy', $p) }}"
                                    method="POST"
                                    class="d-inline"
                                    onsubmit="return confirm('Xóa gói đề này? Lịch sử làm bài cũ vẫn được giữ.')"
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
                            <td colspan="7" class="text-center text-muted py-4">
                                Chưa có gói đề.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection