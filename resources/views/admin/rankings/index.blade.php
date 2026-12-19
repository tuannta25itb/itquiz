@extends('layouts.admin')

@section('title', 'Chốt xếp hạng')

@section('content')
    <x-admin-head
        icon="trophy-fill"
        color="warning"
        title="Chốt xếp hạng"
        sub="Lưu kết quả tuần/tháng đã kết thúc (Top 100 mỗi tiêu chí)"
    >
        <x-slot:actions>
            <a href="{{ route('admin.ranking-rules.index') }}"
               class="btn btn-outline-primary">
                <i class="bi bi-stars me-1"></i>Luật thưởng hạng
            </a>
        </x-slot:actions>
    </x-admin-head>

    {{-- Form chốt kỳ: KHÔNG nằm trong data-live-results --}}
    <div class="card shadow-sm mb-4" style="max-width: 700px;">
        <div class="card-body">
            <form method="POST"
                  action="{{ route('admin.rankings.store') }}"
                  class="row g-2 align-items-end">
                @csrf

                <div class="col-md-8">
                    <label class="form-label">Chọn kỳ cần chốt</label>

                    <select name="period" class="form-select">
                        <option value="">-- Chọn kỳ --</option>

                        @foreach ($candidates as $group => $items)
                            <optgroup label="{{ $group }}">
                                @foreach ($items as $c)
                                    <option value="{{ $c['value'] }}"
                                            @disabled($c['closed'])>
                                        {{ $c['label'] }}{{ $c['closed'] ? ' (đã chốt)' : '' }}
                                    </option>
                                @endforeach
                            </optgroup>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <button class="btn btn-primary w-100"
                            onclick="return confirm('Chốt kỳ này? Kết quả được lưu lại, có thể xóa để chốt lại.')">
                        Chốt kỳ này
                    </button>
                </div>
            </form>
        </div>
    </div>

    <h5 class="mb-3">Các kỳ đã chốt</h5>

    <x-filter-bar
        placeholder="Tìm theo khóa kỳ (ví dụ 2026-11)..."
        :reset="route('admin.rankings.index')"
        :count="$periods->total()"
    >
        <div class="col-6 col-md-2">
            <select name="type"
                    class="form-select"
                    onchange="this.form.submit()">
                <option value="">Mọi loại kỳ</option>
                <option value="week" @selected($type === 'week')>
                    Tuần
                </option>
                <option value="month" @selected($type === 'month')>
                    Tháng
                </option>
            </select>
        </div>
    </x-filter-bar>

    {{-- Bắt đầu khu vực kết quả tìm kiếm trực tiếp --}}
    <div data-live-results>
        <div class="card shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Kỳ</th>
                            <th>Số người trên bảng</th>
                            <th>Người chốt</th>
                            <th>Lúc chốt</th>
                            <th class="text-end">Thao tác</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($periods as $p)
                            <tr>
                                <td>
                                    <div class="fw-bold">
                                        {{ $p->label() }}
                                    </div>

                                    <small class="text-muted">
                                        <code>{{ $p->period_key }}</code>
                                    </small>
                                </td>

                                <td>{{ $p->people_count }}</td>

                                <td>
                                    {{ $p->closer?->name ?? 'Tự động' }}
                                </td>

                                <td>
                                    {{ $p->created_at->format('d/m/Y H:i') }}
                                </td>

                                <td class="text-end text-nowrap">
                                    <a href="{{ route('admin.rankings.show', $p) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        Xem
                                    </a>

                                    <form action="{{ route('admin.rankings.destroy', $p) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Xóa kỳ chốt này? Có thể chốt lại sau.')">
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
                                <td colspan="5"
                                    class="text-center text-muted py-4">
                                    {{ request()->except('page') ? 'Không tìm thấy kỳ phù hợp.' : 'Chưa chốt kỳ nào.' }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Phân trang nằm bên trong data-live-results --}}
        <div class="mt-3">
            {{ $periods->links() }}
        </div>
    </div>
    {{-- Kết thúc khu vực kết quả tìm kiếm trực tiếp --}}
@endsection