<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Notifications\TwoFactorCodeNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Spatie\Activitylog\Facades\Activity;
use Jenssegers\Agent\Agent;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */

public function store(LoginRequest $request): RedirectResponse
{
    $request->authenticate();

   
    if ($request->user()->status === 'Resign') {
        Auth::logout();
        return redirect()->route('login')
            ->withErrors(['email' => 'Your account has been disabled. Contact administrator.']);
    }

    $request->session()->regenerate();

    $request->user()->regenerateTwoFactorCode();
    $request->user()->notify(new TwoFactorCodeNotification());

    $agent = new Agent();
    $userAgent = $request->header('User-Agent', '');
    $agent->setUserAgent($userAgent);
    $browser = $agent->browser() ?: 'Unknown';
    $version = $agent->version($browser) ?: '';
    $platform = $agent->platform() ?: 'Unknown';
    $device = $agent->device() ?: 'Unknown';

    activity()
        ->causedBy($request->user())
        ->withProperties([
            'ip' => $request->ip(),
            'user_agent' => $userAgent,
            'browser' => $browser . ' ' . $version,
            'platform' => $platform,
            'device' => $device,
        ])
        ->log('User logged in');

    return redirect()->intended(route('dashboard', absolute: false));
}

public function destroy(Request $request): RedirectResponse
{
    if (Auth::check()) {
        $agent = new Agent();
        $agent->setUserAgent($request->header('User-Agent'));
        $browser = $agent->browser();
        $version = $agent->version($browser);

        activity()
            ->causedBy(Auth::user())
            ->withProperties([
                'ip' => $request->ip(),
                'browser' => $browser . ' ' . $version
            ])
            ->log('User logged out');
    }

    Auth::guard('web')->logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect('/login');
}

}
