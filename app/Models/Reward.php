<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Reward extends Model
{
    protected $fillable = ['type', 'name', 'slug', 'unlock_type', 'unlock_value', 'sort_order', 'image_path'];

    // Người này đã đủ điều kiện dùng phần thưởng này chưa?
   public function isUnlockedBy(User $user): bool
{
    // Được tặng (qua xếp hạng) thì luôn dùng được
    if ($user->grantedRewards->contains('id', $this->id)) {
        return true;
    }

    return match ($this->unlock_type) {
        'level'  => $user->level >= $this->unlock_value,
        'streak' => $user->best_streak >= $this->unlock_value,
        default  => false,   // 'rank': chỉ mở bằng cách được tặng
    };
}

    // Lọc ra các phần thưởng đã mở với level và chuỗi kỷ lục cho trước
    public function scopeUnlockedFor(Builder $query, int $level, int $bestStreak): Builder
    {
        return $query->where(function ($w) use ($level, $bestStreak) {
            $w->where(fn ($q) => $q->where('unlock_type', 'level')->where('unlock_value', '<=', $level))
              ->orWhere(fn ($q) => $q->where('unlock_type', 'streak')->where('unlock_value', '<=', $bestStreak));
        });
    }

    public function requirementText(): string
{
    return match ($this->unlock_type) {
        'level'  => "Đạt Level {$this->unlock_value}",
        'streak' => "Chuỗi {$this->unlock_value} ngày",
        default  => 'Thành tích xếp hạng',
    };
}

    // Các phần thưởng có sẵn hình CSS (từ seeder Bước 13)
const CSS_SLUGS = [
    'bronze', 'silver', 'gold', 'diamond', 'fire', 'rainbow',
    'sunrise', 'ocean', 'forest', 'galaxy', 'aurora',
];

public function hasCssFallback(): bool
{
    return in_array($this->slug, self::CSS_SLUGS, true);
}

public function imageUrl(): ?string
{
    return $this->image_path ? asset($this->image_path) : null;
}

// Class và style để vẽ ảnh nền: có ảnh thì dùng ảnh, không thì dùng CSS theo slug
public function coverClass(): string
{
    return $this->image_path ? 'cover-img' : 'cover-' . $this->slug;
}

public function coverStyle(): string
{
    return $this->image_path ? 'background-image:url(' . asset($this->image_path) . ')' : '';
}
}