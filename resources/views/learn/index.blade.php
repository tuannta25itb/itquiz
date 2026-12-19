@extends('layouts.app')

@section('title', 'Học qua video')

@section('content')
<x-page-title icon="play-btn-fill" color="danger" title="Học qua video"
              sub="Xem bài giảng chọn lọc trước khi làm trắc nghiệm." />

<x-filter-bar placeholder="Tìm bài học..." reset="/learn" :count="$total">
    <div class="col-6 col-md-3">
        <select name="subject_id" class="form-select" onchange="this.form.submit()">
            <option value="">-- Tất cả môn --</option>
            @foreach ($subjects as $s)
                <option value="{{ $s->id }}" @selected($subjectId === $s->id)>{{ $s->name }}</option>
            @endforeach
        </select>
    </div>
</x-filter-bar>

<div data-live-results>
@forelse ($groups as $items)
    @php $subject = $items->first()->subject; @endphp

    <section class="mb-5">
        <div class="d-flex justify-content-between align-items-center gap-2 mb-3">
            <h2 class="h5 mb-0 d-flex align-items-center gap-2">
                <span class="subject-dot">{{ $subject->icon ?: '📘' }}</span>
                {{ $subject->name }}
                <span class="badge bg-body-secondary text-body fw-normal">{{ $items->count() }} bài</span>
            </h2>
            <a href="/quiz/{{ $subject->slug }}" class="btn btn-sm btn-primary">
                Làm trắc nghiệm <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <div class="row g-3">
            @foreach ($items as $l)
                <div class="col-sm-6 col-lg-4 col-xl-3">
                    <a href="/learn/{{ $l->id }}" class="text-decoration-none text-body d-block h-100">
                        <article class="card lesson-card h-100 shadow-sm">
                            <div class="ratio ratio-16x9 thumb">
                                <img src="{{ $l->thumbUrl() }}" alt="" loading="lazy" class="object-fit-cover">
                                <span class="play-badge"><i class="bi bi-play-fill"></i></span>
                            </div>
                            <div class="card-body">
                                <h3 class="h6 fw-bold line-clamp-2 mb-1">{{ $l->title }}</h3>
                                @if ($l->description)
                                    <p class="small text-muted line-clamp-2 mb-0">{{ $l->description }}</p>
                                @endif
                            </div>
                        </article>
                    </a>
                </div>
            @endforeach
        </div>
    </section>
@empty
    <div class="text-center text-muted py-5">
        <i class="bi bi-camera-video-off fs-1 d-block mb-2"></i>
        {{ request()->except('page') ? 'Không tìm thấy bài học phù hợp.' : 'Chưa có bài học nào.' }}
    </div>
@endforelse
</div>
@endsection