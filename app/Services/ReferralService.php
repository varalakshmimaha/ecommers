<?php

namespace App\Services;

use App\Http\Middleware\CaptureReferralCode;
use App\Models\Referral;
use App\Models\User;
use Illuminate\Http\Request;

class ReferralService
{
    public function attachFromCookie(Request $request, User $user): ?Referral
    {
        $code = (string) $request->cookie(CaptureReferralCode::COOKIE_NAME, '');
        if ($code === '') {
            return null;
        }
        return $this->attachByCode($request, $user, $code, Referral::SOURCE_LINK);
    }

    public function attachByCode(Request $request, User $user, string $code, string $source = Referral::SOURCE_MANUAL): ?Referral
    {
        $code = trim($code);
        if ($code === '') {
            return null;
        }

        $referrer = User::where('referral_code', $code)->first();
        if (!$referrer || !$referrer->isApprovedAffiliate() || $referrer->id === $user->id) {
            return null;
        }

        return Referral::firstOrCreate(
            ['referred_user_id' => $user->id],
            [
                'referrer_user_id' => $referrer->id,
                'referral_code'    => $code,
                'source'           => $source,
                'ip'               => $request->ip(),
                'user_agent'       => substr((string) $request->userAgent(), 0, 255),
            ]
        );
    }
}
