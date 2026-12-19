<?php

namespace App\Http\Controllers;

use App\Services\ImageStore;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AvatarController extends Controller
{
    public function update(Request $request)
    {
        $request->validate([
            'avatar' => 'required|file|mimes:jpg,jpeg,png,webp|max:2048|dimensions:min_width=64,min_height=64,max_width=4000,max_height=4000',
        ], [
            'avatar.required'   => 'Hãy chọn một ảnh.',
            'avatar.mimes'      => 'Chỉ nhận ảnh JPG, PNG hoặc WebP.',
            'avatar.max'        => 'Ảnh tối đa 2 MB.',
            'avatar.dimensions' => 'Ảnh phải từ 64x64 đến 4000x4000 pixel.',
            'avatar.uploaded'   => 'Tải ảnh lên thất bại, hãy thử ảnh nhỏ hơn.',
        ]);

        $user = Auth::user();
        $old  = $user->avatar_path;

        // Lưu ảnh mới và cập nhật database TRƯỚC, xóa ảnh cũ SAU
        $user->update([
            'avatar_path' => ImageStore::save($request->file('avatar'), 'avatars'),
        ]);

        ImageStore::delete($old);

        return back()->with('success', 'Đã đổi avatar.');
    }

    public function destroy()
    {
        $user = Auth::user();

        ImageStore::delete($user->avatar_path);
        $user->update(['avatar_path' => null]);

        return back()->with('success', 'Đã xóa avatar, quay về chữ cái đầu.');
    }
}