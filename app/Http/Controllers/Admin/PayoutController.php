<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AffiliateProfile;
use App\Models\Commission;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PayoutController extends Controller
{
    public function index(Request $request)
    {
        $statusFilter = $request->get('status', 'approved');

        $rows = Commission::whereIn('status', ['pending', 'approved'])
            ->when($statusFilter !== 'all', fn($q) => $q->where('status', $statusFilter))
            ->with(['beneficiary.affiliateProfile'])
            ->selectRaw('beneficiary_user_id, beneficiary_role, status, SUM(amount) as total, COUNT(*) as cnt')
            ->groupBy('beneficiary_user_id', 'beneficiary_role', 'status')
            ->orderByDesc('total')
            ->get();

        // Group by user
        $grouped = $rows->groupBy('beneficiary_user_id')->map(function ($entries, $userId) {
            $user    = $entries->first()->beneficiary;
            $profile = $user?->affiliateProfile;
            $pending  = $entries->where('status', 'pending')->first();
            $approved = $entries->where('status', 'approved')->first();
            return [
                'user'         => $user,
                'profile'      => $profile,
                'role'         => $entries->first()->beneficiary_role,
                'pending_amt'  => (float) ($pending->total  ?? 0),
                'pending_cnt'  => (int)   ($pending->cnt    ?? 0),
                'approved_amt' => (float) ($approved->total ?? 0),
                'approved_cnt' => (int)   ($approved->cnt   ?? 0),
            ];
        })->values();

        $totals = [
            'pending'  => Commission::where('status', 'pending')->sum('amount'),
            'approved' => Commission::where('status', 'approved')->sum('amount'),
        ];

        return view('admin.payouts.index', compact('grouped', 'statusFilter', 'totals'));
    }

    public function approve(Request $request, User $user)
    {
        $updated = Commission::where('beneficiary_user_id', $user->id)
            ->where('status', Commission::STATUS_PENDING)
            ->update(['status' => Commission::STATUS_APPROVED]);

        return back()->with('success', "{$updated} commission(s) approved for {$user->name}.");
    }

    public function markPaid(Request $request, User $user)
    {
        $data = $request->validate([
            'payout_ref' => ['required', 'string', 'max:100'],
            'notes'      => ['nullable', 'string', 'max:255'],
        ]);

        $updated = Commission::where('beneficiary_user_id', $user->id)
            ->where('status', Commission::STATUS_APPROVED)
            ->update([
                'status'     => Commission::STATUS_PAID,
                'paid_at'    => now(),
                'payout_ref' => $data['payout_ref'],
                'notes'      => $data['notes'] ?? null,
            ]);

        return back()->with('success', "Marked {$updated} commission(s) as paid for {$user->name}. Ref: {$data['payout_ref']}");
    }
}
