<?php

namespace App\Http\Controllers;

use App\Notifications\TwoFactorCodeNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Carbon\Carbon;

class TwoFactorCodeController extends Controller
{
    public function verify()
    {
        return view("auth.verify");
    }

    public function resend(Request $request)
    {
        auth()->user()->regenerateTwoFactorCode();
        auth()->user()->notify(new TwoFactorCodeNotification());

        return back()->with("success", "We have resent your authentication code to your email.");
    }

    public function verifyPost(Request $request)
    {
        $request->validate([
            'code' => 'required|array|size:6',
            'code.*' => 'required|digits:1',
        ]);

        $code = implode('', $request->code);
        $user = auth()->user();
        $lockoutSeconds = 5 * 60; 
        $maxAttempts = 5;

        if ($user->two_factor_last_attempt_at && $user->two_factor_attempts >= $maxAttempts) {
            $lastAttempt = Carbon::parse($user->two_factor_last_attempt_at);
            $diffInSeconds = (int) $lastAttempt->diffInSeconds(now()); 
            $remainingSeconds = (int) max(0, $lockoutSeconds - $diffInSeconds); 

            if ($diffInSeconds >= $lockoutSeconds) {
                $user->two_factor_attempts = 0;
                $user->save();
            } else {
                $minutes = floor($remainingSeconds / 60);
                $seconds = $remainingSeconds % 60;
                $formatted = sprintf('%02d:%02d', $minutes, $seconds);

                return back()
                    ->with("error", "Too many verification attempts. Please try again in {$formatted}.")
                    ->with('attempts_left', 0)
                    ->with('lockout_seconds', $remainingSeconds); 
            }
        }

        if ($user->two_factor_attempts >= $maxAttempts) {
            return back()
                ->with("error", "Too many verification attempts. Please try again later.")
                ->with('attempts_left', 0);
        }

        if ($user->two_factor_code !== $code) {
            $user->increment('two_factor_attempts');
            $user->two_factor_last_attempt_at = now();
            $user->save();

            $attemptsLeft = max(0, $maxAttempts - $user->two_factor_attempts);

            return back()
                ->with("error", "Wrong verification code!")
                ->with('attempts_left', $attemptsLeft);
        }

        if ($user->two_factor_expires_at < now()) {
            return back()
                ->with("error", "Authentication code has expired.");
        }

        $user->two_factor_attempts = 0;
        $user->two_factor_last_attempt_at = null;
        $user->clearTwoFactorCode();
        $user->save();

        return redirect()->route("dashboard")->with("success", "Your verification code has been verified.");
    }
}
