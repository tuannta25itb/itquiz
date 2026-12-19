<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
          'name',
    'email',
    'password',
    'role',
    'xp',
    'level',
    'streak',
    'last_active_date',
    'frame_id', 'background_id',
    'avatar_path',
    'bio',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
             'last_active_date' => 'date',
             'is_banned' => 'boolean', 
             'hidden_from_ranking' => 'boolean',
        ];
    }

    public function attempts()
{
    return $this->hasMany(QuizAttempt::class);
}

public function adjustments()
{
    return $this->hasMany(AdminAdjustment::class);
}

const XP_PER_LEVEL = 1000;

// Tổng XP cần có để ĐẠT level này
public static function xpForLevel(int $level): int
{
    return 25 * ($level - 1) * ($level + 2);
}

// Từ tổng XP, suy ra level hiện tại
public static function levelForXp(int $xp): int
{
    $level = 1;

    while ($xp >= self::xpForLevel($level + 1)) {
        $level++;
    }

    return $level;
}

// XP đã tích lũy trong level hiện tại
public function xpIntoLevel(): int
{
    return $this->xp - self::xpForLevel($this->level);
}

// Tổng XP cần để đi từ level hiện tại lên level kế
public function xpNeededForNext(): int
{
    return self::xpForLevel($this->level + 1) - self::xpForLevel($this->level);
}

// Phần trăm tiến độ (0-99) để vẽ thanh progress
public function levelPercent(): int
{
    return (int) floor($this->xpIntoLevel() / $this->xpNeededForNext() * 100);
}

// Streak đang còn hiệu lực (nếu bỏ lỡ hơn 1 ngày thì hiển thị 0)
public function currentStreak(): int
{
    if (!$this->last_active_date) {
        return 0;
    }

    $alive = $this->last_active_date->isToday() || $this->last_active_date->isYesterday();

    return $alive ? $this->streak : 0;
}

public function xpLogs()
{
    return $this->hasMany(XpLog::class);
}

public function frame()
{
    return $this->belongsTo(Reward::class, 'frame_id');
}

public function background()
{
    return $this->belongsTo(Reward::class, 'background_id');
}

public function avatarUrl(): ?string
{
    return $this->avatar_path ? asset($this->avatar_path) : null;
}

public function badges()
{
    return $this->belongsToMany(Badge::class, 'user_badges')->withTimestamps();
}

public function reviews()
{
    return $this->hasMany(QuestionReview::class);
}

public function grantedRewards()
{
    return $this->belongsToMany(Reward::class, 'user_rewards')->withPivot('source')->withTimestamps();
}

public function hasPassword(): bool
{
    return !empty($this->password);
}

// Tên gọi (từ cuối): "Nguyễn Văn An" -> "An"
public function shortName(): string
{
    $name = trim(preg_replace('/\s+/u', ' ', (string) $this->name));

    if ($name === '') {
        return 'Bạn';
    }

    // Tên Google có thể là "Alex Smith": vẫn lấy từ cuối
    $parts = explode(' ', $name);

    return end($parts);
}

}
