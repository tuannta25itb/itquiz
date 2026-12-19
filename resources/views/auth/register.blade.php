@extends('layouts.auth')

@section('title', 'Đăng ký')

@section('content')
<h1 class="h3 fw-bold mb-1">Tạo tài khoản</h1>
<p class="text-muted mb-4">Miễn phí và chỉ mất vài giây.</p>

<x-google-button :label="'Đăng ký với Google'" />

<div class="d-flex align-items-center gap-2 my-4">
    <hr class="flex-grow-1 m-0"><small class="text-muted">hoặc dùng email</small><hr class="flex-grow-1 m-0">
</div>

<form method="POST" action="/register">
    @csrf

    <div class="mb-3">
        <label class="form-label fw-semibold" for="name">Họ tên</label>
        <div class="input-group has-validation">
            <span class="input-group-text"><i class="bi bi-person"></i></span>
            <input type="text" id="name" name="name" value="{{ old('name') }}" autocomplete="name" autofocus
                   class="form-control @error('name') is-invalid @enderror" placeholder="Nguyễn Văn A">
            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label fw-semibold" for="email">Email</label>
        <div class="input-group has-validation">
            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
            <input type="email" id="email" name="email" value="{{ old('email') }}" autocomplete="email"
                   class="form-control @error('email') is-invalid @enderror" placeholder="ban@example.com">
            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label fw-semibold" for="password">Mật khẩu</label>
        <div class="input-group has-validation">
            <span class="input-group-text"><i class="bi bi-lock"></i></span>
            <input type="password" id="password" name="password" autocomplete="new-password"
                   class="form-control @error('password') is-invalid @enderror" placeholder="Tối thiểu 6 ký tự">
            <button type="button" class="btn btn-outline-secondary" data-toggle-password tabindex="-1"
                    aria-label="Hiện hoặc ẩn mật khẩu"><i class="bi bi-eye"></i></button>
            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>

    <div class="mb-4">
        <label class="form-label fw-semibold" for="password_confirmation">Nhập lại mật khẩu</label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-shield-lock"></i></span>
            <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password"
                   class="form-control" placeholder="Nhập lại mật khẩu">
        </div>
    </div>

    <button class="btn btn-primary btn-lg w-100">
        <i class="bi bi-rocket-takeoff me-1"></i> Tạo tài khoản
    </button>
</form>

<p class="text-center text-muted mt-4 mb-0">
    Đã có tài khoản? <a href="/login" class="fw-semibold">Đăng nhập</a>
</p>
@endsection