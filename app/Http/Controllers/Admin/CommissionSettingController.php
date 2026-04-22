<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CommissionSetting;
use Illuminate\Http\Request;

class CommissionSettingController extends Controller
{
    public function index()
    {
        $settings = CommissionSetting::orderByRaw("FIELD(role,'affiliate','rm','manager')")->get();
        return view('admin.users.commission-settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'rates'                => ['required', 'array'],
            'rates.affiliate'      => ['required', 'numeric', 'min:0', 'max:100'],
            'rates.rm'             => ['required', 'numeric', 'min:0', 'max:100'],
            'rates.manager'        => ['required', 'numeric', 'min:0', 'max:100'],
            'active'               => ['nullable', 'array'],
        ]);

        foreach (['affiliate', 'rm', 'manager'] as $role) {
            CommissionSetting::updateOrCreate(
                ['role' => $role],
                [
                    'percentage' => $data['rates'][$role],
                    'is_active'  => !empty($data['active'][$role]) ? (bool) $data['active'][$role] : false,
                    'updated_by' => auth()->id(),
                ]
            );
        }

        return redirect()
            ->route('admin.commission-settings.index')
            ->with('success', 'Commission rates updated.');
    }
}
