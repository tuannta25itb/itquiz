<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Badge;
use App\Models\RankingPeriod;
use App\Models\RankingRule;
use App\Models\Reward;
use App\Services\ImageStore;
use App\Services\RankingAwardService;
use App\Services\RankingService;
use App\Support\Filters;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class RankingRuleController extends Controller
{
    public function index(Request $request)
    {
        $kw     = Filters::text($request, 'q');
        $metric = Filters::choice($request, 'metric', RankingService::METRICS);
        $period = Filters::choice($request, 'period', array_keys(RankingRule::PERIODS));
        $status = Filters::choice($request, 'status', ['active', 'inactive']);

        $rules = RankingRule::with(['badge' => fn ($q) => $q->withCount('users'), 'reward'])
            ->when($kw !== '', fn ($q) => $q->where('name', 'like', Filters::like($kw)))
            ->when($metric !== '', fn ($q) => $q->where('metric', $metric))
            ->when($period !== '', fn ($q) => $q->where('period_type', $period))
            ->when($status === 'active', fn ($q) => $q->where('is_active', true))
            ->when($status === 'inactive', fn ($q) => $q->where('is_active', false))
            ->orderBy('metric')
            ->orderBy('max_position')
            ->paginate(12)
            ->withQueryString();

        return view('admin.ranking-rules.index', compact('rules', 'metric', 'period', 'status'));
    }

    public function create()
    {
        return view('admin.ranking-rules.form', [
            'rule'    => new RankingRule(['period_type' => 'week', 'metric' => 'xp', 'max_position' => 1, 'is_active' => true]),
            'rewards' => Reward::orderBy('type')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request, RankingAwardService $awards)
    {
        $data = $this->validated($request);

        $rule = DB::transaction(function () use ($data, $request) {
            $rule = new RankingRule([
                'name'         => $data['name'],
                'period_type'  => $data['period_type'],
                'metric'       => $data['metric'],
                'max_position' => $data['max_position'],
                'reward_id'    => $data['reward_id'] ?? null,
                'is_active'    => $request->boolean('is_active'),
            ]);

            $badge = Badge::create([
                'name'        => $data['name'],
                'slug'        => $this->uniqueSlug($data['name']),
                'description' => $rule->describe(),
                'icon'        => $data['icon'] ?? null,
                'image_path'  => $request->hasFile('image') ? ImageStore::save($request->file('image'), 'badges') : null,
                'metric'      => Badge::RANKING,
                'threshold'   => 0,
                'is_active'   => true,
            ]);

            $rule->badge_id = $badge->id;
            $rule->save();

            return $rule;
        });

        $msg = 'Đã tạo luật "' . $rule->name . '".';

        if ($request->boolean('apply_past')) {
            $b = $r = 0;

            foreach (RankingPeriod::all() as $period) {
                $res = $awards->award($period);
                $b += $res['badges'];
                $r += $res['rewards'];
            }

            $msg .= " Đã trao bù cho các kỳ đã chốt: {$b} huy hiệu, {$r} phần thưởng.";
        }

        return redirect()->route('admin.ranking-rules.index')->with('success', $msg);
    }

    public function edit(RankingRule $rule)
    {
        return view('admin.ranking-rules.form', [
            'rule'    => $rule->load('badge'),
            'rewards' => Reward::orderBy('type')->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, RankingRule $rule)
    {
        $data = $this->validated($request);

        $oldImage = null;
        $changed  = false;

        DB::transaction(function () use ($data, $request, $rule, &$oldImage, &$changed) {
            $rule->update([
                'name'         => $data['name'],
                'period_type'  => $data['period_type'],
                'metric'       => $data['metric'],
                'max_position' => $data['max_position'],
                'reward_id'    => $data['reward_id'] ?? null,
                'is_active'    => $request->boolean('is_active'),
            ]);

            if ($badge = $rule->badge) {
                $attrs = [
                    'name'        => $data['name'],
                    'icon'        => $data['icon'] ?? null,
                    'description' => $rule->describe(),
                ];

                if ($request->hasFile('image')) {
                    $attrs['image_path'] = ImageStore::save($request->file('image'), 'badges');
                    $oldImage = $badge->image_path;
                    $changed  = true;
                } elseif ($request->boolean('remove_image')) {
                    $attrs['image_path'] = null;
                    $oldImage = $badge->image_path;
                    $changed  = true;
                }

                $badge->update($attrs);
            }
        });

        if ($changed) {
            ImageStore::delete($oldImage);
        }

        return redirect()->route('admin.ranking-rules.index')
            ->with('success', 'Đã cập nhật luật. Luật mới áp dụng từ lần chốt kỳ kế tiếp hoặc khi bấm "Trao thưởng lại".');
    }

    public function destroy(RankingRule $rule)
    {
        $rule->delete();

        return redirect()->route('admin.ranking-rules.index')
            ->with('success', 'Đã xóa luật. Huy hiệu và phần thưởng đã trao vẫn được giữ.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name'         => 'required|string|max:100',
            'period_type'  => 'required|in:week,month,any',
            'metric'       => 'required|in:xp,level,streak',
            'max_position' => 'required|integer|between:1,' . RankingService::TOP_STORED,
            'reward_id'    => 'nullable|exists:rewards,id',
            'icon'         => 'nullable|string|max:10',
            'image'        => 'nullable|file|mimes:png,webp,jpg,jpeg|max:2048|dimensions:ratio=1/1,min_width=64',
        ], [
            'max_position.between' => 'Top phải từ 1 đến ' . RankingService::TOP_STORED . ' (bảng chốt chỉ lưu tối đa ' . RankingService::TOP_STORED . ' người).',
            'image.mimes'          => 'Ảnh chỉ nhận PNG, JPG hoặc WebP.',
            'image.max'            => 'Ảnh tối đa 2 MB.',
            'image.dimensions'     => 'Ảnh phải là hình vuông, tối thiểu 64x64 pixel.',
        ]);
    }

    private function uniqueSlug(string $name): string
    {
        $base = 'rank-' . (Str::slug($name) ?: 'badge');
        $slug = $base;
        $i    = 2;

        while (Badge::where('slug', $slug)->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }
}