@extends('layouts.admin')

@section('title', 'Lịch sử nhập CSV')

@section('content')
<x-admin-head icon="filetype-csv" color="success" title="Lịch sử nhập CSV"
              sub="Mỗi lần nhập là một đợt. Xóa đợt sẽ xóa tất cả câu hỏi thuộc đợt đó.">
    <x-slot:actions>
        <a href="{{ route('admin.questions.import') }}" class="btn btn-primary">
            <i class="bi bi-upload me-1"></i>Nhập CSV mới
        </a>
    </x-slot:actions>
</x-admin-head>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr><th>File</th><th>Số câu còn lại</th><th>Người nhập</th><th>Lúc nhập</th><th class="text-end">Thao tác</th></tr>
            </thead>
            <tbody>
                @forelse ($imports as $im)
                    @php $done = $answered[$im->id] ?? 0; @endphp
                    <tr>
                        <td class="fw-semibold"><i class="bi bi-filetype-csv text-success me-1"></i>{{ $im->filename }}</td>
                        <td>
                            {{ $im->questions_count }} / {{ $im->question_count }}
                            @if ($im->questions_count < $im->question_count)
                                <small class="text-muted d-block">đã xóa lẻ {{ $im->question_count - $im->questions_count }} câu</small>
                            @endif
                        </td>
                        <td>{{ $im->importer?->name ?? '(đã xóa)' }}</td>
                        <td class="text-nowrap">{{ $im->created_at->format('d/m/Y H:i') }}</td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.imports.show', $im) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-eye"></i> Xem
                            </a>
                            <form action="{{ route('admin.imports.destroy', $im) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Xóa đợt nhập &quot;{{ e($im->filename) }}&quot; cùng {{ $im->questions_count }} câu hỏi?{{ $done ? "\n\nCẢNH BÁO: đã có $done câu trả lời của người dùng trong lịch sử làm bài sẽ bị xóa theo." : '' }}\n\nKhông thể hoàn tác.')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash3"></i> Xóa cả đợt</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">Chưa có lần nhập CSV nào.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $imports->links() }}</div>
@endsection