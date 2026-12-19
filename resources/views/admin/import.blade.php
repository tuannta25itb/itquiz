@extends('layouts.admin')

@section('title', 'Nhập câu hỏi')

@section('content')
<h3 class="mb-3">📥 Nhập câu hỏi từ CSV</h3>

<div class="card shadow-sm mb-3" style="max-width: 800px;">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.questions.import.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label class="form-label">Chọn file CSV (UTF-8)</label>
                <input type="file" name="file" accept=".csv,.txt" class="form-control">
            </div>
            <button class="btn btn-primary">Nhập</button>
            <a href="{{ route('admin.questions.index') }}" class="btn btn-outline-secondary">Hủy</a>
        </form>
    </div>
</div>

<div class="card shadow-sm" style="max-width: 800px;">
    <div class="card-body">
        <h6>Định dạng file</h6>
        <p class="small text-muted mb-2">Dòng đầu là tiêu đề. Mỗi dòng sau là một câu hỏi:</p>
        <pre class="bg-body-secondary p-3 rounded small mb-2">subject_slug,content,option_a,option_b,option_c,option_d,correct,difficulty,explanation
lap-trinh-web,"Thẻ nào tạo đoạn văn?",&lt;p&gt;,&lt;div&gt;,&lt;span&gt;,&lt;a&gt;,A,easy,"Thẻ p là paragraph."</pre>
        <p class="small mb-0">
            <strong>correct</strong>: A, B, C hoặc D · <strong>difficulty</strong>: easy, medium, hard ·
            <strong>subject_slug</strong>: lấy ở cột Slug trang Môn học.
        </p>
    </div>
</div>
@endsection