<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLoginForm(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:6', 'max:255'],
        ]);

        $throttleKey = $this->throttleKey($request);

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            return back()
                ->withInput($request->only('email', 'remember'))
                ->withErrors([
                    'email' => "Terlalu banyak percobaan login. Coba lagi dalam {$seconds} detik.",
                ]);
        }

        $remember = $request->boolean('remember');

        // Auth::attempt memakai Eloquent & PDO parameter binding (aman dari SQLi)
        // serta memverifikasi hash password (Bcrypt / Argon2id)
        if (! Auth::attempt([
            'email' => Str::lower(trim($credentials['email'])),
            'password' => $credentials['password'],
        ], $remember)) {
            RateLimiter::hit($throttleKey, 60);

            return back()
                ->withInput($request->only('email', 'remember'))
                ->withErrors([
                    'email' => 'Email atau password tidak sesuai.',
                ]);
        }

        RateLimiter::clear($throttleKey);

        // Cegah session fixation dengan membuat session ID baru
        $request->session()->regenerate();

        return redirect()->intended(route('projects.index'))
            ->with('success', 'Selamat datang kembali di MACI.');
    }

    public function showRegisterForm(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $registerKey = 'register|' . $request->ip();

        if (RateLimiter::tooManyAttempts($registerKey, 5)) {
            $seconds = RateLimiter::availableIn($registerKey);

            return back()
                ->withInput($request->only('name', 'email'))
                ->withErrors([
                    'email' => "Terlalu banyak percobaan pendaftaran. Coba lagi dalam {$seconds} detik.",
                ]);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.unique' => 'Email ini sudah terdaftar. Silakan login.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        RateLimiter::hit($registerKey, 60);

        // Eloquent ORM memakai PDO parameter binding (aman dari SQL injection)
        User::create([
            'name' => trim($validated['name']),
            'email' => Str::lower(trim($validated['email'])),
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('login')
            ->with('success', 'Akun berhasil dibuat. Silakan login menggunakan email dan password kamu.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Kamu sudah keluar dari sesi MACI.');
    }

    private function throttleKey(Request $request): string
    {
        $email = Str::lower((string) $request->input('email'));

        return Str::transliterate($email . '|' . $request->ip());
    }
}