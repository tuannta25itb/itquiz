@extends('layouts.app')

@section('title', 'Kho phần thưởng')

@section('content')
<x-page-title icon="gift-fill" color="danger" title="Kho phần thưởng" sub="Khung avatar và ảnh nền bạn đã mở khóa" />

{{-- Xem trước hồ sơ --}}
<div class="card shadow-sm mb-4 overflow-hidden">
    <div class="profile-banner {{ $user->background ? $user->background->coverClass() : 'cover-default' }}"
         style="{{ $user->background?->coverStyle() }}"></div>
    <div class="card-body d-flex align-items-center gap-3 py-3">

       <button type="button"
        class="avatar-edit rewards-avatar-pull"
        id="avatarPick"
        title="Bấm để đổi avatar"
        aria-label="Đổi avatar">
            <x-avatar :user="$user" :size="104" />
            <span class="avatar-edit-cam"><i class="bi bi-camera-fill"></i></span>
        </button>

        <div class="flex-grow-1 min-w-0">
            <div class="fs-4 fw-bold text-truncate">{{ $user->name }}</div>
            <div class="text-muted">Level {{ $user->level }} · Chuỗi kỷ lục {{ $user->best_streak }} ngày</div>
        </div>

        @if ($user->avatar_path)
            <form method="POST" action="/avatar" onsubmit="return confirm('Xóa ảnh avatar?')">
                @csrf @method('DELETE')
                <button class="btn-icon" title="Xóa ảnh avatar" aria-label="Xóa ảnh avatar"><i class="bi bi-trash3"></i></button>
            </form>
        @endif

        <form method="POST" action="/avatar" enctype="multipart/form-data" id="avatarForm" class="d-none">
            @csrf
            <input type="file" name="avatar" id="avatarInput" accept="image/png,image/jpeg,image/webp">
        </form>
    </div>
</div>

@error('avatar')
    <div class="alert alert-danger">{{ $message }}</div>
@enderror

{{-- Khung avatar --}}
<h5 class="mb-3"><i class="bi bi-person-bounding-box text-primary me-2"></i>Khung avatar</h5>
<div class="row mb-4">
    @foreach ($frames as $r)
        @php
            $unlocked = $r->isUnlockedBy($user);
            $equipped = $user->frame_id === $r->id;
        @endphp
        <div class="col-6 col-md-4 col-lg-2 mb-3">
            <div class="card h-100 text-center shadow-sm hover-lift {{ $equipped ? 'border border-2 border-warning' : '' }} {{ $unlocked ? '' : 'reward-locked' }}">
                <div class="card-body d-flex flex-column align-items-center">
                   <div class="mb-2 reward-preview">
    <x-avatar :user="$user" :size="72" :frame="$r" />
    @unless ($unlocked)
        <span class="lock-badge"><i class="bi bi-lock-fill"></i></span>
    @endunless
</div>
                    <div class="fw-bold small">{{ $r->name }}</div>
                    <div class="small text-muted mb-2">{{ $unlocked ? 'Đã mở khóa' : 'Khóa: ' . $r->requirementText() }}</div>

                    <div class="mt-auto w-100">
                        @if ($equipped)
                            <form method="POST" action="/rewards/equip">
                                @csrf
                                <input type="hidden" name="type" value="frame">
                                <button class="btn btn-sm btn-outline-secondary w-100">Đang dùng · Bỏ</button>
                            </form>
                        @elseif ($unlocked)
                            <form method="POST" action="/rewards/equip">
                                @csrf
                                <input type="hidden" name="type" value="frame">
                                <input type="hidden" name="reward_id" value="{{ $r->id }}">
                                <button class="btn btn-sm btn-primary w-100">Trang bị</button>
                            </form>
                        @else
                            <button class="btn btn-sm btn-secondary w-100" disabled>Chưa mở</button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>

{{-- Ảnh nền --}}
<h5 class="mb-3"><i class="bi bi-image-fill text-success me-2"></i>Ảnh nền hồ sơ</h5>
<div class="row mb-4">
    @foreach ($backgrounds as $r)
        @php
            $unlocked = $r->isUnlockedBy($user);
            $equipped = $user->background_id === $r->id;
        @endphp
        <div class="col-6 col-md-4 col-lg-3 mb-3">
            <div class="card h-100 shadow-sm hover-lift {{ $equipped ? 'border border-2 border-warning' : '' }} {{ $unlocked ? '' : 'reward-locked' }}">
              <div class="reward-preview">
    <div class="{{ $r->coverClass() }} rounded-top" style="aspect-ratio: 3/1; {{ $r->coverStyle() }}"></div>
    @unless ($unlocked)
        <span class="lock-badge"><i class="bi bi-lock-fill"></i></span>
    @endunless
</div>
                <div class="card-body text-center">
                    <div class="fw-bold small">{{ $r->name }}</div>
                    <div class="small text-muted mb-2">{{ $unlocked ? 'Đã mở khóa' : 'Khóa: ' . $r->requirementText() }}</div>

                    @if ($equipped)
                        <form method="POST" action="/rewards/equip">
                            @csrf
                            <input type="hidden" name="type" value="background">
                            <button class="btn btn-sm btn-outline-secondary w-100">Đang dùng · Bỏ</button>
                        </form>
                    @elseif ($unlocked)
                        <form method="POST" action="/rewards/equip">
                            @csrf
                            <input type="hidden" name="type" value="background">
                            <input type="hidden" name="reward_id" value="{{ $r->id }}">
                            <button class="btn btn-sm btn-primary w-100">Trang bị</button>
                        </form>
                    @else
                        <button class="btn btn-sm btn-secondary w-100" disabled>Chưa mở</button>
                    @endif
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection

@push('scripts')
<script>
(() => {
    const input = document.getElementById('avatarInput');
    const form  = document.getElementById('avatarForm');
    document.getElementById('avatarPick').addEventListener('click', () => input.click());

    input.addEventListener('change', () => {
        const f = input.files[0];
        if (!f) return;
        if (!['image/png', 'image/jpeg', 'image/webp'].includes(f.type)) { alert('Chỉ nhận ảnh JPG, PNG hoặc WebP.'); input.value = ''; return; }
        if (f.size > 2 * 1024 * 1024) { alert('Ảnh tối đa 2 MB.'); input.value = ''; return; }
        form.submit();
    });
    window.addEventListener('pageshow', () => { input.value = ''; });
})();
</script>
@endpush