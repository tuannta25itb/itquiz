<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Badge extends Model
{
    protected $fillable = [
        'name', 'slug', 'description', 'icon', 'image_path',
        'metric', 'threshold', 'is_active',
    ];

    // Danh sách loại thành tích. Thêm loại mới: thêm một dòng ở đây
    // và một nhánh trong BadgeService::value()
    const METRICS = [
        'attempts' => ['label' => 'Số bài đã làm',          'text' => 'Hoàn thành :n bài'],
        'perfect'  => ['label' => 'Số bài điểm tuyệt đối',  'text' => 'Đạt điểm tuyệt đối :n lần'],
        'subjects' => ['label' => 'Số môn khác nhau đã thử', 'text' => 'Thử sức :n môn khác nhau'],
        'correct'  => ['label' => 'Tổng số câu trả lời đúng', 'text' => 'Trả lời đúng :n câu'],
        'streak'   => ['label' => 'Chuỗi kỷ lục (ngày)',    'text' => 'Chuỗi kỷ lục :n ngày'],
        'level'    => ['label' => 'Level',                   'text' => 'Đạt Level :n'],
        'xp'       => ['label' => 'Tổng XP',                 'text' => 'Đạt :n XP'],
    ];
const RANKING = 'ranking';
    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'user_badges')->withTimestamps();
    }

    public function imageUrl(): ?string
    {
        return $this->image_path ? asset($this->image_path) : null;
    }

    public function metricLabel(): string
{
    if ($this->metric === self::RANKING) {
        return 'Trao theo xếp hạng';
    }

    return self::METRICS[$this->metric]['label'] ?? $this->metric;
}

public function requirementText(): string
{
    if ($this->metric === self::RANKING) {
        return $this->description ?: 'Thành tích xếp hạng';
    }

    $template = self::METRICS[$this->metric]['text'] ?? ':n';

    return str_replace(':n', number_format($this->threshold), $template);
}

    // Admin nhập mô tả riêng thì dùng, không thì dùng câu tự sinh
    public function descriptionText(): string
    {
        return $this->description ?: $this->requirementText();
    }
}