<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\AffiliateProfile;
use App\Models\Commission;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class RmController extends Controller
{
    private const BANK_FIELDS = ['bank_name', 'account_holder', 'account_number', 'ifsc', 'upi_id', 'pan_number'];

    public function dashboard()
    {
        $rm = auth()->user();
        $affiliates = $rm->children()->where('role', User::ROLE_AFFILIATE)->get();
        $summary = $this->earningsSummary($rm->id);

        $teamEarnings = Commission::whereIn('beneficiary_user_id', $affiliates->pluck('id'))
            ->where('status', '!=', Commission::STATUS_REVERSED)
            ->sum('amount');

        return view('portal.rm.dashboard', [
            'rm'           => $rm,
            'affiliates'   => $affiliates,
            'summary'      => $summary,
            'teamEarnings' => $teamEarnings,
        ]);
    }

    public function affiliatesIndex()
    {
        $rm = auth()->user();
        $affiliates = $rm->children()
            ->where('role', User::ROLE_AFFILIATE)
            ->with('affiliateProfile')
            ->latest()
            ->paginate(15);

        return view('portal.rm.affiliates-index', compact('affiliates'));
    }

    public function affiliatesCreate()
    {
        return view('portal.rm.affiliates-create');
    }

    public function affiliatesStore(Request $request)
    {
        $data = $this->validateAffiliate($request);
        $rm = auth()->user();

        DB::transaction(function () use ($data, $rm) {
            $agt = User::create([
                'name'             => $data['name'],
                'mobile'           => $data['mobile'],
                'email'            => $data['email'],
                'password'         => Hash::make($data['password']),
                'role'             => User::ROLE_AFFILIATE,
                'parent_id'        => $rm->id,
                'referral_code'    => $this->generateUniqueReferralCode(),
                'is_verified'      => true,
                'affiliate_status' => User::AFFILIATE_STATUS_APPROVED,
                'approved_at'      => now(),
            ]);
            $this->syncBankProfile($agt, $data);
        });

        return redirect()->route('rm.affiliates.index')->with('success', 'Affiliate created and activated.');
    }

    public function affiliatesEdit(User $affiliate)
    {
        $this->assertOwnsAffiliate($affiliate);
        $affiliate->load('affiliateProfile');
        return view('portal.rm.affiliates-edit', compact('affiliate'));
    }

    public function affiliatesUpdate(Request $request, User $affiliate)
    {
        $this->assertOwnsAffiliate($affiliate);
        $data = $this->validateAffiliate($request, $affiliate->id);

        DB::transaction(function () use ($affiliate, $data) {
            $payload = [
                'name'   => $data['name'],
                'mobile' => $data['mobile'],
                'email'  => $data['email'],
            ];
            if (!empty($data['password'])) {
                $payload['password'] = Hash::make($data['password']);
            }
            $affiliate->update($payload);
            $this->syncBankProfile($affiliate, $data);
        });

        return redirect()->route('rm.affiliates.index')->with('success', 'Affiliate updated.');
    }

    public function earnings()
    {
        $rm = auth()->user();
        $commissions = Commission::where('beneficiary_user_id', $rm->id)
            ->latest()
            ->paginate(25);
        $summary = $this->earningsSummary($rm->id);

        return view('portal.rm.earnings', compact('commissions', 'summary'));
    }

    private function assertOwnsAffiliate(User $agt): void
    {
        abort_unless($agt->role === User::ROLE_AFFILIATE && $agt->parent_id === auth()->id(), 403);
    }

    private function validateAffiliate(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'name'           => ['required', 'string', 'max:100'],
            'mobile'         => ['required', 'string', 'regex:/^[0-9]{10}$/', Rule::unique('users', 'mobile')->ignore($ignoreId)],
            'email'          => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($ignoreId)],
            'password'       => [$ignoreId ? 'nullable' : 'required', 'string', 'min:6', 'confirmed'],
            'bank_name'      => ['nullable', 'string', 'max:100'],
            'account_holder' => ['nullable', 'string', 'max:100'],
            'account_number' => ['nullable', 'string', 'max:40'],
            'ifsc'           => ['nullable', 'string', 'max:20'],
            'upi_id'         => ['nullable', 'string', 'max:80'],
            'pan_number'     => ['nullable', 'string', 'max:20'],
        ]);
    }

    private function syncBankProfile(User $user, array $data): void
    {
        $profile = array_intersect_key($data, array_flip(self::BANK_FIELDS));
        if (isset($profile['pan_number'])) {
            $profile['pan_number'] = strtoupper($profile['pan_number']);
        }
        AffiliateProfile::updateOrCreate(['user_id' => $user->id], $profile);
    }

    private function generateUniqueReferralCode(): string
    {
        do {
            $code = 'AGT' . strtoupper(Str::random(6));
        } while (User::where('referral_code', $code)->exists());
        return $code;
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
