@extends('layouts.admin')

@section('title', $import->filename)

@section('content')
<a href="{{ route('admin.imports.index') }}" class="text-decoration-none">← Lịch sử nhập CSV</a>

<x-admin-head icon="filetype-csv" color="success" :title="$import->filename"
              :sub="'Nhập lúc ' . $import->created_at->format('d/m/Y H:i') . ' · ' . $questions->total() . ' câu'" />

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th>#</th><th>Câu hỏi</th><th>Môn</th><th class="text-end">Sửa</th></tr></thead>
            <tbody>
                @forelse ($questions as $q)
                    <tr>
                        <td>{{ $q->id }}</td>
                        <td>{{ \Illuminate\Support\Str::limit($q->content, 90) }}</td>
                        <td>{{ $q->subject->name }}</td>
                        <td class="text-end">
                            <a href="{{ route('admin.questions.edit', $q) }}" class="btn btn-sm btn-outline-primary">Sửa</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-muted py-4">Đợt này không còn câu nào.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $questions->links() }}</div>
@endsection