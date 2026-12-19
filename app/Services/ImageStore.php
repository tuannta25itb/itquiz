<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class ImageStore
{
    // Lưu file vào public/uploads/{folder}, trả về đường dẫn tương đối
    public static function save(UploadedFile $file, string $folder): string
    {
        $name = Str::random(40) . '.' . $file->extension();

        $file->move(public_path("uploads/{$folder}"), $name);

        return "uploads/{$folder}/{$name}";
    }

    // Xóa file (chỉ xóa file nằm trong uploads/)
    public static function delete(?string $path): void
    {
        if ($path && str_starts_with($path, 'uploads/') && !str_contains($path, '..')) {
            $full = public_path($path);

            if (is_file($full)) {
                @unlink($full);
            }
        }
    }
}