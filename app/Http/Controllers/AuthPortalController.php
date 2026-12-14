<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthPortalController extends Controller
{
    public function showLogin(): View
    {
        return view('public.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors(['email' => 'Email atau kata sandi tidak sesuai.'])->onlyInput('email');
        }

        $request->session()->regenerate();
        $user = Auth::user();

        return match (true) {
            $user?->role === UserRole::Admin || $user?->hasRole(UserRole::Admin->value) => redirect()->intended('/staf/admin'),
            $user?->role === UserRole::Mentor || $user?->hasRole(UserRole::Mentor->value) => redirect()->intended('/staf/mentor'),
            default => redirect()->intended('/app'),
        };
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
