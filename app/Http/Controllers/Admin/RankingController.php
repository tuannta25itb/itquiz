<?php

namespace App\Http\Controllers\Admin;

use App\Services\RankingAwardService;
use App\Http\Controllers\Controller;
use App\Http\Controllers\LeaderboardController;
use App\Models\RankingEntry;
use App\Models\RankingPeriod;
use App\Services\RankingService;
use App\Support\Filters;
use DomainException;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class RankingController extends Controller
{
    public function index(Request $request, RankingService $ranking)
    {
        $kw   = Filters::text($request, 'q');
        $type = Filters::choice($request, 'type', ['week', 'month']);

        $periods = RankingPeriod::with('closer')
            ->withCount(['entries as people_count' => fn ($q) => $q->where('metric', 'xp')])
            ->when($kw !== '', fn ($q) => $q->where('period_key', 'like', Filters::like($kw)))
            ->when($type !== '', fn ($q) => $q->where('type', $type))
            ->orderByDesc('starts_on')
            ->paginate(10)
            ->withQueryString();

        // Các kỳ gần đây đã kết thúc, đánh dấu kỳ nào đã chốt
        $closed = RankingPeriod::get(['type', 'period_key'])
            ->map(fn ($p) => $p->type . '|' . $p->period_key)
            ->all();

        $candidates = [];
        foreach (['week' => 8, 'month' => 6] as $t => $count) {
            for ($i = 1; $i <= $count; $i++) {
                $date = $t === 'week' ? now()->subWeeks($i) : now()->subMonthsNoOverflow($i);
                [$key, $start, $end] = $ranking->periodFor($t, $date);

                $candidates[] = [
                    'value'  => $t . '|' . $start->toDateString(),
                    'label'  => RankingPeriod::makeLabel($t, $start, $end),
                    'closed' => in_array($t . '|' . $key, $closed, true),
                    'group'  => $t === 'week' ? 'Theo tuần' : 'Theo tháng',
                ];
            }
        }

        return view('admin.rankings.index', [
            'periods'    => $periods,
            'candidates' => collect($candidates)->groupBy('group'),
            'type'       => $type,
        ]);
    }

    public function store(Request $request, RankingService $ranking)
    {
        $data = $request->validate([
            'period' => ['required', 'regex:/^(week|month)\|\d{4}-\d{2}-\d{2}$/'],
        ], [
            'period.required' => 'Hãy chọn kỳ cần chốt.',
            'period.regex'    => 'Kỳ không hợp lệ.',
        ]);

        [$type, $date] = explode('|', $data['period']);
        [$y, $m, $d]   = array_map('intval', explode('-', $date));

        abort_unless(checkdate($m, $d, $y), 422);

        try {
            $period = $ranking->close($type, Carbon::create($y, $m, $d), Auth::user());
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('admin.rankings.show', $period)
            ->with('success', 'Đã chốt ' . $period->label() . '.');
    }

    public function show(Request $request, RankingPeriod $period)
    {
        $metric = Filters::choice($request, 'metric', RankingService::METRICS, 'xp');

        $entries = RankingEntry::with('user')
            ->where('ranking_period_id', $period->id)
            ->where('metric', $metric)
            ->orderBy('position')
            ->orderBy('id')
            ->paginate(25)
            ->withQueryString();

        return view('admin.rankings.show', [
            'period'  => $period->load('closer'),
            'entries' => $entries,
            'metric'  => $metric,
            'metrics' => LeaderboardController::METRICS,
        ]);
    }

    public function destroy(RankingPeriod $period)
    {
        $label = $period->label();
        $period->delete();   // ranking_entries xóa theo nhờ cascadeOnDelete

        return redirect()->route('admin.rankings.index')
            ->with('success', "Đã xóa kỳ chốt {$label}. Bạn có thể chốt lại.");
    }

    public function award(RankingPeriod $period, RankingAwardService $awards)
{
    $res = $awards->award($period);

    return back()->with(
        'success',
        "Đã trao thưởng cho {$period->label()}: {$res['badges']} huy hiệu mới, {$res['rewards']} phần thưởng mới."
    );
}
}