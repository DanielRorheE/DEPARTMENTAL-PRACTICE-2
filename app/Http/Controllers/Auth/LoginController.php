<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class LoginController extends Controller
{
    /** Show the single sign-in form used by both email and username logins. */
    public function showLoginForm(): View
    {
        return view('auth.login');
    }

    /**
     * Validate credentials, attempt login, and allow only seeded administrators
     * into the protected inventory pages.
     */
    public function login(LoginRequest $request): RedirectResponse
    {
        $request->ensureIsNotRateLimited();

        if (! Auth::attempt($request->credentials(), $request->boolean('remember'))) {
            $request->hitRateLimiter();

            throw ValidationException::withMessages([
                'identity' => __('auth.failed'),
            ]);
        }

        // Registration is disabled; only accounts marked as admin may manage
        // inventory. Log the session out again if a non-admin somehow signs in.
        if (! Auth::user()?->is_admin) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            throw ValidationException::withMessages([
                'identity' => 'This account is not authorised to manage inventory.',
            ]);
        }

        $request->clearRateLimiter();
        $request->session()->regenerate();

        return redirect()->intended(route('equipment.index'))
            ->with('success', 'Welcome back, '.Auth::user()->name.'!');
    }

    /** Invalidate the session and forget the remember-me cookie. */
    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('status', 'You have been logged out securely.');
    }
}
