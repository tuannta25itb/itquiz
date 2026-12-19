@extends('layouts.auth')

@section('title', 'Đăng nhập')

@section('content')
<h1 class="h3 fw-bold mb-1">Chào mừng trở lại</h1>
<p class="text-muted mb-4">Đăng nhập để tiếp tục làm bài và giữ chuỗi ngày học.</p>

<x-google-button :label="'Đăng nhập với Google'" />

<div class="d-flex align-items-center gap-2 my-4">
    <hr class="flex-grow-1 m-0"><small class="text-muted">hoặc dùng email</small><hr class="flex-grow-1 m-0">
</div>

<form method="POST" action="/login">
    @csrf

    <div class="mb-3">
        <label class="form-label fw-semibold" for="email">Email</label>
        <div class="input-group has-validation">
            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
            <input type="email" id="email" name="email" value="{{ old('email') }}" autocomplete="email" autofocus
                   class="form-control @error('email') is-invalid @enderror" placeholder="ban@example.com">
            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label fw-semibold" for="password">Mật khẩu</label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-lock"></i></span>
            <input type="password" id="password" name="password" autocomplete="current-password"
                   class="form-control" placeholder="Nhập mật khẩu">
            <button type="button" class="btn btn-outline-secondary" data-toggle-password tabindex="-1"
                    aria-label="Hiện hoặc ẩn mật khẩu"><i class="bi bi-eye"></i></button>
        </div>
    </div>

    <div class="form-check mb-4">
        <input type="checkbox" name="remember" class="form-check-input" id="remember">
        <label class="form-check-label" for="remember">Ghi nhớ đăng nhập</label>
    </div>

    <button class="btn btn-primary btn-lg w-100">
        <i class="bi bi-box-arrow-in-right me-1"></i> Đăng nhập
    </button>
</form>

<p class="text-center text-muted mt-4 mb-0">
    Chưa có tài khoản? <a href="/register" class="fw-semibold">Đăng ký miễn phí</a>
</p>
@endsection