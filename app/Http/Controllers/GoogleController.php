<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\InvalidStateException;

class GoogleController extends Controller
{
    // Đăng nhập / đăng ký bằng Google
    public function redirect()
    {
        return Socialite::driver('google')->with(['prompt' => 'select_account'])->redirect();
    }

    // Liên kết Google vào tài khoản đang đăng nhập (bấm từ trang Cài đặt)
    public function startLink(Request $request)
    {
        $request->session()->put('google_link', true);

        return Socialite::driver('google')->with(['prompt' => 'select_account'])->redirect();
    }

    public function callback(Request $request)
    {
        // Lấy và xóa cờ "đang liên kết" ngay, dù sau đó có lỗi hay không
        $linking = (bool) $request->session()->pull('google_link', false) && Auth::check();

        if ($request->has('error')) {
            return $this->fail($linking, 'Bạn đã hủy đăng nhập bằng Google.');
        }

        try {
            $g = Socialite::driver('google')->user();
        } catch (InvalidStateException $e) {
            return $this->fail($linking, 'Phiên đăng nhập đã hết hạn, hãy thử lại. (Hãy mở web bằng đúng 127.0.0.1)');
        } catch (\Throwable $e) {
            report($e);

            return $this->fail($linking, 'Không kết nối được với Google, hãy thử lại sau.');
        }

        $googleId = (string) $g->getId();
        $email    = Str::lower((string) $g->getEmail());
        $verified = (bool) ($g->user['email_verified'] ?? false);

        // --- Chế độ liên kết từ trang Cài đặt ---
        if ($linking) {
            return $this->link(Auth::user(), $googleId);
        }

        // --- Chế độ đăng nhập ---
        $user = User::where('google_id', $googleId)->first();
        $note = null;

        if (!$user) {
            if ($email === '' || !$verified) {
                return $this->fail(false, 'Google chưa xác minh email này nên không thể đăng nhập.');
            }

            $user = User::where('email', $email)->first();

            if ($user) {
                // Email trùng tài khoản cũ: liên kết
                if ($user->is_banned) {
                    return $this->fail(false, 'Tài khoản của bạn đã bị khóa.');
                }

                $user->forceFill(['google_id' => $googleId]);

                // Tài khoản chưa từng xác minh email: vô hiệu mật khẩu cũ (xem 24.1)
                if (!$user->email_verified_at) {
                    $user->password = null;
                    $user->email_verified_at = now();
                    $note = 'Tài khoản đã được liên kết với Google. Mật khẩu cũ đã bị vô hiệu vì email chưa từng được xác minh, hãy đặt mật khẩu mới trong Cài đặt nếu cần.';
                }

                $user->save();
            } else {
                // Chưa có tài khoản: tạo mới
                $user = User::forceCreate([
                    'name'              => Str::limit($g->getName() ?: Str::before($email, '@'), 255, ''),
                    'email'             => $email,
                    'google_id'         => $googleId,
                    'password'          => null,
                    'email_verified_at' => now(),
                ]);

                $note = 'Chào mừng bạn! Tài khoản đã được tạo bằng Google.';
            }
        }

        if ($user->is_banned) {
            return $this->fail(false, 'Tài khoản của bạn đã bị khóa.');
        }

        Auth::login($user, true);
        $request->session()->regenerate();

        return redirect()->intended('/')->with('success', $note ?? 'Đăng nhập thành công!');
    }

    public function unlink(Request $request)
    {
        $user = Auth::user();

        if (!$user->hasPassword()) {
            return back()->with('error', 'Hãy đặt mật khẩu trước khi hủy liên kết, nếu không bạn sẽ không còn cách đăng nhập.');
        }

        $user->forceFill(['google_id' => null])->save();

        return back()->with('success', 'Đã hủy liên kết Google.');
    }

    private function link(User $user, string $googleId)
    {
        $owner = User::where('google_id', $googleId)->first();

        if ($owner && $owner->id !== $user->id) {
            return redirect('/settings')->with('error', 'Tài khoản Google này đã được liên kết với một tài khoản khác.');
        }

        $user->forceFill(['google_id' => $googleId])->save();

        return redirect('/settings')->with('success', 'Đã liên kết tài khoản Google.');
    }

    private function fail(bool $linking, string $message)
    {
        return $linking
            ? redirect('/settings')->with('error', $message)
            : redirect('/login')->withErrors(['email' => $message]);
    }
}