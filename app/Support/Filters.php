<?php

namespace App\Support;

use Illuminate\Http\Request;

class Filters
{
    // Ô tìm kiếm: luôn trả về chuỗi (không phải mảng)
    public static function text(Request $request, string $key): string
    {
        $value = $request->query($key);

        return is_string($value) ? trim($value) : '';
    }

    // Ô chọn: chỉ nhận giá trị nằm trong danh sách cho phép
    public static function choice(Request $request, string $key, array $allowed, string $default = ''): string
    {
        $value = $request->query($key);

        return is_string($value) && in_array($value, $allowed, true) ? $value : $default;
    }

    // Id (số nguyên dương) hoặc null
    public static function id(Request $request, string $key): ?int
    {
        $value = $request->query($key);

        return is_string($value) && ctype_digit($value) && strlen($value) < 10 ? (int) $value : null;
    }

    // Ngày dạng Y-m-d hợp lệ hoặc null
    public static function date(Request $request, string $key): ?string
    {
        $value = $request->query($key);

        if (!is_string($value) || !preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $value, $m)) {
            return null;
        }

        return checkdate((int) $m[2], (int) $m[3], (int) $m[1]) ? $value : null;
    }

    // Chuẩn bị từ khóa cho LIKE: thoát % _ \ rồi bọc %...%
    public static function like(string $keyword): string
    {
        return '%' . addcslashes($keyword, '%_\\') . '%';
    }
}