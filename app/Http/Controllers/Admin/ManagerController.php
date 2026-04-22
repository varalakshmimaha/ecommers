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

class ManagerController extends Controller
{
    private const BANK_FIELDS = ['bank_name', 'account_holder', 'account_number', 'ifsc', 'upi_id', 'pan_number'];

    public function index(Request $request)
    {
        $query = User::role(User::ROLE_MANAGER)->with('affiliateProfile')->withCount('children');

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                  ->orWhere('email', 'like', "%{$s}%")
                  ->orWhere('mobile', 'like', "%{$s}%");
            });
        }

        $managers = $query->latest()->paginate(15)->withQueryString();

        $earnings = $managers->isEmpty() ? collect() : Commission::whereIn('beneficiary_user_id', $managers->pluck('id'))
            ->selectRaw('beneficiary_user_id, status, SUM(amount) as total')
            ->groupBy('beneficiary_user_id', 'status')
            ->get()
            ->groupBy('beneficiary_user_id');

        return view('admin.users.managers.index', compact('managers', 'earnings'));
    }

    public function create()
    {
        return view('admin.users.managers.create');
    }

    public function store(Request $request)
    {
        $data = $this->validatePayload($request);

        DB::transaction(function () use ($data) {
            $manager = User::create([
                'name'             => $data['name'],
                'mobile'           => $data['mobile'],
                'email'            => $data['email'],
                'password'         => Hash::make($data['password']),
                'role'             => User::ROLE_MANAGER,
                'parent_id'        => auth()->id(),
                'is_verified'      => true,
                'affiliate_status' => User::AFFILIATE_STATUS_NONE,
            ]);

            $this->syncBankProfile($manager, $data);
        });

        return redirect()
            ->route('admin.managers.index')
            ->with('success', 'Manager created successfully.');
    }

    public function edit(User $manager)
    {
        abort_unless($manager->role === User::ROLE_MANAGER, 404);
        $manager->load('affiliateProfile');
        return view('admin.users.managers.edit', compact('manager'));
    }

    public function update(Request $request, User $manager)
    {
        abort_unless($manager->role === User::ROLE_MANAGER, 404);

        $data = $this->validatePayload($request, $manager->id);

        DB::transaction(function () use ($manager, $data) {
            $payload = [
                'name'   => $data['name'],
                'mobile' => $data['mobile'],
                'email'  => $data['email'],
            ];
            if (!empty($data['password'])) {
                $payload['password'] = Hash::make($data['password']);
            }
            $manager->update($payload);

            $this->syncBankProfile($manager, $data);
        });

        return redirect()
            ->route('admin.managers.index')
            ->with('success', 'Manager updated.');
    }

    public function destroy(User $manager)
    {
        abort_unless($manager->role === User::ROLE_MANAGER, 404);

        if ($manager->children()->exists()) {
            return back()->with('error', 'Cannot delete — manager has RMs assigned. Reassign them first.');
        }

        $manager->delete();
        return redirect()->route('admin.managers.index')->with('success', 'Manager deleted.');
    }

    private function validatePayload(Request $request, ?int $ignoreId = null): array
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
}
