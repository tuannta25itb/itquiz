<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Badge;
use App\Services\BadgeService;
use App\Services\ImageStore;
use App\Support\Filters;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class BadgeController extends Controller
{
    public function index(Request $request)
    {
        $kw     = Filters::text($request, 'q');
        $metric = Filters::choice($request, 'metric', array_keys(Badge::METRICS));
        $status = Filters::choice($request, 'status', ['active', 'inactive']);
        $source = Filters::choice($request, 'source', ['image', 'emoji']);

        $badges = Badge::withCount('users')
            ->when($kw !== '', fn ($q) => $q->where('name', 'like', Filters::like($kw)))
            ->when($metric !== '', fn ($q) => $q->where('metric', $metric))
            ->when($status === 'active', fn ($q) => $q->where('is_active', true))
            ->when($status === 'inactive', fn ($q) => $q->where('is_active', false))
            ->when($source === 'image', fn ($q) => $q->whereNotNull('image_path'))
            ->when($source === 'emoji', fn ($q) => $q->whereNull('image_path'))
            ->orderBy('metric')
            ->orderBy('threshold')
            ->paginate(12)
            ->withQueryString();

        return view('admin.badges.index', compact('badges', 'metric', 'status', 'source'));
    }

    public function create()
    {
        return view('admin.badges.form', [
            'badge' => new Badge(['metric' => 'streak', 'is_active' => true, 'icon' => '🏅']),
        ]);
    }

    public function store(Request $request, BadgeService $service)
    {
        // Ô mốc nhận nhiều số: "3, 7, 10" -> [3, 7, 10]
        $request->merge(['list' => $this->parseList($request->input('threshold'))]);

        $data = $request->validate([
            'name'        => 'required|string|max:100',
            'metric'      => ['required', Rule::in(array_keys(Badge::METRICS))],
            'list'        => 'required|array|min:1|max:20',
            'list.*'      => 'integer|min:1|max:1000000',
            'description' => 'nullable|string|max:160',
            'icon'        => 'nullable|string|max:10',
            'image'       => $this->imageRule(),
        ], [
            'list.required' => 'Hãy nhập ít nhất một mốc.',
            'list.max'      => 'Tối đa 20 mốc mỗi lần tạo.',
            'list.*.integer' => 'Mốc phải là số nguyên, cách nhau bằng dấu phẩy (ví dụ 3, 7, 10).',
            'list.*.min'    => 'Mốc phải từ 1 trở lên.',
            'image.mimes'   => 'Ảnh chỉ nhận PNG, JPG hoặc WebP.',
            'image.max'     => 'Ảnh tối đa 2 MB.',
            'image.dimensions' => 'Ảnh phải là hình vuông, tối thiểu 64x64 pixel.',
        ]);

        $list = array_values(array_unique(array_map('intval', $data['list'])));

        if (count($list) > 1 && $request->hasFile('image')) {
            return back()->withInput()->withErrors([
                'image' => 'Tạo nhiều mốc cùng lúc thì chưa gắn ảnh được. Hãy tạo xong rồi sửa từng huy hiệu để thêm ảnh.',
            ]);
        }

        $dup = Badge::where('metric', $data['metric'])->whereIn('threshold', $list)->pluck('threshold')->all();

        if ($dup) {
            return back()->withInput()->withErrors([
                'threshold' => 'Đã có huy hiệu cùng loại ở mốc: ' . implode(', ', $dup) . '.',
            ]);
        }

        $imagePath = $request->hasFile('image') ? ImageStore::save($request->file('image'), 'badges') : null;

        $created = DB::transaction(function () use ($list, $data, $imagePath, $request) {
            $out = [];

            foreach ($list as $n) {
                $name = str_contains($data['name'], '{n}')
                    ? str_replace('{n}', $n, $data['name'])
                    : (count($list) > 1 ? $data['name'] . ' ' . $n : $data['name']);

                $out[] = Badge::create([
                    'name'        => $name,
                    'slug'        => $this->uniqueSlug($name),
                    'description' => $data['description'] ?? null,
                    'icon'        => $data['icon'] ?? null,
                    'image_path'  => $imagePath,
                    'metric'      => $data['metric'],
                    'threshold'   => $n,
                    'is_active'   => $request->boolean('is_active'),
                ]);
            }

            return $out;
        });

        $given = 0;
        foreach ($created as $badge) {
            $given += $service->backfill($badge);
        }

        return redirect()->route('admin.badges.index')
            ->with('success', 'Đã tạo ' . count($created) . " huy hiệu, cấp cho {$given} lượt người dùng đã đủ điều kiện.");
    }

    public function edit(Badge $badge)
    {
        // trong edit(Badge $badge) và update(Request $request, Badge $badge, ...):
if ($badge->metric === Badge::RANKING) {
    return redirect()->route('admin.ranking-rules.index')
        ->with('error', 'Huy hiệu xếp hạng được chỉnh trong trang Luật thưởng hạng.');
}
        return view('admin.badges.form', compact('badge'));
    }

    public function update(Request $request, Badge $badge, BadgeService $service)
    {
        // trong edit(Badge $badge) và update(Request $request, Badge $badge, ...):
if ($badge->metric === Badge::RANKING) {
    return redirect()->route('admin.ranking-rules.index')
        ->with('error', 'Huy hiệu xếp hạng được chỉnh trong trang Luật thưởng hạng.');
}
        $data = $request->validate([
            'name'        => 'required|string|max:100',
            'metric'      => ['required', Rule::in(array_keys(Badge::METRICS))],
            'threshold'   => [
                'required', 'integer', 'min:1', 'max:1000000',
                Rule::unique('badges', 'threshold')->where('metric', $request->input('metric'))->ignore($badge->id),
            ],
            'description' => 'nullable|string|max:160',
            'icon'        => 'nullable|string|max:10',
            'image'       => $this->imageRule(),
        ], [
            'threshold.unique' => 'Đã có huy hiệu cùng loại và mốc này.',
            'image.mimes'      => 'Ảnh chỉ nhận PNG, JPG hoặc WebP.',
            'image.max'        => 'Ảnh tối đa 2 MB.',
            'image.dimensions' => 'Ảnh phải là hình vuông, tối thiểu 64x64 pixel.',
        ]);

        unset($data['image']);
        $data['is_active'] = $request->boolean('is_active');

        $oldImage = $badge->image_path;

        if ($request->hasFile('image')) {
            $data['image_path'] = ImageStore::save($request->file('image'), 'badges');
        } elseif ($request->boolean('remove_image')) {
            $data['image_path'] = null;
        }

        $badge->update($data);

        if (array_key_exists('image_path', $data)) {
            ImageStore::delete($oldImage);
        }

        $given = $service->backfill($badge);

        return redirect()->route('admin.badges.index')
            ->with('success', "Đã cập nhật huy hiệu. Cấp thêm cho {$given} người dùng.");
    }

    public function destroy(Badge $badge)
    {
        $image = $badge->image_path;

        $badge->delete();   // user_badges xóa theo nhờ cascadeOnDelete
        ImageStore::delete($image);

        return redirect()->route('admin.badges.index')
            ->with('success', 'Đã xóa huy hiệu. Hãy ưu tiên "tắt" nếu chỉ muốn ẩn tạm.');
    }

    private function imageRule(): string
    {
        return 'nullable|file|mimes:png,webp,jpg,jpeg|max:2048|dimensions:ratio=1/1,min_width=64';
    }

    // "3, 7; 10" -> ['3', '7', '10']
    private function parseList(mixed $raw): array
    {
        if (!is_string($raw)) {
            return [];
        }

        return array_values(array_unique(preg_split('/[\s,;]+/', trim($raw), -1, PREG_SPLIT_NO_EMPTY)));
    }

    private function uniqueSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'badge';
        $slug = $base;
        $i    = 2;

        while (Badge::where('slug', $slug)->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }
}