<?php

namespace App\Http\Controllers\Admin;

use App\Support\Filters;
use App\Http\Controllers\Controller;
use App\Models\Reward;
use App\Services\ImageStore;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class RewardController extends Controller
{
   public function index(Request $request)
{
    $kw     = Filters::text($request, 'q');
    $type   = Filters::choice($request, 'type', ['frame', 'background']);
    $unlock = Filters::choice($request, 'unlock', ['level', 'streak', 'rank']);
    $source = Filters::choice($request, 'source', ['image', 'css']);

    $rewards = Reward::query()
        ->when($kw !== '', function ($q) use ($kw) {
            $like = Filters::like($kw);
            $q->where(fn ($w) => $w->where('name', 'like', $like)->orWhere('slug', 'like', $like));
        })
        ->when($type !== '', fn ($q) => $q->where('type', $type))
        ->when($unlock !== '', fn ($q) => $q->where('unlock_type', $unlock))
        ->when($source === 'image', fn ($q) => $q->whereNotNull('image_path'))
        ->when($source === 'css', fn ($q) => $q->whereNull('image_path'))
        ->orderBy('type')
        ->orderBy('sort_order')
        ->paginate(12)
        ->withQueryString();

    return view('admin.rewards.index', compact('rewards', 'type', 'unlock', 'source'));
}


    public function create()
    {
        return view('admin.rewards.form', [
            'reward' => new Reward(['type' => 'frame', 'unlock_type' => 'level', 'unlock_value' => 1, 'sort_order' => 0]),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request, null);

        $data['slug']       = $this->uniqueSlug($data['name']);
        $data['image_path'] = ImageStore::save($request->file('image'), $this->folder($data['type']));
        unset($data['image']);

        Reward::create($data);

        return redirect()->route('admin.rewards.index')->with('success', 'Đã thêm phần thưởng.');
    }

    public function edit(Reward $reward)
    {
        return view('admin.rewards.form', compact('reward'));
    }

    public function update(Request $request, Reward $reward)
    {
        $data = $this->validated($request, $reward);
        unset($data['image']);

        $oldImage = $reward->image_path;

        if ($request->hasFile('image')) {
            $data['image_path'] = ImageStore::save($request->file('image'), $this->folder($reward->type));
        } elseif ($request->boolean('remove_image') && $reward->hasCssFallback()) {
            $data['image_path'] = null;   // quay về hình CSS
        }

        $reward->update($data);

        if (array_key_exists('image_path', $data)) {
            ImageStore::delete($oldImage);
        }

        return redirect()->route('admin.rewards.index')->with('success', 'Đã cập nhật phần thưởng.');
    }

    public function destroy(Reward $reward)
    {
        $image = $reward->image_path;

        $reward->delete();
        ImageStore::delete($image);

        return redirect()->route('admin.rewards.index')
            ->with('success', 'Đã xóa phần thưởng. Người đang trang bị nó đã được gỡ.');
    }

    private function folder(string $type): string
    {
        return $type === 'frame' ? 'frames' : 'backgrounds';
    }

    private function validated(Request $request, ?Reward $reward): array
    {
        // Loại "rank" không cần mốc: đặt tạm 1 để qua kiểm tra, lưu lại là 0
if ($request->input('unlock_type') === 'rank') {
    $request->merge(['unlock_value' => 1]);
}

        // Khi sửa, loại phần thưởng cố định; khi thêm, lấy từ form
        $type = $reward?->type ?? $request->input('type');

        $rules = [
            'name'         => 'required|string|max:100',
            'unlock_type'  => 'required|in:level,streak,rank',
            'unlock_value' => 'required|integer|min:1|max:3650',
            'sort_order'   => 'required|integer|between:0,999',
        ];

        if (!$reward) {
            $rules['type'] = 'required|in:frame,background';
        }

        $imageRule = $type === 'frame'
    ? 'mimes:png,webp|max:2048|dimensions:ratio=1/1,min_width=256'
    : 'mimes:jpg,jpeg,png,webp|max:3072|dimensions:ratio=3/1,min_width=900';

        $rules['image'] = ($reward ? 'nullable' : 'required') . '|file|' . $imageRule;

        $data = $request->validate($rules, [
            'image.required'   => 'Hãy chọn một ảnh.',
            'image.mimes'      => $type === 'frame'
                ? 'Khung chỉ nhận PNG hoặc WebP (nền trong suốt).'
                : 'Ảnh nền chỉ nhận JPG, PNG hoặc WebP.',
            'image.max'        => 'Ảnh quá nặng (khung tối đa 2 MB, nền tối đa 3 MB).',
            'image.dimensions' => $type === 'frame'
    ? 'Khung phải là ảnh vuông, tối thiểu 256x256 (khuyên dùng 512x512).'
    : 'Ảnh nền phải tỉ lệ 3:1, rộng tối thiểu 900 px (khuyên dùng 1500x500).',
        ]);

        if ($data['unlock_type'] === 'rank') {
    $data['unlock_value'] = 0;
}

return $data;

    }

    private function uniqueSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'reward';
        $slug = $base;
        $i    = 2;

        while (Reward::where('slug', $slug)->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }
}