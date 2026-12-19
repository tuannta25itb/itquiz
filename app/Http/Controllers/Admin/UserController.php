<?php

namespace App\Http\Controllers\Admin;

use App\Support\Filters;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use App\Services\ImageStore;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AdjustmentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    const SORTS = [
        'latest' => 'created_at',
        'xp'     => 'xp',
        'level'  => 'level',
        'streak' => 'best_streak',
    ];

    public function index(Request $request)
{
    $kw     = Filters::text($request, 'q');
    $role   = Filters::choice($request, 'role', ['admin', 'user']);
    $status = Filters::choice($request, 'status', ['active', 'banned', 'hidden']);
    $sort   = Filters::choice($request, 'sort', array_keys(self::SORTS), 'latest');

    $users = User::withCount('attempts')
        ->when($kw !== '', function ($query) use ($kw) {
            $like = Filters::like($kw);
            $query->where(fn ($w) => $w->where('name', 'like', $like)->orWhere('email', 'like', $like));
        })
        ->when($role !== '', fn ($q) => $q->where('role', $role))
        ->when($status === 'active', fn ($q) => $q->where('is_banned', false))
        ->when($status === 'banned', fn ($q) => $q->where('is_banned', true))
        ->when($status === 'hidden', fn ($q) => $q->where('hidden_from_ranking', true))
        ->orderByDesc(self::SORTS[$sort])
        ->orderByDesc('id')
        ->paginate(10)
        ->withQueryString();

    return view('admin.users.index', compact('users', 'sort', 'role', 'status'));
}

    // Trang điều chỉnh điểm
    public function edit(User $user)
    {
        $adjustments = $user->adjustments()->with('admin')->latest()->take(20)->get();

        return view('admin.users.edit', compact('user', 'adjustments'));
    }

    public function setProgress(Request $request, User $user, AdjustmentService $service)
    {
        $data = $request->validate([
            'level'       => 'required|integer|between:1,999',
            'streak'      => 'required|integer|between:0,3650',
            'best_streak' => 'required|integer|gte:streak|max:3650',
            'reason'      => 'nullable|string|max:255',
        ], [
            'best_streak.gte' => 'Chuỗi kỷ lục phải lớn hơn hoặc bằng chuỗi hiện tại.',
        ]);

        $service->setProgress($user, Auth::user(), $data);

        return back()->with('success', "Đã cập nhật điểm của {$user->name}.");
    }

    public function addXp(Request $request, User $user, AdjustmentService $service)
    {
        $data = $request->validate([
            'amount' => 'required|integer|not_in:0|between:-100000,100000',
            'reason' => 'nullable|string|max:255',
        ]);

        $before = $user->xp;
        $service->addXp($user, Auth::user(), (int) $data['amount'], $data['reason'] ?? null);

        return back()->with('success', "XP của {$user->name}: {$before} → {$user->xp}.");
    }

    public function toggleRanking(User $user)
    {
        $user->hidden_from_ranking = !$user->hidden_from_ranking;
        $user->save();

        return back()->with(
            'success',
            $user->hidden_from_ranking ? 'Đã ẩn khỏi bảng xếp hạng.' : 'Đã hiện lại trên bảng xếp hạng.'
        );
    }

    public function toggleRole(User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Bạn không thể đổi quyền của chính mình.');
        }

        $user->role = $user->role === 'admin' ? 'user' : 'admin';
        $user->save();

        return back()->with('success', "Đã đổi quyền của {$user->name} thành {$user->role}.");
    }

    public function toggleBan(User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Bạn không thể khóa chính mình.');
        }

        $user->is_banned = !$user->is_banned;
        $user->save();

        return back()->with('success', $user->is_banned ? 'Đã khóa tài khoản.' : 'Đã mở khóa tài khoản.');
    }

    public function destroy(User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Bạn không thể xóa chính mình.');
        }
ImageStore::delete($user->avatar_path);   // xóa luôn file ảnh, tránh để rác
        $user->delete();

        return back()->with('success', 'Đã xóa người dùng.');
    }

    public function removeAvatar(User $user)
{
    ImageStore::delete($user->avatar_path);
    $user->update(['avatar_path' => null]);

    return back()->with('success', "Đã gỡ avatar của {$user->name}.");
}

public function updateInfo(Request $request, User $user)
{
    $data = $request->validateWithBag('info', [
        'name'     => 'required|string|max:255',
        'email'    => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
        'bio'      => 'nullable|string|max:200',
        'password' => 'nullable|string|min:6',
    ], [
        'email.unique' => 'Email này đã có người sử dụng.',
        'password.min' => 'Mật khẩu mới tối thiểu 6 ký tự.',
    ]);

    $user->name  = $data['name'];
    $user->email = strtolower($data['email']);
    $user->bio   = $data['bio'] ?? null;

    // Để trống thì giữ nguyên mật khẩu cũ
    if (!empty($data['password'])) {
        $user->password = Hash::make($data['password']);
    }

    $user->save();

    return back()->with('success', "Đã cập nhật thông tin của {$user->name}.");
}

}