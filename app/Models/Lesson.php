<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lesson extends Model
{
    protected $fillable = ['subject_id', 'title', 'youtube_id', 'description', 'sort_order', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    // Nhận link hoặc ID, trả về ID 11 ký tự hợp lệ hoặc null
    public static function parseYoutubeId(?string $input): ?string
    {
        $input = trim((string) $input);

        if ($input === '') {
            return null;
        }

        // Người dùng dán thẳng ID
        if (preg_match('/^[A-Za-z0-9_-]{11}$/', $input)) {
            return $input;
        }

        // Thiếu http thì thêm vào để parse_url hiểu
        $url = preg_match('#^https?://#i', $input) ? $input : 'https://' . $input;

        $parts = parse_url($url);
        $host  = strtolower($parts['host'] ?? '');
        $host  = preg_replace('/^(www\.|m\.|music\.)/', '', $host);

        if (!in_array($host, ['youtube.com', 'youtu.be', 'youtube-nocookie.com'], true)) {
            return null;   // không phải YouTube
        }

        $id = null;

        if ($host === 'youtu.be') {
            $id = trim($parts['path'] ?? '', '/');
        } elseif (preg_match('#^/(embed|shorts|live|v)/([^/?]+)#', $parts['path'] ?? '', $m)) {
            $id = $m[2];
        } else {
            parse_str($parts['query'] ?? '', $query);
            $id = is_string($query['v'] ?? null) ? $query['v'] : null;
        }

        return $id && preg_match('/^[A-Za-z0-9_-]{11}$/', $id) ? $id : null;
    }

    public function embedUrl(): string
    {
        return 'https://www.youtube-nocookie.com/embed/' . $this->youtube_id . '?rel=0';
    }

    public function thumbUrl(): string
    {
        return 'https://i.ytimg.com/vi/' . $this->youtube_id . '/mqdefault.jpg';
    }

    public function watchUrl(): string
    {
        return 'https://www.youtube.com/watch?v=' . $this->youtube_id;
    }
}