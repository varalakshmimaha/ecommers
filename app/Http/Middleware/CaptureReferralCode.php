<?php

namespace App\Http\Middleware;

use App\Models\Referral;
use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Symfony\Component\HttpFoundation\Response;

class CaptureReferralCode
{
    public const COOKIE_NAME = 'ref_code';
    public const COOKIE_DAYS = 30;

    public function handle(Request $request, Closure $next): Response
    {
        $code = trim((string) $request->query('ref', ''));

        $response = $next($request);

        if ($code === '' || $code === $request->cookie(self::COOKIE_NAME)) {
            return $response;
        }

        $referrer = User::where('referral_code', $code)->first();

        if (!$referrer) {
            $existingRef = Referral::where('referral_code', $code)->first();
            if ($existingRef) {
                $referrer = User::find($existingRef->referrer_user_id);
            }
        }

        if (!$referrer || !$referrer->isApprovedAffiliate()) {
            return $response;
        }

        Cookie::queue(self::COOKIE_NAME, $code, self::COOKIE_DAYS * 24 * 60);

        if ($request->user() && $request->user()->id !== $referrer->id) {
            Referral::firstOrCreate(
                ['referred_user_id' => $request->user()->id],
                [
                    'referrer_user_id' => $referrer->id,
                    'referral_code'    => $code,
                    'source'           => Referral::SOURCE_LINK,
                    'ip'               => $request->ip(),
                    'user_agent'       => substr((string) $request->userAgent(), 0, 255),
                ]
            );
        }

        return $response;
    }
}
