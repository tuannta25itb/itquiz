@extends('layouts.admin')

@section('title', 'Huy hiệu')

@section('content')
    <x-admin-head
        icon="award-fill"
        color="warning"
        title="Huy hiệu"
        sub="Huy hiệu theo mốc thành tích"
    >
        <x-slot:actions>
            <a href="{{ route('admin.badges.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i>Thêm huy hiệu
            </a>
        </x-slot:actions>
    </x-admin-head>

    <x-filter-bar
        placeholder="Tìm theo tên huy hiệu..."
        :reset="route('admin.badges.index')"
        :count="$badges->total()"
    >
        <div class="col-6 col-md-3">
            <select name="metric" class="form-select" onchange="this.form.submit()">
                <option value="">Mọi loại thành tích</option>

                @foreach (\App\Models\Badge::METRICS as $key => $m)
                    <option value="{{ $key }}" @selected($metric === $key)>
                        {{ $m['label'] }}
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

        <div class="col-6 col-md-2">
            <select name="source" class="form-select" onchange="this.form.submit()">
                <option value="">Mọi nguồn hình</option>
                <option value="image" @selected($source === 'image')>
                    Ảnh tải lên
                </option>
                <option value="emoji" @selected($source === 'emoji')>
                    Emoji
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
                            <th>Biểu tượng</th>
                            <th>Tên</th>
                            <th>Điều kiện</th>
                            <th>Đã đạt</th>
                            <th>Trạng thái</th>
                            <th class="text-end">Thao tác</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($badges as $b)
                            <tr>
                                <td>
                                    <x-badge-icon :badge="$b" :size="44" />
                                </td>

                                <td>
                                    <div class="fw-bold">
                                        {{ $b->name }}
                                    </div>

                                    <small class="text-muted">
                                        <code>{{ $b->slug }}</code>
                                    </small>
                                </td>

                                <td>
                                    {{ $b->requirementText() }}

                                    <div class="small text-muted">
                                        {{ $b->metricLabel() }}
                                    </div>
                                </td>

                                <td>
                                    {{ number_format($b->users_count) }} người
                                </td>

                                <td>
                                    <span class="badge bg-{{ $b->is_active ? 'success' : 'secondary' }}">
                                        {{ $b->is_active ? 'Đang bật' : 'Đã tắt' }}
                                    </span>
                                </td>

                                <td class="text-end text-nowrap">
                                    @if ($b->metric === \App\Models\Badge::RANKING)
                                        <a
                                            href="{{ route('admin.ranking-rules.index') }}"
                                            class="btn btn-sm btn-outline-secondary"
                                        >
                                            Xem luật
                                        </a>
                                    @else
                                        <a
                                            href="{{ route('admin.badges.edit', $b) }}"
                                            class="btn btn-sm btn-outline-primary"
                                        >
                                            Sửa
                                        </a>
                                    @endif

                                    <form
                                        action="{{ route('admin.badges.destroy', $b) }}"
                                        method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('Xóa huy hiệu này? {{ $b->users_count }} người đã đạt sẽ mất nó. Nên dùng Tắt nếu chỉ muốn ẩn.')"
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
                                    {{ request()->except('page') ? 'Không tìm thấy huy hiệu phù hợp.' : 'Chưa có huy hiệu.' }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-3">
            {{ $badges->links() }}
        </div>
    </div>
@endsection