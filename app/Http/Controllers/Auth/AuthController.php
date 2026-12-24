<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthController extends Controller
{
    /** Login form. If no user exists yet, offer first-admin setup. */
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect('/');
        }

        return view('auth.login', ['needsSetup' => User::count() === 0]);
    }

    /** Authentication: verify email + password, optional Remember me. */
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            throw ValidationException::withMessages([
                'email' => 'الإيميل أو كلمة المرور غير صحيحة.',
            ]);
        }

        $request->session()->regenerate();

        return redirect()->intended('/');
    }

    /** Logout. */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    /**
     * Bootstrap: create the FIRST admin account (chosen by the owner).
     * Available only while the users table is empty; closes forever after.
     */
    public function showSetup(): View|RedirectResponse
    {
        if (User::count() > 0) {
            return redirect()->route('login');
        }

        return view('auth.setup');
    }

    public function setup(Request $request): RedirectResponse
    {
        if (User::count() > 0) {
            abort(403, 'تم إنشاء أول حساب Admin من قبل، وأُغلقت صفحة الإعداد.');
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $admin = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
            'role' => User::ROLE_ADMIN,
        ]);

        Auth::login($admin);
        $request->session()->regenerate();

        return redirect('/')->with('success', 'تم إنشاء حساب Admin. الآن أنشئ بقية المستخدمين من صفحة Users.');
    }
}
