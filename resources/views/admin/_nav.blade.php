@php
    $groups = [
        'Tổng quan' => [
            ['admin.dashboard',           'speedometer2',   'Bảng điều khiển',   'admin.dashboard'],
        ],
        'Nội dung' => [
            ['admin.subjects.index',      'journal-bookmark', 'Môn học',         'admin.subjects.*'],
            ['admin.questions.index',     'patch-question',   'Câu hỏi',         'admin.questions.*'],
            ['admin.presets.index',       'sliders',          'Gói đề',          'admin.presets.*'],
            ['admin.lessons.index',       'play-btn',         'Bài học video',   'admin.lessons.*'],
            ['admin.imports.index', 'clock-history', 'Lịch sử nhập CSV', 'admin.imports.*'],
        ],
        'Người dùng' => [
            ['admin.users.index',         'people',           'Người dùng',      'admin.users.*'],
            ['admin.badges.index',        'award',            'Huy hiệu',        'admin.badges.*'],
            ['admin.rewards.index',       'gift',             'Phần thưởng',     'admin.rewards.*'],
        ],
        'Xếp hạng' => [
            ['admin.rankings.index',      'trophy',           'Chốt xếp hạng',   'admin.rankings.*'],
            ['admin.ranking-rules.index', 'stars',            'Luật thưởng hạng', 'admin.ranking-rules.*'],
            ['admin.adjustments.index',   'journal-text',     'Nhật ký chỉnh sửa', 'admin.adjustments.*'],
        ],
    ];
@endphp

<nav class="admin-nav" aria-label="Menu quản trị">
    <div class="d-none d-lg-flex align-items-center justify-content-between mb-2 px-2">
        <x-logo :height="34" :text="true" :href="route('admin.dashboard')" />
        <span class="badge bg-warning text-dark">Admin</span>
    </div>

    @foreach ($groups as $label => $items)
        <div class="admin-nav-label">{{ $label }}</div>
        @foreach ($items as [$route, $icon, $text, $pattern])
            <a href="{{ route($route) }}" class="admin-link {{ request()->routeIs($pattern) ? 'active' : '' }}"
               @if (request()->routeIs($pattern)) aria-current="page" @endif>
                <i class="bi bi-{{ $icon }}"></i><span>{{ $text }}</span>
            </a>
        @endforeach
    @endforeach

    <div class="mt-auto pt-4">
        <a href="/" class="admin-link"><i class="bi bi-box-arrow-up-right"></i><span>Về trang web</span></a>
    </div>
</nav>