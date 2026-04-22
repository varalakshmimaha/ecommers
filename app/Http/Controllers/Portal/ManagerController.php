<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\AffiliateProfile;
use App\Models\Commission;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ManagerController extends Controller
{
    private const BANK_FIELDS = ['bank_name', 'account_holder', 'account_number', 'ifsc', 'upi_id', 'pan_number'];

    public function dashboard()
    {
        $manager = auth()->user();
        $rms = $manager->children()->where('role', User::ROLE_RM)->withCount('children')->get();

        $affiliateIds = User::where('role', User::ROLE_AFFILIATE)
            ->whereIn('parent_id', $rms->pluck('id'))
            ->pluck('id');

        $teamUserIds = $rms->pluck('id')->merge($affiliateIds);

        $summary = $this->earningsSummary($manager->id);
        $teamEarnings = Commission::whereIn('beneficiary_user_id', $teamUserIds)
            ->where('status', '!=', Commission::STATUS_REVERSED)
            ->sum('amount');

        return view('portal.manager.dashboard', [
            'manager'       => $manager,
            'rms'           => $rms,
            'affiliateCount' => $affiliateIds->count(),
            'summary'       => $summary,
            'teamEarnings'  => $teamEarnings,
        ]);
    }

    public function rmsIndex()
    {
        $manager = auth()->user();
        $rms = $manager->children()
            ->where('role', User::ROLE_RM)
            ->with('affiliateProfile')
            ->withCount('children')
            ->latest()
            ->paginate(15);

        return view('portal.manager.rms-index', compact('rms'));
    }

    public function rmsCreate()
    {
        return view('portal.manager.rms-create');
    }

    public function rmsStore(Request $request)
    {
        $data = $this->validateRm($request);
        $manager = auth()->user();

        DB::transaction(function () use ($data, $manager) {
            $rm = User::create([
                'name'             => $data['name'],
                'mobile'           => $data['mobile'],
                'email'            => $data['email'],
                'password'         => Hash::make($data['password']),
                'role'             => User::ROLE_RM,
                'parent_id'        => $manager->id,
                'is_verified'      => true,
                'affiliate_status' => User::AFFILIATE_STATUS_NONE,
            ]);
            $this->syncBankProfile($rm, $data);
        });

        return redirect()->route('manager.rms.index')->with('success', 'RM created.');
    }

    public function rmsEdit(User $rm)
    {
        $this->assertOwnsRm($rm);
        $rm->load('affiliateProfile');
        return view('portal.manager.rms-edit', compact('rm'));
    }

    public function rmsUpdate(Request $request, User $rm)
    {
        $this->assertOwnsRm($rm);
        $data = $this->validateRm($request, $rm->id);

        DB::transaction(function () use ($rm, $data) {
            $payload = [
                'name'   => $data['name'],
                'mobile' => $data['mobile'],
                'email'  => $data['email'],
            ];
            if (!empty($data['password'])) {
                $payload['password'] = Hash::make($data['password']);
            }
            $rm->update($payload);
            $this->syncBankProfile($rm, $data);
        });

        return redirect()->route('manager.rms.index')->with('success', 'RM updated.');
    }

    public function team()
    {
        $manager = auth()->user();
        $rms = $manager->children()
            ->where('role', User::ROLE_RM)
            ->with(['children' => fn ($q) => $q->where('role', User::ROLE_AFFILIATE)->with('affiliateProfile')])
            ->orderBy('name')
            ->get();

        return view('portal.manager.team', compact('rms'));
    }

    public function earnings()
    {
        $manager = auth()->user();
        $commissions = Commission::where('beneficiary_user_id', $manager->id)
            ->with('order')
            ->latest()
            ->paginate(25);

        $summary = $this->earningsSummary($manager->id);

        return view('portal.manager.earnings', compact('commissions', 'summary'));
    }

    private function assertOwnsRm(User $rm): void
    {
        abort_unless($rm->role === User::ROLE_RM && $rm->parent_id === auth()->id(), 403);
    }

    private function validateRm(Request $request, ?int $ignoreId = null): array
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
