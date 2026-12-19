@extends('layouts.app')

@section('title', 'Cài đặt tài khoản')

@section('content')
<div class="mx-auto" style="max-width: 720px;">
    <x-page-title icon="gear-fill" color="secondary" title="Cài đặt tài khoản" />

    {{-- Thông tin cá nhân --}}
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-body fw-bold">Thông tin cá nhân</div>
        <div class="card-body">
            <div class="d-flex align-items-center gap-3 mb-3">
                <x-avatar :user="$user" :size="56" />
                <a href="/rewards" class="btn btn-sm btn-outline-primary">Đổi avatar, khung, nền</a>
            </div>

            <form method="POST" action="/settings/profile">
                @csrf @method('PATCH')

                <div class="mb-3">
                    <label class="form-label">Họ tên</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}"
                           class="form-control @error('name', 'profile') is-invalid @enderror">
                    @error('name', 'profile') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}"
                           class="form-control @error('email', 'profile') is-invalid @enderror">
                    @error('email', 'profile') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Giới thiệu ngắn</label>
                    <textarea name="bio" rows="2" maxlength="200"
                              class="form-control @error('bio', 'profile') is-invalid @enderror"
                              placeholder="Vài dòng về bạn (tối đa 200 ký tự)">{{ old('bio', $user->bio) }}</textarea>
                    @error('bio', 'profile') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Mật khẩu hiện tại <small class="text-muted">(chỉ cần khi đổi email)</small></label>
                    <input type="password" name="current_password"
                           class="form-control @error('current_password', 'profile') is-invalid @enderror">
                    @error('current_password', 'profile') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <button class="btn btn-primary">Lưu thông tin</button>
            </form>
        </div>
    </div>
<div class="card shadow-sm mb-4">
    <div class="card-header bg-body fw-bold">Đăng nhập bằng Google</div>
    <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-2">
        @if ($user->google_id)
            <div>
                <span class="badge bg-success">Đã liên kết</span>
                <small class="text-muted d-block mt-1">Bạn có thể đăng nhập bằng tài khoản Google.</small>
            </div>

            @if ($user->hasPassword())
                <form method="POST" action="/auth/google/unlink"
                      onsubmit="return confirm('Hủy liên kết Google? Bạn vẫn đăng nhập được bằng email và mật khẩu.')">
                    @csrf
                    <button class="btn btn-outline-danger btn-sm">Hủy liên kết</button>
                </form>
            @else
                <small class="text-muted">Đặt mật khẩu bên dưới để có thể hủy liên kết.</small>
            @endif
        @else
            <div>
                <span class="badge bg-secondary">Chưa liên kết</span>
                <small class="text-muted d-block mt-1">Liên kết để đăng nhập nhanh bằng Google.</small>
            </div>
            <form method="POST" action="/auth/google/link">
                @csrf
                <button class="btn btn-primary btn-sm">Liên kết Google</button>
            </form>
        @endif
    </div>
</div>
    {{-- Đổi mật khẩu --}}
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-body fw-bold">Đổi mật khẩu</div>
        <div class="card-body">
            <form method="POST" action="/settings/password">
                @csrf @method('PUT')

                @if ($user->hasPassword())
    <div class="mb-3">
        <label class="form-label">Mật khẩu hiện tại</label>
        <input type="password" name="current_password"
               class="form-control @error('current_password', 'password') is-invalid @enderror">
        @error('current_password', 'password') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
@else
    <div class="alert alert-info py-2">Tài khoản của bạn chưa có mật khẩu (đăng nhập bằng Google). Đặt mật khẩu để cũng đăng nhập được bằng email.</div>
@endif

                <div class="mb-3">
                    <label class="form-label">Mật khẩu mới</label>
                    <input type="password" name="password"
                           class="form-control @error('password', 'password') is-invalid @enderror">
                    @error('password', 'password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Nhập lại mật khẩu mới</label>
                    <input type="password" name="password_confirmation" class="form-control">
                </div>

                <button class="btn btn-warning">Đổi mật khẩu</button>
            </form>
        </div>
    </div>
</div>
@endsection