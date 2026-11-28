<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withErrors(['username' => 'Nama pengguna atau kata sandi salah.'])
                ->onlyInput('username');
        }

        $request->session()->regenerate();

        $user = Auth::user();
        if ($user && $user->hasRole(['admin', 'manager'])) {
            return redirect()->intended(route('admin.index'));
        }

        return redirect()->intended(route('dashboard'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('dashboard');
    }

    public function apiLogin(Request $request): JsonResponse
    {
        $name = $request->input('name') ?? $request->input('username');
        $password = $request->input('password');

        if (! is_string($name) || ! is_string($password) || $name === '' || $password === '') {
            return response()->json(['status' => 'unknown format'], 400);
        }

        if (! Auth::attempt(['username' => $name, 'password' => $password])) {
            return response()->json(['status' => 'incorrect password or name'], 401);
        }

        $request->session()->regenerate();
        $user = Auth::user();

        return response()->json([
            'status' => 'ok',
            'sessionId' => $request->session()->getId(),
            'roles' => $user->roles ?? [],
            'display_name' => $user->display_name ?? $user->name ?? $user->username,
        ]);
    }

    public function apiLogout(Request $request): JsonResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json(['status' => 'ok']);
    }
}
