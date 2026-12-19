@extends('layouts.admin')

@section('title', 'Phần thưởng')

@section('content')
<x-admin-head icon="gift-fill" color="danger" title="Phần thưởng" sub="Khung avatar và ảnh nền">
    <x-slot:actions>
        <a href="{{ route('admin.rewards.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i>Thêm phần thưởng
        </a>
    </x-slot:actions>
</x-admin-head>

<x-filter-bar placeholder="Tìm theo tên hoặc slug..." :reset="route('admin.rewards.index')"
              :count="$rewards->total()">
    <div class="col-6 col-md-2">
        <select name="type" class="form-select" onchange="this.form.submit()">
            <option value="">Mọi loại</option>
            <option value="frame" @selected($type === 'frame')>Khung avatar</option>
            <option value="background" @selected($type === 'background')>Ảnh nền</option>
        </select>
    </div>
    <div class="col-6 col-md-2">
        <select name="unlock" class="form-select" onchange="this.form.submit()">
            <option value="">Mọi điều kiện</option>
            <option value="level" @selected($unlock === 'level')>Mở bằng Level</option>
            <option value="streak" @selected($unlock === 'streak')>Mở bằng Chuỗi</option>
            <option value="rank" @selected($unlock === 'rank')>Mở bằng xếp hạng</option>
        </select>
    </div>
    <div class="col-6 col-md-2">
        <select name="source" class="form-select" onchange="this.form.submit()">
            <option value="">Mọi nguồn hình</option>
            <option value="image" @selected($source === 'image')>Ảnh tải lên</option>
            <option value="css" @selected($source === 'css')>CSS</option>
        </select>
    </div>
</x-filter-bar>

<div data-live-results>
<div class="card shadow-sm">
    <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
        <thead>
            <tr><th>Xem trước</th><th>Tên</th><th>Loại</th><th>Điều kiện</th><th>Nguồn hình</th><th class="text-end">Thao tác</th></tr>
        </thead>
        <tbody>
            @forelse ($rewards as $r)
                <tr>
                    <td>
                        @if ($r->type === 'frame')
                            <x-avatar :user="auth()->user()" :size="52" :frame="$r" />
                        @else
                            <div class="{{ $r->coverClass() }} rounded"
     style="width: 120px; aspect-ratio: 3/1; {{ $r->coverStyle() }}"></div>
                        @endif
                    </td>
                    <td>
                        <div class="fw-bold">{{ $r->name }}</div>
                        <small class="text-muted"><code>{{ $r->slug }}</code></small>
                    </td>
                    <td>
                        <span class="badge bg-{{ $r->type === 'frame' ? 'info text-body' : 'secondary' }}">
                            {{ $r->type === 'frame' ? 'Khung avatar' : 'Ảnh nền' }}
                        </span>
                    </td>
                    <td>{{ $r->requirementText() }}</td>
                    <td>{{ $r->image_path ? 'Ảnh tải lên' : 'CSS' }}</td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('admin.rewards.edit', $r) }}" class="btn btn-sm btn-outline-primary">Sửa</a>
                        <form action="{{ route('admin.rewards.destroy', $r) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Xóa phần thưởng này? Người đang trang bị sẽ bị gỡ.')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Xóa</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Chưa có phần thưởng.</td></tr>
            @endforelse
        </tbody>
    </table>
    </div>
</div>
</div>

<div class="mt-3">{{ $rewards->links() }}</div>
@endsection