@extends('layouts.admin')

@section('title', 'Luật thưởng hạng')

@section('content')
    <x-admin-head
        icon="stars"
        color="primary"
        title="Luật thưởng hạng"
        sub="Trao thưởng cho người đứng top khi chốt kỳ"
    >
        <x-slot:actions>
            <a href="{{ route('admin.ranking-rules.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i>Thêm luật
            </a>
        </x-slot:actions>
    </x-admin-head>

    <x-filter-bar
        placeholder="Tìm theo tên luật..."
        :reset="route('admin.ranking-rules.index')"
        :count="$rules->total()"
    >
        <div class="col-6 col-md-2">
            <select name="metric" class="form-select" onchange="this.form.submit()">
                <option value="">Mọi tiêu chí</option>

                @foreach (\App\Models\RankingRule::METRICS as $key => $label)
                    <option value="{{ $key }}" @selected($metric === $key)>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-6 col-md-2">
            <select name="period" class="form-select" onchange="this.form.submit()">
                <option value="">Mọi kỳ</option>

                @foreach (\App\Models\RankingRule::PERIODS as $key => $label)
                    <option value="{{ $key }}" @selected($period === $key)>
                        {{ $label }}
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
                            <th>Huy hiệu</th>
                            <th>Luật</th>
                            <th>Phần thưởng kèm</th>
                            <th>Đã trao</th>
                            <th>Trạng thái</th>
                            <th class="text-end">Thao tác</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($rules as $r)
                            <tr>
                                <td>
                                    @if ($r->badge)
                                        <x-badge-icon :badge="$r->badge" :size="44" />
                                    @endif
                                </td>

                                <td>
                                    <div class="fw-bold">
                                        {{ $r->name }}
                                    </div>

                                    <small class="text-muted">
                                        {{ $r->describe() }}
                                    </small>
                                </td>

                                <td>
                                    {{ $r->reward?->name ?? '—' }}
                                </td>

                                <td>
                                    {{ number_format($r->badge?->users_count ?? 0) }} lượt
                                </td>

                                <td>
                                    <span class="badge bg-{{ $r->is_active ? 'success' : 'secondary' }}">
                                        {{ $r->is_active ? 'Đang bật' : 'Đã tắt' }}
                                    </span>
                                </td>

                                <td class="text-end text-nowrap">
                                    <a
                                        href="{{ route('admin.ranking-rules.edit', $r) }}"
                                        class="btn btn-sm btn-outline-primary"
                                    >
                                        Sửa
                                    </a>

                                    <form
                                        action="{{ route('admin.ranking-rules.destroy', $r) }}"
                                        method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('Xóa luật này? Huy hiệu và phần thưởng đã trao vẫn được giữ.')"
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
                                    {{ request()->except('page') ? 'Không tìm thấy luật phù hợp.' : 'Chưa có luật nào.' }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-3">
            {{ $rules->links() }}
        </div>
    </div>
@endsection