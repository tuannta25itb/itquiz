@extends('layouts.admin')

@section('title', 'Nhật ký chỉnh sửa')

@section('content')
    @php
        $fieldLabels = [
            'xp' => 'XP',
            'level' => 'Level',
            'streak' => 'Chuỗi',
            'best_streak' => 'Chuỗi kỷ lục'
        ];
    @endphp

    <x-admin-head
        icon="journal-text"
        color="secondary"
        title="Nhật ký chỉnh sửa"
        sub="Lịch sử admin chỉnh điểm người dùng"
    />

    <x-filter-bar
        placeholder="Tìm theo tên hoặc email người bị chỉnh..."
        :reset="route('admin.adjustments.index')"
        :count="$items->total()"
    >
        <div class="col-6 col-md-2">
            <select name="field" class="form-select" onchange="this.form.submit()">
                <option value="">Mọi trường</option>

                @foreach ($fieldLabels as $key => $label)
                    <option value="{{ $key }}" @selected($field === $key)>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-6 col-md-2">
            <select name="admin" class="form-select" onchange="this.form.submit()">
                <option value="">Mọi admin</option>

                @foreach ($admins as $a)
                    <option value="{{ $a->id }}" @selected($adminId === $a->id)>
                        {{ $a->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-6 col-md-2">
            <input
                type="date"
                name="from"
                value="{{ $from }}"
                class="form-control"
                title="Từ ngày"
            >
        </div>

        <div class="col-6 col-md-2">
            <input
                type="date"
                name="to"
                value="{{ $to }}"
                class="form-control"
                title="Đến ngày"
            >
        </div>
    </x-filter-bar>

    <div data-live-results>
        <div class="card shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Thời gian</th>
                            <th>Người bị chỉnh</th>
                            <th>Admin</th>
                            <th>Trường</th>
                            <th>Thay đổi</th>
                            <th>Lý do</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($items as $a)
                            <tr>
                                <td class="text-nowrap">
                                    {{ $a->created_at->format('d/m/Y H:i') }}
                                </td>

                                <td>
                                    @if ($a->user)
                                        <a
                                            href="{{ route('admin.users.edit', $a->user) }}"
                                            class="text-decoration-none"
                                        >
                                            {{ $a->user->name }}
                                        </a>
                                    @else
                                        <span class="text-muted">(đã xóa)</span>
                                    @endif
                                </td>

                                <td>
                                    {{ $a->admin?->name ?? '(đã xóa)' }}
                                </td>

                                <td>
                                    {{ $fieldLabels[$a->field] ?? $a->field }}
                                </td>

                                <td class="text-nowrap">
                                    {{ $a->old_value }} →
                                    <strong>{{ $a->new_value }}</strong>
                                </td>

                                <td class="text-muted">
                                    {{ $a->reason ?: '—' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    Không có chỉnh sửa nào phù hợp.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-3">
            {{ $items->links() }}
        </div>
    </div>
@endsection