@extends('layouts.admin')

@section('title', 'Điều chỉnh ' . $user->name)

@section('content')
@php
    $fieldLabels = ['xp' => 'XP', 'level' => 'Level', 'streak' => 'Chuỗi', 'best_streak' => 'Chuỗi kỷ lục'];
@endphp

<a href="{{ route('admin.users.index') }}" class="text-decoration-none">← Danh sách người dùng</a>

<div class="d-flex align-items-center gap-3 my-3">
    <x-avatar :user="$user" :size="64" />
    <div>
        <h3 class="mb-0">{{ $user->name }}</h3>
        <small class="text-muted">{{ $user->email }}</small>
    </div>
    @if ($user->avatar_path)
    <form method="POST" action="{{ route('admin.users.avatar.remove', $user) }}" class="ms-auto"
          onsubmit="return confirm('Gỡ avatar của người dùng này?')">
        @csrf @method('DELETE')
        <button class="btn btn-sm btn-outline-danger">Gỡ avatar</button>
    </form>
@endif
</div>

<div class="row mb-4 text-center">
    @foreach ([
        ['Level', $user->level],
        ['Tổng XP', number_format($user->xp)],
        ['Chuỗi (đang hiển thị)', $user->currentStreak() . ' ngày'],
        ['Chuỗi kỷ lục', $user->best_streak . ' ngày'],
    ] as [$label, $value])
        <div class="col-6 col-md-3 mb-3">
            <div class="card shadow-sm"><div class="card-body py-3">
                <div class="text-muted small">{{ $label }}</div>
                <div class="fs-4 fw-bold">{{ $value }}</div>
            </div></div>
        </div>
    @endforeach
</div>
<div class="card shadow-sm mb-4">
    <div class="card-header bg-body fw-bold">Thông tin tài khoản</div>
    <div class="card-body">
        @if ($errors->info->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->info->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.users.info', $user) }}">
            @csrf @method('PATCH')

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Họ tên</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Giới thiệu</label>
                <textarea name="bio" rows="2" class="form-control">{{ old('bio', $user->bio) }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Đặt lại mật khẩu</label>
                <input type="password" name="password" class="form-control" autocomplete="new-password"
                       placeholder="Để trống nếu không đổi">
            </div>

            <button class="btn btn-primary">Lưu thông tin</button>
        </form>
    </div>
</div>
<div class="row">
    {{-- Đặt level / chuỗi --}}
    <div class="col-lg-6 mb-4">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-body fw-bold">Đặt level và chuỗi</div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.users.progress', $user) }}">
                    @csrf @method('PATCH')

                    <div class="mb-3">
                        <label class="form-label">Level (1 đến 999)</label>
                        <input type="number" name="level" class="form-control"
                               value="{{ old('level', $user->level) }}">
                        <div class="form-text">
                            Đổi level sẽ đặt XP về mức tối thiểu của level đó
                            (ví dụ Level 10 = {{ number_format(\App\Models\User::xpForLevel(10)) }} XP).
                            Giữ nguyên level thì XP không đổi.
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Chuỗi hiện tại (ngày)</label>
                        <input type="number" name="streak" class="form-control"
                               value="{{ old('streak', $user->streak) }}">
                        <div class="form-text">
                            Đặt lớn hơn 0 thì được tính là đã hoạt động hôm nay.
                            Giá trị lưu trong database: {{ $user->streak }}.
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Chuỗi kỷ lục (ngày)</label>
                        <input type="number" name="best_streak" class="form-control"
                               value="{{ old('best_streak', $user->best_streak) }}">
                        <div class="form-text">Quyết định các phần thưởng mở theo chuỗi. Phải ≥ chuỗi hiện tại.</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Lý do (không bắt buộc)</label>
                        <input type="text" name="reason" class="form-control" value="{{ old('reason') }}"
                               placeholder="Ví dụ: Khắc phục lỗi hệ thống">
                    </div>

                    <button class="btn btn-primary">Lưu thay đổi</button>
                </form>
            </div>
        </div>
    </div>

    {{-- Cộng / trừ XP --}}
    <div class="col-lg-6 mb-4">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-body fw-bold">Cộng / trừ XP</div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.users.xp', $user) }}">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Số XP</label>
                        <input type="number" name="amount" class="form-control" placeholder="Ví dụ 50 hoặc -30">
                        <div class="form-text">Số dương là cộng, số âm là trừ. XP không xuống dưới 0. Level tự tính lại.</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Lý do (không bắt buộc)</label>
                        <input type="text" name="reason" class="form-control" placeholder="Ví dụ: Thưởng sự kiện">
                    </div>

                    <button class="btn btn-warning">Áp dụng</button>
                </form>

                <hr>

                <form method="POST" action="{{ route('admin.users.ranking', $user) }}">
                    @csrf @method('PATCH')
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="fw-bold">Bảng xếp hạng</div>
                            <small class="text-muted">
                                {{ $user->hidden_from_ranking ? 'Đang bị ẩn khỏi mọi bảng xếp hạng.' : 'Đang hiển thị trên các bảng xếp hạng.' }}
                            </small>
                        </div>
                        <button class="btn btn-outline-{{ $user->hidden_from_ranking ? 'success' : 'danger' }}">
                            {{ $user->hidden_from_ranking ? 'Hiện lại' : 'Ẩn khỏi xếp hạng' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<h5 class="mb-3">Lịch sử chỉnh sửa</h5>
<div class="card shadow-sm">
    <table class="table mb-0 align-middle">
        <thead><tr><th>Thời gian</th><th>Admin</th><th>Trường</th><th>Thay đổi</th><th>Lý do</th></tr></thead>
        <tbody>
            @forelse ($adjustments as $a)
                <tr>
                    <td>{{ $a->created_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $a->admin?->name ?? '(đã xóa)' }}</td>
                    <td>{{ $fieldLabels[$a->field] ?? $a->field }}</td>
                    <td>{{ $a->old_value }} → <strong>{{ $a->new_value }}</strong></td>
                    <td class="text-muted">{{ $a->reason ?: '—' }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted py-4">Chưa có chỉnh sửa nào.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection