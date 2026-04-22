<?php

namespace App\Services;

use App\Models\Commission;
use App\Models\CommissionSetting;
use App\Models\Order;
use App\Models\Referral;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CommissionService
{
    /**
     * Record commission ledger rows for an order, based on the buyer's referral chain.
     * Safe to call multiple times — will not duplicate for the same order.
     */
    public function recordForOrder(Order $order): void
    {
        if (Commission::where('order_id', $order->id)->exists()) {
            return;
        }

        $customer = $order->user ?: User::find($order->user_id);
        if (!$customer) {
            return;
        }

        $referral = Referral::where('referred_user_id', $customer->id)
            ->latest('id')
            ->first();
        if (!$referral) {
            return;
        }

        $affiliate = User::find($referral->referrer_user_id);
        if (!$affiliate || !$affiliate->isApprovedAffiliate()) {
            return;
        }

        $rm      = $affiliate->parent;
        $manager = $rm?->parent;

        $base  = (float) $order->subtotal;
        $rates = CommissionSetting::rates();

        DB::transaction(function () use ($order, $base, $rates, $affiliate, $rm, $manager) {
            if (isset($rates[Commission::ROLE_AFFILIATE])) {
                $this->writeLedger($order, $affiliate, Commission::ROLE_AFFILIATE, $base, (float) $rates[Commission::ROLE_AFFILIATE]);
            }
            if ($rm && $rm->isRm() && isset($rates[Commission::ROLE_RM])) {
                $this->writeLedger($order, $rm, Commission::ROLE_RM, $base, (float) $rates[Commission::ROLE_RM]);
            }
            if ($manager && $manager->isManager() && isset($rates[Commission::ROLE_MANAGER])) {
                $this->writeLedger($order, $manager, Commission::ROLE_MANAGER, $base, (float) $rates[Commission::ROLE_MANAGER]);
            }
        });
    }

    protected function writeLedger(Order $order, User $user, string $role, float $base, float $pct): Commission
    {
        return Commission::create([
            'order_id'            => $order->id,
            'beneficiary_user_id' => $user->id,
            'beneficiary_role'    => $role,
            'base_amount'         => $base,
            'percentage'          => $pct,
            'amount'              => round($base * $pct / 100, 2),
            'status'              => Commission::STATUS_PENDING,
        ]);
    }

    /**
     * Reverse all commissions for an order (e.g. on cancel/refund).
     */
    public function reverseForOrder(Order $order, ?string $note = null): int
    {
        return Commission::where('order_id', $order->id)
            ->whereIn('status', [Commission::STATUS_PENDING, Commission::STATUS_APPROVED])
            ->update([
                'status' => Commission::STATUS_REVERSED,
                'notes'  => $note,
            ]);
    }

    /**
     * Move a set of pending commissions to approved (manual admin action).
     */
    public function approve(array $commissionIds, ?int $adminUserId = null): int
    {
        return Commission::whereIn('id', $commissionIds)
            ->where('status', Commission::STATUS_PENDING)
            ->update(['status' => Commission::STATUS_APPROVED]);
    }

    public function summaryFor(User $user): array
    {
        $rows = Commission::where('beneficiary_user_id', $user->id)
            ->selectRaw('status, SUM(amount) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        return [
            'pending'  => (float) ($rows[Commission::STATUS_PENDING]  ?? 0),
            'approved' => (float) ($rows[Commission::STATUS_APPROVED] ?? 0),
            'paid'     => (float) ($rows[Commission::STATUS_PAID]     ?? 0),
            'reversed' => (float) ($rows[Commission::STATUS_REVERSED] ?? 0),
            'lifetime' => array_sum(array_map('floatval', $rows)),
        ];
    }
}
