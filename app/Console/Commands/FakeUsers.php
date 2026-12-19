<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Models\XpLog;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class FakeUsers extends Command
{
    protected $signature = 'users:fake
                            {count=100 : Số người dùng cần tạo}
                            {--max-xp=8000 : XP tối đa}
                            {--max-streak=40 : Chuỗi tối đa}
                            {--purge : Xóa toàn bộ người dùng giả}';

    protected $description = 'Tạo hàng loạt người dùng giả với level, XP, chuỗi ngẫu nhiên';

    const DOMAIN = '@fake.itquiz.test';

    private array $ho    = ['Nguyễn', 'Trần', 'Lê', 'Phạm', 'Hoàng', 'Huỳnh', 'Phan', 'Vũ', 'Võ', 'Đặng', 'Bùi', 'Đỗ', 'Hồ', 'Ngô', 'Dương', 'Lý'];
    private array $dem   = ['Văn', 'Thị', 'Minh', 'Hoàng', 'Quốc', 'Anh', 'Thanh', 'Ngọc', 'Gia', 'Đức', 'Hữu', 'Thu', 'Bảo', 'Tuấn'];
    private array $ten   = ['An', 'Bình', 'Châu', 'Dũng', 'Giang', 'Hà', 'Hiếu', 'Hùng', 'Khoa', 'Lan', 'Linh', 'Long', 'Mai', 'Nam', 'Nhi', 'Phát', 'Phúc', 'Quân', 'Sơn', 'Thảo', 'Tú', 'Tuấn', 'Vy', 'Yến', 'Trang', 'Hải', 'Khánh', 'Duy'];

    public function handle(): int
    {
        if ($this->option('purge')) {
            $n = User::where('email', 'like', '%' . self::DOMAIN)->count();
            User::where('email', 'like', '%' . self::DOMAIN)->delete();   // xp_logs, bài làm... xóa theo (cascade)
            $this->info("Đã xóa {$n} người dùng giả.");

            return self::SUCCESS;
        }

        $count     = max(1, min((int) $this->argument('count'), 5000));
        $maxXp     = max(10, (int) $this->option('max-xp'));
        $maxStreak = max(1, (int) $this->option('max-streak'));

        $password = Hash::make('12345678');   // băm một lần, dùng chung cho nhanh
        $start    = User::where('email', 'like', '%' . self::DOMAIN)->count();
        $created  = 0;

        $bar = $this->output->createProgressBar($count);

        DB::transaction(function () use ($count, $maxXp, $maxStreak, $password, $start, &$created, $bar) {
            for ($i = 1; $i <= $count; $i++) {
                $this->makeUser($start + $i, $maxXp, $maxStreak, $password);
                $created++;
                $bar->advance();
            }
        });

        $bar->finish();
        $this->newLine();
        $this->info("Đã tạo {$created} người dùng giả (mật khẩu: 12345678).");
        $this->line('Xóa chúng bằng: php artisan users:fake --purge');

        return self::SUCCESS;
    }

    private function makeUser(int $n, int $maxXp, int $maxStreak, string $password): void
    {
        $name = $this->pick($this->ho) . ' ' . $this->pick($this->dem) . ' ' . $this->pick($this->ten);

        // Phân bố lệch: nhiều người XP thấp, ít người XP cao (bình phương số ngẫu nhiên)
        $xp    = (int) round(($this->rand() ** 2) * $maxXp);
        $level = User::levelForXp($xp);

        // Chuỗi: ~30% người không có chuỗi, ~25% đang giữ chuỗi
        $best   = (int) round(($this->rand() ** 1.5) * $maxStreak);
        $alive  = $best > 0 && $this->rand() < 0.35;
        $streak = $alive ? random_int(1, $best) : 0;
        $last   = $alive ? now()->toDateString() : now()->subDays(random_int(2, 40))->toDateString();

        $joined = now()->subDays(random_int(5, 90))->subMinutes(random_int(0, 1440));

        $user = new User();
        $user->forceFill([
            'name'              => $name,
            'email'             => 'fake' . $n . self::DOMAIN,
            'password'          => $password,
            'email_verified_at' => $joined,
            'role'              => 'user',
            'xp'                => $xp,
            'level'             => $level,
            'streak'            => $streak,
            'best_streak'       => max($best, $streak),
            'last_active_date'  => $xp > 0 ? $last : null,
            'created_at'        => $joined,
            'updated_at'        => $joined,
        ])->save();

        $this->makeLogs($user, $xp, max($best, $streak), $joined);
    }

    // Chia XP thành vài lần nhận, rải trong 60 ngày gần nhất, để bảng tuần/tháng có dữ liệu
    private function makeLogs(User $user, int $xp, int $best, $joined): void
    {
        if ($xp <= 0) {
            return;
        }

        $parts   = random_int(2, 8);
        $left    = $xp;
        $running = 0;
        $rows    = [];

        for ($p = 1; $p <= $parts; $p++) {
            $amount = $p === $parts ? $left : max(1, (int) round($left * $this->rand() * 0.6));
            $amount = min($amount, $left);
            if ($amount <= 0) {
                continue;
            }

            $left   -= $amount;
            $before  = User::levelForXp($running);
            $running += $amount;

            $daysAgo = random_int(0, 60);
            $when    = now()->subDays($daysAgo)->subMinutes(random_int(0, 1400));
            if ($when->lt($joined)) {
                $when = $joined->copy()->addMinutes(random_int(1, 600));
            }

            $rows[] = [
                'user_id'         => $user->id,
                'quiz_attempt_id' => null,
                'amount'          => $amount,
                'level_before'    => $before,
                'level_after'     => User::levelForXp($running),
                'streak'          => $best > 0 ? random_int(1, $best) : 1,
                'created_at'      => $when,
                'updated_at'      => $when,
            ];
        }

        // Sắp xếp theo thời gian để level_before / level_after tăng đúng chiều
        usort($rows, fn ($a, $b) => $a['created_at'] <=> $b['created_at']);

        $running = 0;
        foreach ($rows as &$r) {
            $r['level_before'] = User::levelForXp($running);
            $running          += $r['amount'];
            $r['level_after']  = User::levelForXp($running);
        }
        unset($r);

        XpLog::insert($rows);
    }

    private function pick(array $list): string
    {
        return $list[array_rand($list)];
    }

    private function rand(): float
    {
        return random_int(0, 1000000) / 1000000;
    }
}