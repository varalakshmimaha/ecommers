<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Commission;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AffiliateController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->get('status', 'pending');

        $query = User::query()
            ->with(['affiliateProfile', 'parent'])
            ->whereIn('affiliate_status', [
                User::AFFILIATE_STATUS_PENDING,
                User::AFFILIATE_STATUS_APPROVED,
                User::AFFILIATE_STATUS_REJECTED,
            ])
            ->when($status !== 'all', fn($q) => $q->where('affiliate_status', $status));

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                  ->orWhere('email', 'like', "%{$s}%")
                  ->orWhere('mobile', 'like', "%{$s}%")
                  ->orWhere('referral_code', 'like', "%{$s}%");
            });
        }

        $affiliates = $query->latest('id')->paginate(15)->withQueryString();

        $earnings = $this->earningsMap($affiliates->pluck('id'));

        $counts = [
            'pending'  => User::where('affiliate_status', User::AFFILIATE_STATUS_PENDING)->count(),
            'approved' => User::where('affiliate_status', User::AFFILIATE_STATUS_APPROVED)->count(),
            'rejected' => User::where('affiliate_status', User::AFFILIATE_STATUS_REJECTED)->count(),
        ];

        return view('admin.users.affiliates.index', compact('affiliates', 'status', 'counts', 'earnings'));
    }

    public function show(User $affiliate)
    {
        abort_unless(in_array($affiliate->affiliate_status, [
            User::AFFILIATE_STATUS_PENDING,
            User::AFFILIATE_STATUS_APPROVED,
            User::AFFILIATE_STATUS_REJECTED,
        ]), 404);

        $affiliate->load(['affiliateProfile', 'parent']);
        $rms = User::role(User::ROLE_RM)->with('parent')->orderBy('name')->get();

        $earnings = $this->earningsMap(collect([$affiliate->id]))->get($affiliate->id, collect());

        $referredBy  = \App\Models\Referral::where('referred_user_id', $affiliate->id)
                            ->with('referrer.parent.parent')
                            ->first();
        $autoRm      = $referredBy?->referrer?->parent;
        $autoManager = $autoRm?->parent;

        return view('admin.users.affiliates.show', compact('affiliate', 'rms', 'earnings', 'referredBy', 'autoRm', 'autoManager'));
    }

    protected function earningsMap($userIds)
    {
        if ($userIds->isEmpty()) {
            return collect();
        }
        return Commission::whereIn('beneficiary_user_id', $userIds)
            ->selectRaw('beneficiary_user_id, status, SUM(amount) as total, COUNT(*) as cnt')
            ->groupBy('beneficiary_user_id', 'status')
            ->get()
            ->groupBy('beneficiary_user_id');
    }

    public function approve(Request $request, User $affiliate)
    {
        if ($affiliate->affiliate_status !== User::AFFILIATE_STATUS_PENDING) {
            return redirect()
                ->route('admin.affiliates.show', $affiliate)
                ->with('error', 'This application is already '.$affiliate->affiliate_status.' and cannot be approved again.');
        }

        $data = $request->validate([
            'parent_id' => ['nullable', 'exists:users,id'],
        ]);

        // Auto-detect RM from referral chain if applicant was referred by an affiliate
        $referredBy = \App\Models\Referral::where('referred_user_id', $affiliate->id)
                        ->with('referrer.parent')
                        ->first();
        $rm = $referredBy?->referrer?->parent && $referredBy->referrer->parent->isRm()
            ? $referredBy->referrer->parent
            : null;

        // Manual override from form
        if (!empty($data['parent_id'])) {
            $rm = User::find($data['parent_id']);
            if (!$rm || $rm->role !== User::ROLE_RM) {
                return back()->withErrors(['parent_id' => 'Selected user is not an RM.']);
            }
        }

        DB::transaction(function () use ($affiliate, $rm) {
            $affiliate->update([
                'role'             => User::ROLE_AFFILIATE,
                'parent_id'        => $rm?->id,
                'referral_code'    => $this->generateUniqueReferralCode(),
                'affiliate_status' => User::AFFILIATE_STATUS_APPROVED,
                'approved_at'      => now(),
            ]);
        });

        return redirect()
            ->route('admin.affiliates.show', $affiliate)
            ->with('success', "Approved. Referral code: {$affiliate->fresh()->referral_code}");
    }

    public function reject(Request $request, User $affiliate)
    {
        if ($affiliate->affiliate_status !== User::AFFILIATE_STATUS_PENDING) {
            return redirect()
                ->route('admin.affiliates.show', $affiliate)
                ->with('error', 'This application is already '.$affiliate->affiliate_status.' and cannot be rejected.');
        }

        $data = $request->validate([
            'reason' => ['required', 'string', 'max:500'],
        ]);

        DB::transaction(function () use ($affiliate, $data) {
            $affiliate->update([
                'affiliate_status' => User::AFFILIATE_STATUS_REJECTED,
            ]);
            if ($affiliate->affiliateProfile) {
                $affiliate->affiliateProfile->update(['rejection_reason' => $data['reason']]);
            }
        });

        return redirect()
            ->route('admin.affiliates.index', ['status' => 'rejected'])
            ->with('success', 'Application rejected.');
    }

    public function toggleKyc(User $affiliate)
    {
        abort_unless($affiliate->affiliateProfile, 404);
        $affiliate->affiliateProfile->update([
            'kyc_verified' => !$affiliate->affiliateProfile->kyc_verified,
        ]);
        return back()->with('success', 'KYC status updated.');
    }

    protected function generateUniqueReferralCode(): string
    {
        do {
            $code = 'AGT' . strtoupper(Str::random(6));
        } while (User::where('referral_code', $code)->exists());

        return $code;
    }
}
