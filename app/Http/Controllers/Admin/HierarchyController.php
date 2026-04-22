<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Commission;
use App\Models\Referral;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class HierarchyController extends Controller
{
    public function index()
    {
        $managers = User::role(User::ROLE_MANAGER)
            ->with([
                'children' => function ($q) {
                    $q->where('role', User::ROLE_RM)
                      ->with(['children' => function ($qq) {
                          $qq->where('role', User::ROLE_AFFILIATE)
                             ->with('affiliateProfile');
                      }]);
                },
                'affiliateProfile',
            ])
            ->orderBy('name')
            ->get();

        $earnings = Commission::query()
            ->select('beneficiary_user_id', 'status', DB::raw('SUM(amount) as total'))
            ->groupBy('beneficiary_user_id', 'status')
            ->get()
            ->groupBy('beneficiary_user_id');

        $counts = [
            'managers'   => $managers->count(),
            'rms'        => $managers->sum(fn ($m) => $m->children->count()),
            'affiliates' => $managers->sum(fn ($m) => $m->children->sum(fn ($rm) => $rm->children->count())),
        ];

        $roleTotals = Commission::query()
            ->selectRaw("beneficiary_role, SUM(CASE WHEN status != 'reversed' THEN amount ELSE 0 END) as lifetime, SUM(CASE WHEN status = 'pending' THEN amount ELSE 0 END) as pending, SUM(CASE WHEN status = 'paid' THEN amount ELSE 0 END) as paid, COUNT(DISTINCT order_id) as orders")
            ->groupBy('beneficiary_role')
            ->get()
            ->keyBy('beneficiary_role');

        $endUserStats = [
            'count'      => \App\Models\Referral::distinct('referred_user_id')->count('referred_user_id'),
            'order_vol'  => (float) Commission::where('beneficiary_role', Commission::ROLE_AFFILIATE)
                                ->whereIn('status', ['pending', 'approved', 'paid'])
                                ->sum('base_amount'),
            'orders'     => (int) Commission::where('beneficiary_role', Commission::ROLE_AFFILIATE)
                                ->distinct('order_id')
                                ->count('order_id'),
        ];

        return view('admin.users.hierarchy', compact('managers', 'earnings', 'counts', 'roleTotals', 'endUserStats'));
    }

    public function show(User $user)
    {
        abort_unless(in_array($user->role, [User::ROLE_MANAGER, User::ROLE_RM, User::ROLE_AFFILIATE]), 404);

        $user->load(['parent', 'affiliateProfile', 'children.affiliateProfile', 'children.children.affiliateProfile']);

        $earnings = Commission::query()
            ->where('beneficiary_user_id', $user->id)
            ->select('status', DB::raw('SUM(amount) as total'), DB::raw('COUNT(*) as cnt'))
            ->groupBy('status')
            ->get()
            ->keyBy('status');

        $referredCustomers = $user->role === User::ROLE_AFFILIATE
            ? Referral::where('referrer_user_id', $user->id)
                ->with('referred:id,name,mobile,email,created_at')
                ->latest()
                ->get()
            : collect();

        return view('admin.users.hierarchy-show', compact('user', 'earnings', 'referredCustomers'));
    }
}
