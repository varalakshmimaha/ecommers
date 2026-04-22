<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\AffiliateProfile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BecomeAffiliateController extends Controller
{
    public function show()
    {
        $user = auth()->user();

        if ($user && $user->affiliate_status === User::AFFILIATE_STATUS_PENDING) {
            return view('frontend.become-affiliate-thanks', ['status' => 'pending']);
        }
        if ($user && $user->affiliate_status === User::AFFILIATE_STATUS_APPROVED) {
            return redirect()->route('user.dashboard')->with('success', 'You are already an approved affiliate.');
        }

        return view('frontend.become-affiliate', ['user' => $user]);
    }

    public function store(Request $request)
    {
        $user = $request->user();
        abort_unless($user, 403);

        if (in_array($user->affiliate_status, [User::AFFILIATE_STATUS_PENDING, User::AFFILIATE_STATUS_APPROVED], true)) {
            return redirect()->route('become.affiliate')->with('error', 'You already have an affiliate application on file.');
        }

        $data = $request->validate([
            'address'        => ['required', 'string', 'max:255'],
            'city'           => ['required', 'string', 'max:80'],
            'state'          => ['required', 'string', 'max:80'],
            'pincode'        => ['required', 'string', 'regex:/^[0-9]{6}$/'],
            'bank_name'      => ['nullable', 'string', 'max:100'],
            'account_number' => ['nullable', 'string', 'max:30'],
            'ifsc'           => ['nullable', 'string', 'max:15'],
            'account_holder' => ['nullable', 'string', 'max:100'],
            'upi_id'         => ['nullable', 'string', 'max:100'],
            'pan_number'     => ['nullable', 'string', 'max:20'],
            'aadhaar_last4'  => ['nullable', 'string', 'regex:/^[0-9]{4}$/'],
            'kyc_doc'        => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:4096'],
            'terms'          => ['accepted'],
        ], [
            'terms.accepted'      => 'You must agree to the terms.',
            'pincode.regex'       => 'Pincode must be exactly 6 digits.',
            'aadhaar_last4.regex' => 'Enter only the last 4 digits of Aadhaar.',
        ]);

        if (empty($data['bank_name']) && empty($data['upi_id'])) {
            return back()
                ->withInput()
                ->withErrors(['upi_id' => 'Provide either bank details or a UPI ID for payouts.']);
        }

        $kycPath = null;
        if ($request->hasFile('kyc_doc')) {
            $kycPath = $request->file('kyc_doc')->store('affiliate_kyc', 'public');
        }

        DB::transaction(function () use ($user, $data, $kycPath) {
            $user->update(['affiliate_status' => User::AFFILIATE_STATUS_PENDING]);

            AffiliateProfile::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'address'        => $data['address'],
                    'city'           => $data['city'],
                    'state'          => $data['state'],
                    'pincode'        => $data['pincode'],
                    'bank_name'      => $data['bank_name']      ?? null,
                    'account_number' => $data['account_number'] ?? null,
                    'ifsc'           => $data['ifsc']           ?? null,
                    'account_holder' => $data['account_holder'] ?? null,
                    'upi_id'         => $data['upi_id']         ?? null,
                    'pan_number'     => isset($data['pan_number']) ? strtoupper($data['pan_number']) : null,
                    'aadhaar_last4'  => $data['aadhaar_last4']  ?? null,
                    'kyc_doc_path'   => $kycPath,
                    'kyc_verified'   => false,
                ]
            );
        });

        return redirect()
            ->route('become.affiliate.thanks')
            ->with('success', 'Application submitted. Our team will review and notify you within 48 hours.');
    }

    public function thanks()
    {
        $status = auth()->user()?->affiliate_status;
        return view('frontend.become-affiliate-thanks', ['status' => $status]);
    }
}
