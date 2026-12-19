<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminAdjustment;
use App\Models\User;
use App\Services\AdjustmentService;
use App\Support\Filters;
use Illuminate\Http\Request;

class AdjustmentController extends Controller
{
    public function index(Request $request)
    {
        $kw      = Filters::text($request, 'q');
        $field   = Filters::choice($request, 'field', AdjustmentService::FIELDS);
        $adminId = Filters::id($request, 'admin');
        $from    = Filters::date($request, 'from');
        $to      = Filters::date($request, 'to');

        $items = AdminAdjustment::with('user', 'admin')
            ->when($kw !== '', function ($q) use ($kw) {
                $like = Filters::like($kw);
                $q->whereHas('user', fn ($u) => $u->where(
                    fn ($w) => $w->where('name', 'like', $like)->orWhere('email', 'like', $like)
                ));
            })
            ->when($field !== '', fn ($q) => $q->where('field', $field))
            ->when($adminId, fn ($q, $id) => $q->where('admin_id', $id))
            ->when($from, fn ($q, $d) => $q->whereDate('created_at', '>=', $d))
            ->when($to, fn ($q, $d) => $q->whereDate('created_at', '<=', $d))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $admins = User::where('role', 'admin')->orderBy('name')->get(['id', 'name']);

        return view('admin.adjustments.index', compact('items', 'admins', 'field', 'adminId', 'from', 'to'));
    }
}