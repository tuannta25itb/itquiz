<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class SettingsController extends Controller
{
    public function edit()
    {
        return view('settings', ['user' => Auth::user()]);
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $rules = [
            'name'  => 'required|string|max:255',
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'bio'   => 'nullable|string|max:200',
        ];

        // Đổi email thì bắt buộc nhập mật khẩu hiện tại
        $emailChanged = Str::lower((string) $request->input('email')) !== Str::lower($user->email);

      if ($emailChanged) {
    // Chưa có mật khẩu (đăng nhập bằng Google): phải đặt mật khẩu trước
    if (!$user->hasPassword()) {
        return back()->withInput()->withErrors(
            ['email' => 'Hãy đặt mật khẩu trong mục "Đổi mật khẩu" trước khi đổi email.'],
            'profile'
        );
    }

    $rules['current_password'] = 'required|current_password';
}

        $data = $request->validateWithBag('profile', $rules, [
            'email.unique'                => 'Email này đã có người sử dụng.',
            'current_password.required'   => 'Hãy nhập mật khẩu hiện tại để đổi email.',
            'current_password.current_password' => 'Mật khẩu hiện tại không đúng.',
        ]);

        $user->update([
            'name'  => $data['name'],
            'email' => Str::lower($data['email']),
            'bio'   => $data['bio'] ?? null,
        ]);

        return back()->with('success', 'Đã cập nhật thông tin.');
    }

    public function updatePassword(Request $request)
{
    $user = Auth::user();

    $rules = ['password' => 'required|min:6|confirmed'];

    // Đã có mật khẩu thì phải nhập mật khẩu cũ; chưa có (Google) thì không cần
    if ($user->hasPassword()) {
        $rules['current_password'] = 'required|current_password';
        $rules['password']        .= '|different:current_password';
    }

    $data = $request->validateWithBag('password', $rules, [
        'current_password.current_password' => 'Mật khẩu hiện tại không đúng.',
        'password.different'                => 'Mật khẩu mới phải khác mật khẩu cũ.',
        'password.confirmed'                => 'Nhập lại mật khẩu mới chưa khớp.',
    ]);

    $user->update(['password' => Hash::make($data['password'])]);

    $request->session()->regenerate();

    return back()->with('success', 'Đã cập nhật mật khẩu.');
}
}