<?php

namespace App\Http\Controllers\Admin;

use App\Support\Filters;
use App\Http\Controllers\Controller;
use App\Models\QuizPreset;
use Illuminate\Http\Request;

class PresetController extends Controller
{
 const SORTS = [
    'order'   => ['sort_order', 'asc'],
    'count'   => ['question_count', 'desc'],
    'minutes' => ['minutes', 'desc'],
    'used'    => ['attempts_count', 'desc'],
];

public function index(Request $request)
{
    $kw     = Filters::text($request, 'q');
    $status = Filters::choice($request, 'status', ['active', 'inactive']);
    $sort   = Filters::choice($request, 'sort', array_keys(self::SORTS), 'order');
    [$column, $dir] = self::SORTS[$sort];

    $presets = QuizPreset::withCount('attempts')
        ->when($kw !== '', fn ($q) => $q->where('name', 'like', Filters::like($kw)))
        ->when($status === 'active', fn ($q) => $q->where('is_active', true))
        ->when($status === 'inactive', fn ($q) => $q->where('is_active', false))
        ->orderBy($column, $dir)
        ->orderBy('id')
        ->get();

    return view('admin.presets.index', compact('presets', 'status', 'sort'));
}

    public function create()
    {
        return view('admin.presets.form', [
            'preset' => new QuizPreset(['is_active' => true, 'sort_order' => 0]),
        ]);
    }

    public function store(Request $request)
    {
        QuizPreset::create($this->validated($request));

        return redirect()->route('admin.presets.index')->with('success', 'Đã thêm gói đề.');
    }

    public function edit(QuizPreset $preset)
    {
        return view('admin.presets.form', compact('preset'));
    }

    public function update(Request $request, QuizPreset $preset)
    {
        $preset->update($this->validated($request));

        return redirect()->route('admin.presets.index')->with('success', 'Đã cập nhật gói đề.');
    }

    public function destroy(QuizPreset $preset)
    {
        $preset->delete();

        return redirect()->route('admin.presets.index')->with('success', 'Đã xóa gói đề.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name'           => 'required|string|max:100',
            'question_count' => 'required|integer|between:1,65535',
            'minutes'        => 'required|integer|between:1,65535',
            'sort_order'     => 'required|integer|between:0,999',
        ]);

        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}