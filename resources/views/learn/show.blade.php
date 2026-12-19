@extends('layouts.app')

@section('title', $lesson->title)

@section('content')
<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb mb-0 small">
        <li class="breadcrumb-item"><a href="/learn">Học qua video</a></li>
        <li class="breadcrumb-item"><a href="/learn?subject_id={{ $lesson->subject_id }}">{{ $lesson->subject->name }}</a></li>
        <li class="breadcrumb-item active" aria-current="page">Bài {{ $siblings->search(fn ($l) => $l->id === $lesson->id) + 1 }}</li>
    </ol>
</nav>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="ratio ratio-16x9 video-frame mb-3">
            <iframe src="{{ $lesson->embedUrl() }}" title="{{ $lesson->title }}"
                    allow="accelerometer; encrypted-media; gyroscope; picture-in-picture; fullscreen"
                    referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
        </div>

        <h1 class="h3 mb-2">{{ $lesson->title }}</h1>
        <div class="mb-3">
            <span class="badge bg-primary-subtle text-primary-emphasis">
                {{ $lesson->subject->icon }} {{ $lesson->subject->name }}
            </span>
            <a href="{{ $lesson->watchUrl() }}" target="_blank" rel="noopener noreferrer"
               class="small text-decoration-none ms-2">Mở trên YouTube <i class="bi bi-box-arrow-up-right"></i></a>
        </div>

        @if ($lesson->description)
            <div class="card shadow-sm mb-3">
                <div class="card-body" style="white-space: pre-line;">{{ $lesson->description }}</div>
            </div>
        @endif

        <div class="row g-2 mb-3">
            <div class="col-6">
                @if ($prev)
                    <a href="/learn/{{ $prev->id }}" class="btn btn-outline-secondary w-100 text-start text-truncate">
                        <i class="bi bi-arrow-left me-1"></i>{{ $prev->title }}
                    </a>
                @endif
            </div>
            <div class="col-6">
                @if ($next)
                    <a href="/learn/{{ $next->id }}" class="btn btn-outline-primary w-100 text-end text-truncate">
                        {{ $next->title }}<i class="bi bi-arrow-right ms-1"></i>
                    </a>
                @endif
            </div>
        </div>

        <div class="card cta-card shadow-sm">
            <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div class="d-flex align-items-center gap-3">
                    <span class="mode-icon bg-primary-subtle text-primary"><i class="bi bi-patch-question-fill"></i></span>
                    <div>
                        <div class="fw-bold">Đã học xong?</div>
                        <small class="text-muted">Kiểm tra kiến thức với bài trắc nghiệm {{ $lesson->subject->name }}.</small>
                    </div>
                </div>
                <a href="/quiz/{{ $lesson->subject->slug }}" class="btn btn-primary">
                    <i class="bi bi-play-fill"></i> Làm trắc nghiệm
                </a>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card shadow-sm sticky-side">
            <div class="card-header bg-transparent fw-bold">
                <i class="bi bi-collection-play me-1 text-danger"></i> Danh sách bài ({{ $siblings->count() }})
            </div>
            <div class="playlist">
                @foreach ($siblings as $i => $s)
                    <a href="/learn/{{ $s->id }}" class="playlist-item {{ $s->id === $lesson->id ? 'active' : '' }}">
                        <span class="playlist-no">
                            @if ($s->id === $lesson->id) <i class="bi bi-play-fill"></i> @else {{ $i + 1 }} @endif
                        </span>
                        <img src="{{ $s->thumbUrl() }}" alt="" loading="lazy">
                        <span class="line-clamp-2 small fw-semibold">{{ $s->title }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection