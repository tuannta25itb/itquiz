<?php

namespace App\Http\Controllers;


use App\Models\Reward;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RewardController extends Controller
{
    public function index()
    {
        $user = Auth::user()->load('frame', 'background');

        $rewards = Reward::orderBy('sort_order')->get()->groupBy('type');

        return view('rewards', [
            'user'        => $user,
            'frames'      => $rewards->get('frame', collect()),
            'backgrounds' => $rewards->get('background', collect()),
        ]);
    }

    public function equip(Request $request)
    {
        $data = $request->validate([
            'type'      => 'required|in:frame,background',
            'reward_id' => 'nullable|integer',
        ]);

        $user   = Auth::user();
        $column = $data['type'] . '_id';   // frame_id hoặc background_id

        // Không có reward_id nghĩa là "bỏ trang bị"
        if (empty($data['reward_id'])) {
            $user->update([$column => null]);

            return back()->with('success', 'Đã bỏ trang bị.');
        }

        $reward = Reward::findOrFail($data['reward_id']);

        // Server kiểm tra lại: đúng loại VÀ đã mở khóa
        abort_unless($reward->type === $data['type'] && $reward->isUnlockedBy($user), 403);

        $user->update([$column => $reward->id]);

        return back()->with('success', "Đã trang bị {$reward->name}.");
    }
}