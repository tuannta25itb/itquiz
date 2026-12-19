@extends('layouts.admin')

@section('title', 'Người dùng')

@section('content')
<x-admin-head icon="people-fill" color="primary" title="Người dùng" sub="Tài khoản, điểm và quyền" />

<x-filter-bar placeholder="Tìm theo tên hoặc email..." :reset="route('admin.users.index')"
              :count="$users->total()">
    <div class="col-6 col-md-2">
        <select name="role" class="form-select" onchange="this.form.submit()">
            <option value="">Mọi quyền</option>
            <option value="admin" @selected($role === 'admin')>Admin</option>
            <option value="user" @selected($role === 'user')>Người dùng</option>
        </select>
    </div>
    <div class="col-6 col-md-2">
        <select name="status" class="form-select" onchange="this.form.submit()">
            <option value="">Mọi trạng thái</option>
            <option value="active" @selected($status === 'active')>Hoạt động</option>
            <option value="banned" @selected($status === 'banned')>Bị khóa</option>
            <option value="hidden" @selected($status === 'hidden')>Ẩn khỏi BXH</option>
        </select>
    </div>
    <div class="col-6 col-md-3">
        <select name="sort" class="form-select" onchange="this.form.submit()">
            @foreach (['latest' => 'Mới nhất', 'xp' => 'Nhiều XP nhất', 'level' => 'Level cao nhất', 'streak' => 'Chuỗi kỷ lục cao nhất'] as $key => $label)
                <option value="{{ $key }}" @selected($sort === $key)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
</x-filter-bar>

<div data-live-results>
<div class="card shadow-sm">
    <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
        <thead>
            <tr>
                <th>Người dùng</th><th>Quyền</th><th>Level</th><th>XP</th>
                <th>Chuỗi kỷ lục</th><th>Trạng thái</th><th class="text-end">Thao tác</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($users as $user)
                <tr>
                    <td>
                        <div class="fw-bold">
                            {{ $user->name }}

                            @unless ($user->hasPassword())
                                <span class="badge bg-info text-body">Google</span>
                            @endunless
                        </div>

                        <small class="text-muted">{{ $user->email }}</small>
                    </td>
                    <td>
                        <span class="badge bg-{{ $user->role === 'admin' ? 'warning text-body' : 'secondary' }}">
                            {{ $user->role }}
                        </span>
                    </td>
                    <td>{{ $user->level }}</td>
                    <td>{{ number_format($user->xp) }}</td>
                    <td>{{ $user->best_streak }}</td>
                    <td>
                        @if ($user->is_banned)
                            <span class="badge bg-danger">Bị khóa</span>
                        @else
                            <span class="badge bg-success">Hoạt động</span>
                        @endif
                        @if ($user->hidden_from_ranking)
                            <span class="badge bg-dark">Ẩn BXH</span>
                        @endif
                    </td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('admin.users.edit', $user) }}"
                           class="btn btn-sm btn-primary">Sửa</a>

                        @if ($user->id !== auth()->id())
                            <form action="{{ route('admin.users.role', $user) }}" method="POST" class="d-inline">
                                @csrf @method('PATCH')
                                <button class="btn btn-sm btn-outline-primary">
                                    {{ $user->role === 'admin' ? 'Hạ quyền' : 'Lên admin' }}
                                </button>
                            </form>
                            <form action="{{ route('admin.users.ban', $user) }}" method="POST" class="d-inline">
                                @csrf @method('PATCH')
                                <button class="btn btn-sm btn-outline-warning">
                                    {{ $user->is_banned ? 'Mở khóa' : 'Khóa' }}
                                </button>
                            </form>
                            <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Xóa người dùng này cùng toàn bộ lịch sử làm bài?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Xóa</button>
                            </form>
                        @else
                            <small class="text-muted">(bạn)</small>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    </div>
</div>
</div>

<div class="mt-3">{{ $users->links() }}</div>
@endsection