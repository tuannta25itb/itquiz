@extends('layouts.app')

@section('title', 'Sổ câu sai')

@section('content')
<x-page-title icon="journal-text" title="Sổ câu sai" sub="Làm đúng một câu khi ôn tập thì câu đó được đánh dấu đã thuộc. Ôn tập không cộng XP." />

<div class="row">
    @forelse ($subjects as $s)
        <div class="col-md-6 col-lg-4 mb-3">
            <div class="card shadow-sm h-100 hover-lift">
                <div class="card-body">
                    <h5 class="card-title">{{ $s->icon }} {{ $s->name }}</h5>

                    <div class="d-flex gap-2 mb-3">
                        <span class="badge bg-danger">{{ $s->open_count }} câu cần ôn</span>
                        <span class="badge bg-success">{{ $s->mastered_count }} đã thuộc</span>
                    </div>

                    @if ($s->open_count > 0)
                        <a href="/review/{{ $s->slug }}" class="btn btn-primary">
                            Ôn {{ min($s->open_count, $perRound) }} câu
                        </a>
                    @else
                        <button class="btn btn-outline-success" disabled><i class="bi bi-check2-all"></i> Đã thuộc hết</button>
                    @endif
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-secondary">
                Sổ câu sai đang trống. Làm một bài trắc nghiệm, những câu sai sẽ tự vào đây.
            </div>
        </div>
    @endforelse
</div>
@endsection