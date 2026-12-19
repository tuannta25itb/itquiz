<?php

namespace Database\Seeders;

use App\Models\Subject;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class QuizSeeder extends Seeder
{
    public function run(): void
    {
        // Tài khoản admin
        User::create([
            'name' => 'Admin',
            'email' => 'admin@itquiz.test',
            'password' => Hash::make('12345678'),
            'role' => 'admin',
        ]);

        // Môn học "Lập trình Web"
        $web = Subject::create([
            'name' => 'Lập trình Web',
            'slug' => 'lap-trinh-web',
            'description' => 'HTML, CSS, JavaScript và các kiến thức nền tảng.',
            'icon' => '🌐',
        ]);

        $q1 = $web->questions()->create([
            'content' => 'Thẻ HTML nào dùng để tạo liên kết?',
            'explanation' => 'Thẻ <a> (anchor) dùng để tạo hyperlink.',
            'difficulty' => 'easy',
        ]);
        $q1->options()->createMany([
            ['content' => '<a>', 'is_correct' => true],
            ['content' => '<link>', 'is_correct' => false],
            ['content' => '<href>', 'is_correct' => false],
            ['content' => '<p>', 'is_correct' => false],
        ]);

        $q2 = $web->questions()->create([
            'content' => 'Thuộc tính CSS nào dùng để đổi màu chữ?',
            'explanation' => 'Thuộc tính color quyết định màu chữ.',
            'difficulty' => 'easy',
        ]);
        $q2->options()->createMany([
            ['content' => 'font-color', 'is_correct' => false],
            ['content' => 'color', 'is_correct' => true],
            ['content' => 'text-color', 'is_correct' => false],
            ['content' => 'background', 'is_correct' => false],
        ]);
$more = [
    [
        'Thẻ nào dùng để chèn hình ảnh trong HTML?',
        'Thẻ <img> chèn ảnh, đường dẫn đặt trong thuộc tính src.',
        ['<img>', '<image>', '<pic>', '<src>'],
        0,
    ],
    [
        'Ngôn ngữ nào chạy trực tiếp trong trình duyệt để tạo tương tác?',
        'JavaScript là ngôn ngữ chạy phía client trong trình duyệt.',
        ['PHP', 'JavaScript', 'SQL', 'Python'],
        1,
    ],
    [
        'CSS là viết tắt của?',
        'CSS = Cascading Style Sheets (bảng định kiểu theo tầng).',
        ['Computer Style Sheets', 'Creative Style System', 'Cascading Style Sheets', 'Colorful Style Sheets'],
        2,
    ],
];

foreach ($more as [$content, $explanation, $options, $correctIndex]) {
    $q = $web->questions()->create([
        'content' => $content,
        'explanation' => $explanation,
        'difficulty' => 'easy',
    ]);
    foreach ($options as $i => $text) {
        $q->options()->create(['content' => $text, 'is_correct' => $i === $correctIndex]);
    }
}
        // Thêm 2 môn nữa (chưa có câu hỏi, sẽ thêm bằng trang Admin sau)
        Subject::create([
            'name' => 'Cơ sở dữ liệu',
            'slug' => 'co-so-du-lieu',
            'description' => 'SQL, thiết kế CSDL, chuẩn hóa.',
            'icon' => '🗄️',
        ]);
        Subject::create([
            'name' => 'Mạng máy tính',
            'slug' => 'mang-may-tinh',
            'description' => 'Mô hình OSI, TCP/IP, địa chỉ IP.',
            'icon' => '📡',
        ]);
    }
}