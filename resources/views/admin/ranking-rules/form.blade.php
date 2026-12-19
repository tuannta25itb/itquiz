@extends('layouts.admin')

@section('title', $rule->exists ? 'Sửa luật' : 'Thêm luật')

@section('content')
<h3 class="mb-3">{{ $rule->exists ? 'Sửa luật' : 'Thêm luật' }}</h3>

<div class="card shadow-sm" style="max-width: 700px;">
    <div class="card-body">
        <form method="POST" enctype="multipart/form-data"
              action="{{ $rule->exists ? route('admin.ranking-rules.update', $rule) : route('admin.ranking-rules.store') }}">
            @csrf
            @if ($rule->exists) @method('PUT') @endif

            <div class="mb-3">
                <label class="form-label">Tên luật (cũng là tên huy hiệu)</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $rule->name) }}"
                       placeholder="Ví dụ: Quán quân tuần">
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Kỳ</label>
                    <select name="period_type" class="form-select">
                        @foreach (\App\Models\RankingRule::PERIODS as $key => $label)
                            <option value="{{ $key }}" @selected(old('period_type', $rule->period_type) === $key)>{{ ucfirst($label) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Tiêu chí</label>
                    <select name="metric" class="form-select">
                        @foreach (\App\Models\RankingRule::METRICS as $key => $label)
                            <option value="{{ $key }}" @selected(old('metric', $rule->metric) === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Top (1 đến {{ \App\Services\RankingService::TOP_STORED }})</label>
                    <input type="number" name="max_position" class="form-control"
                           value="{{ old('max_position', $rule->max_position) }}">
                </div>
            </div>
            <div class="form-text mb-3">Đồng hạng thì tất cả cùng nhận. Ví dụ Top 1 có hai người đồng điểm, cả hai đều được thưởng.</div>

            <div class="mb-3">
                <label class="form-label">Phần thưởng kèm theo (tùy chọn)</label>
                <select name="reward_id" class="form-select">
                    <option value="">-- Chỉ trao huy hiệu --</option>
                    @foreach ($rewards as $rw)
                        <option value="{{ $rw->id }}" @selected((int) old('reward_id', $rule->reward_id) === $rw->id)>
                            {{ $rw->name }} ({{ $rw->type === 'frame' ? 'khung' : 'nền' }}, {{ $rw->requirementText() }})
                        </option>
                    @endforeach
                </select>
                <div class="form-text">Nên chọn phần thưởng kiểu "Thành tích xếp hạng" (tạo ở trang Phần thưởng).</div>
            </div>

            <hr>
            <h6>Huy hiệu</h6>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Emoji dự phòng</label>
                    <input type="text" name="icon" class="form-control" maxlength="10"
                           value="{{ old('icon', $rule->badge?->icon ?? '🏆') }}">
                </div>
                <div class="col-md-8 mb-3">
                    <label class="form-label">Ảnh {{ $rule->exists ? '(bỏ trống nếu giữ nguyên)' : '(tùy chọn)' }}</label>
                    <input type="file" name="image" class="form-control" accept="image/png,image/jpeg,image/webp">
                    <div class="form-text">Hình vuông, tối thiểu 64x64, tối đa 2 MB. Có ảnh thì dùng ảnh, không thì dùng emoji.</div>
                </div>
            </div>

            @if ($rule->exists && $rule->badge?->image_path)
                <div class="d-flex align-items-center gap-3 mb-3">
                    <x-badge-icon :badge="$rule->badge" :size="64" />
                    <div class="form-check">
                        <input type="checkbox" name="remove_image" value="1" class="form-check-input" id="rm">
                        <label class="form-check-label" for="rm">Gỡ ảnh, quay về emoji</label>
                    </div>
                </div>
            @endif

            <div class="form-check mb-2">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" class="form-check-input" id="active"
                       @checked(old('is_active', $rule->is_active))>
                <label class="form-check-label" for="active">Đang bật (được áp dụng khi chốt kỳ)</label>
            </div>

            @unless ($rule->exists)
                <div class="form-check mb-3">
                    <input type="checkbox" name="apply_past" value="1" class="form-check-input" id="past"
                           @checked(old('apply_past'))>
                    <label class="form-check-label" for="past">Trao bù cho các kỳ đã chốt trước đây</label>
                </div>
            @endunless

            <button class="btn btn-primary mt-2">Lưu</button>
            <a href="{{ route('admin.ranking-rules.index') }}" class="btn btn-outline-secondary mt-2">Hủy</a>
        </form>
    </div>
</div>
@endsection