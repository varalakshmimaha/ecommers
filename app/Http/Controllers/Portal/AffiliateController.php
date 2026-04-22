<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Commission;
use App\Models\Referral;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AffiliateController extends Controller
{
    public function dashboard()
    {
        $user = auth()->user();
        $summary = $this->earningsSummary($user->id);

        $referralLink = url('/?ref=' . $user->referral_code);
        $referralsCount = Referral::where('referrer_user_id', $user->id)->count();
        $ordersCount = Commission::where('beneficiary_user_id', $user->id)->distinct('order_id')->count('order_id');

        $recent = Commission::where('beneficiary_user_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        return view('portal.affiliate.dashboard', compact('user', 'summary', 'referralLink', 'referralsCount', 'ordersCount', 'recent'));
    }

    public function earnings()
    {
        $user = auth()->user();
        $commissions = Commission::where('beneficiary_user_id', $user->id)
            ->latest()
            ->paginate(25);
        $summary = $this->earningsSummary($user->id);

        return view('portal.affiliate.earnings', compact('commissions', 'summary'));
    }

    public function referrals()
    {
        $user = auth()->user();
        $referrals = Referral::where('referrer_user_id', $user->id)
            ->with('referred')
            ->latest()
            ->paginate(25);

        return view('portal.affiliate.referrals', compact('referrals'));
    }

    public function customersIndex()
    {
        $user = auth()->user();

        $referrals = Referral::where('referrer_user_id', $user->id)
            ->with('referred:id,name,mobile,email,created_at')
            ->latest()
            ->paginate(20);

        return view('portal.affiliate.customers-index', compact('user', 'referrals'));
    }

    public function customersStore(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'name'   => ['required', 'string', 'max:120'],
            'mobile' => ['required', 'regex:/^[0-9]{10}$/'],
            'email'  => ['nullable', 'email', 'max:190'],
        ], [
            'mobile.regex' => 'Mobile must be exactly 10 digits.',
        ]);

        $referral = DB::transaction(function () use ($user, $data) {
            $customer = User::where('mobile', $data['mobile'])->first();

            if ($customer && in_array($customer->role, [User::ROLE_MANAGER, User::ROLE_RM, User::ROLE_AFFILIATE, User::ROLE_ADMIN], true)) {
                throw new \RuntimeException('This mobile belongs to a partner account and cannot be added as a customer.');
            }

            if (!$customer) {
                $customer = User::create([
                    'name'     => $data['name'],
                    'mobile'   => $data['mobile'],
                    'email'    => $data['email'] ?? null,
                    'password' => Hash::make(Str::random(32)),
                    'role'     => User::ROLE_CUSTOMER,
                ]);
            } else {
                $patch = [];
                if (empty($customer->name) && !empty($data['name']))    $patch['name']  = $data['name'];
                if (empty($customer->email) && !empty($data['email'])) $patch['email'] = $data['email'];
                if ($patch) $customer->update($patch);
            }

            $existing = Referral::where('referred_user_id', $customer->id)->first();
            if ($existing) {
                return $existing;
            }

            return Referral::create([
                'referrer_user_id' => $user->id,
                'referred_user_id' => $customer->id,
                'referral_code'    => $this->generateCustomerCode($user),
                'source'           => Referral::SOURCE_MANUAL,
            ]);
        });

        return redirect()
            ->route('affiliate.customers.index')
            ->with('success', 'Customer added. Referral code: ' . $referral->referral_code);
    }

    private function generateCustomerCode(User $affiliate): string
    {
        $base = strtoupper(preg_replace('/[^A-Z]/i', '', explode(' ', trim($affiliate->name))[0] ?? 'REF'));
        $base = substr($base, 0, 8) ?: 'REF';

        for ($i = 0; $i < 6; $i++) {
            $code = $base . random_int(1000, 9999);
            if (!Referral::where('referral_code', $code)->exists() && !User::where('referral_code', $code)->exists()) {
                return $code;
            }
        }

        return $base . strtoupper(Str::random(5));
    }

    private function earningsSummary(int $userId): array
    {
        $rows = Commission::where('beneficiary_user_id', $userId)
            ->selectRaw('status, SUM(amount) as total, COUNT(*) as cnt')
            ->groupBy('status')
            ->get()
            ->keyBy('status');

        return [
            'pending'  => (float) ($rows['pending']->total  ?? 0),
            'approved' => (float) ($rows['approved']->total ?? 0),
            'paid'     => (float) ($rows['paid']->total     ?? 0),
            'reversed' => (float) ($rows['reversed']->total ?? 0),
            'lifetime' => (float) ($rows->whereNotIn('status', ['reversed'])->sum('total')),
        ];
    }
}
