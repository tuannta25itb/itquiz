<?php

namespace App\Http\Controllers\Admin;

use App\Services\ImageStore;
use App\Support\Filters;
use App\Http\Controllers\Controller;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SubjectController extends Controller
{
 const SORTS = [
    'latest'    => ['created_at', 'desc'],
    'name'      => ['name', 'asc'],
    'questions' => ['questions_count', 'desc'],
];

public function index(Request $request)
{
    $kw   = Filters::text($request, 'q');
    $has  = Filters::choice($request, 'has', ['with', 'without']);
    $sort = Filters::choice($request, 'sort', array_keys(self::SORTS), 'latest');
    [$column, $dir] = self::SORTS[$sort];

    $subjects = Subject::withCount('questions')
        ->when($kw !== '', function ($q) use ($kw) {
            $like = Filters::like($kw);
            $q->where(fn ($w) => $w->where('name', 'like', $like)
                ->orWhere('slug', 'like', $like)
                ->orWhere('description', 'like', $like));
        })
        ->when($has === 'with', fn ($q) => $q->has('questions'))
        ->when($has === 'without', fn ($q) => $q->doesntHave('questions'))
        ->orderBy($column, $dir)
        ->orderBy('id')
        ->paginate(10)
        ->withQueryString();

    return view('admin.subjects.index', compact('subjects', 'has', 'sort'));
}

    public function create()
    {
        return view('admin.subjects.form', ['subject' => new Subject()]);
    }

   

    public function edit(Subject $subject)
    {
        return view('admin.subjects.form', compact('subject'));
    }

public function store(Request $request)
{
    $data = $this->validated($request);
    unset($data['cover']);

    $data['slug'] = $this->uniqueSlug($data['name']);

    if ($request->hasFile('cover')) {
        $data['cover_path'] = ImageStore::save($request->file('cover'), 'subjects');
    }

    Subject::create($data);

    return redirect()->route('admin.subjects.index')->with('success', 'Đã thêm môn học.');
}

public function update(Request $request, Subject $subject)
{
    $data = $this->validated($request);
    unset($data['cover']);

    $oldCover = $subject->cover_path;

    if ($request->hasFile('cover')) {
        $data['cover_path'] = ImageStore::save($request->file('cover'), 'subjects');
    } elseif ($request->boolean('remove_cover')) {
        $data['cover_path'] = null;
    }

    $subject->update($data);

    if (array_key_exists('cover_path', $data)) {
        ImageStore::delete($oldCover);
    }

    return redirect()->route('admin.subjects.index')->with('success', 'Đã cập nhật môn học.');
}

public function destroy(Subject $subject)
{
    $cover = $subject->cover_path;

    $subject->delete();
    ImageStore::delete($cover);

    return redirect()->route('admin.subjects.index')->with('success', 'Đã xóa môn học.');
}

    private function validated(Request $request): array
    {
        return $request->validate([
    'name'        => 'required|string|max:255',
    'description' => 'nullable|string|max:500',
    'icon'        => 'nullable|string|max:10',
    'cover'       => 'nullable|file|mimes:jpg,jpeg,png,webp|max:3072|dimensions:min_width=640,min_height=360,ratio=16/9',
], [
    'cover.mimes'      => 'Ảnh bìa chỉ nhận JPG, PNG hoặc WebP.',
    'cover.max'        => 'Ảnh bìa tối đa 3 MB.',
    'cover.dimensions' => 'Ảnh bìa phải tỉ lệ 16:9 (khuyên dùng 1280x720), tối thiểu 640x360.',
]);
    }

    // Tạo slug từ tên, nếu trùng thì thêm -2, -3...
    private function uniqueSlug(string $name): string
    {
        $base = Str::slug($name);
        $slug = $base;
        $i = 2;

        while (Subject::where('slug', $slug)->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }
}