<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Login/logout berbasis session (FR-AUTH-001..008).
 */
class AuthService
{
    public const MAX_ATTEMPTS = 5;

    public const DECAY_SECONDS = 60;

    /**
     * @throws ValidationException
     */
    public function login(Request $request, string $email, string $password, bool $remember = false): User
    {
        $throttleKey = $this->throttleKey($email, (string) $request->ip());

        if (RateLimiter::tooManyAttempts($throttleKey, self::MAX_ATTEMPTS)) {
            event(new Lockout($request));
            $seconds = RateLimiter::availableIn($throttleKey);

            throw ValidationException::withMessages([
                'email' => "Terlalu banyak percobaan login. Coba lagi dalam {$seconds} detik.",
            ]);
        }

        /** @var User|null $user */
        $user = User::query()->where('email', Str::lower(trim($email)))->first();

        // Hash::check tetap dijalankan walau user tidak ada agar waktu respons serupa.
        $passwordValid = Hash::check($password, $user?->password ?? '$2y$12$'.str_repeat('a', 53));

        if (! $user || ! $passwordValid) {
            RateLimiter::hit($throttleKey, self::DECAY_SECONDS);

            throw ValidationException::withMessages(['email' => 'Email atau password tidak sesuai.']);
        }

        if (! $user->canAccessPanel()) {
            RateLimiter::hit($throttleKey, self::DECAY_SECONDS);

            throw ValidationException::withMessages(['email' => 'Akun Anda nonaktif. Hubungi Admin.']);
        }

        RateLimiter::clear($throttleKey);

        Auth::guard('web')->login($user, $remember);
        $request->session()->regenerate();

        $user->forceFill(['last_login_at' => now()])->saveQuietly();

        return $user;
    }

    public function logout(Request $request): void
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
    }

    public function dashboardRouteFor(User $user): string
    {
        return $user->isAdmin() ? 'admin.dashboard' : 'kader.dashboard';
    }

    private function throttleKey(string $email, string $ip): string
    {
        return Str::transliterate(Str::lower(trim($email))).'|'.$ip;
    }
}
