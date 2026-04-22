<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AffiliateProfile;
use App\Models\Commission;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class RmController extends Controller
{
    private const BANK_FIELDS = ['bank_name', 'account_holder', 'account_number', 'ifsc', 'upi_id', 'pan_number'];

    public function index(Request $request)
    {
        $query = User::role(User::ROLE_RM)->with(['parent', 'affiliateProfile'])->withCount('children');

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                  ->orWhere('email', 'like', "%{$s}%")
                  ->orWhere('mobile', 'like', "%{$s}%");
            });
        }

        if ($request->filled('manager_id')) {
            $query->where('parent_id', $request->manager_id);
        }

        $rms = $query->latest()->paginate(15)->withQueryString();
        $managers = User::role(User::ROLE_MANAGER)->orderBy('name')->get();

        $earnings = $rms->isEmpty() ? collect() : Commission::whereIn('beneficiary_user_id', $rms->pluck('id'))
            ->selectRaw('beneficiary_user_id, status, SUM(amount) as total')
            ->groupBy('beneficiary_user_id', 'status')
            ->get()
            ->groupBy('beneficiary_user_id');

        return view('admin.users.rms.index', compact('rms', 'managers', 'earnings'));
    }

    public function create()
    {
        $managers = User::role(User::ROLE_MANAGER)->orderBy('name')->get();

        if ($managers->isEmpty()) {
            return redirect()
                ->route('admin.managers.create')
                ->with('error', 'Create at least one Manager before adding RMs.');
        }

        return view('admin.users.rms.create', compact('managers'));
    }

    public function store(Request $request)
    {
        $data = $this->validatePayload($request);

        $manager = User::find($data['parent_id']);
        if (!$manager || $manager->role !== User::ROLE_MANAGER) {
            return back()->withInput()->withErrors(['parent_id' => 'Selected user is not a Manager.']);
        }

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

        return redirect()
            ->route('admin.rms.index')
            ->with('success', 'Relationship Manager created.');
    }

    public function show(User $rm)
    {
        abort_unless($rm->role === User::ROLE_RM, 404);

        $rm->load([
            'parent',
            'affiliateProfile',
            'children' => fn($q) => $q->where('role', User::ROLE_AFFILIATE)->with('affiliateProfile'),
        ]);

        $earnings = Commission::where('beneficiary_user_id', $rm->id)
            ->selectRaw('status, SUM(amount) as total, COUNT(*) as cnt')
            ->groupBy('status')
            ->get()
            ->keyBy('status');

        $affiliateEarnings = $rm->children->isEmpty() ? collect() : Commission::whereIn('beneficiary_user_id', $rm->children->pluck('id'))
            ->selectRaw('beneficiary_user_id, status, SUM(amount) as total')
            ->groupBy('beneficiary_user_id', 'status')
            ->get()
            ->groupBy('beneficiary_user_id');

        return view('admin.users.rms.show', compact('rm', 'earnings', 'affiliateEarnings'));
    }

    public function edit(User $rm)
    {
        abort_unless($rm->role === User::ROLE_RM, 404);
        $rm->load('affiliateProfile');
        $managers = User::role(User::ROLE_MANAGER)->orderBy('name')->get();
        return view('admin.users.rms.edit', compact('rm', 'managers'));
    }

    public function update(Request $request, User $rm)
    {
        abort_unless($rm->role === User::ROLE_RM, 404);

        $data = $this->validatePayload($request, $rm->id);

        $manager = User::find($data['parent_id']);
        if (!$manager || $manager->role !== User::ROLE_MANAGER) {
            return back()->withInput()->withErrors(['parent_id' => 'Selected user is not a Manager.']);
        }

        DB::transaction(function () use ($rm, $manager, $data) {
            $payload = [
                'name'      => $data['name'],
                'mobile'    => $data['mobile'],
                'email'     => $data['email'],
                'parent_id' => $manager->id,
            ];
            if (!empty($data['password'])) {
                $payload['password'] = Hash::make($data['password']);
            }
            $rm->update($payload);

            $this->syncBankProfile($rm, $data);
        });

        return redirect()->route('admin.rms.index')->with('success', 'RM updated.');
    }

    public function destroy(User $rm)
    {
        abort_unless($rm->role === User::ROLE_RM, 404);

        if ($rm->children()->exists()) {
            return back()->with('error', 'Cannot delete — RM has affiliates assigned. Reassign them first.');
        }

        $rm->delete();
        return redirect()->route('admin.rms.index')->with('success', 'RM deleted.');
    }

    private function validatePayload(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'name'           => ['required', 'string', 'max:100'],
            'mobile'         => ['required', 'string', 'regex:/^[0-9]{10}$/', Rule::unique('users', 'mobile')->ignore($ignoreId)],
            'email'          => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($ignoreId)],
            'password'       => [$ignoreId ? 'nullable' : 'required', 'string', 'min:6', 'confirmed'],
            'parent_id'      => ['required', 'exists:users,id'],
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
}
