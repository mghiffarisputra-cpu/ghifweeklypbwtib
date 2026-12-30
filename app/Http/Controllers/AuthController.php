<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Halaman login frontend (khusus role user).
     */
    public function showUserLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user());
        }

        return view('auth.login', [
            'title' => 'Login',
        ]);
    }

    /**
     * Proses login frontend.
     */
    public function loginUser(Request $request): RedirectResponse
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user());
        }

        $credentials = $this->validateCredentials($request);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            throw ValidationException::withMessages([
                'email' => 'Email atau password yang dimasukkan salah.',
            ]);
        }

        // Frontend hanya untuk role user, admin harus login lewat backend.
        if ($request->user()->role !== User::ROLE_USER) {
            $this->logoutCurrentUser($request);

            throw ValidationException::withMessages([
                'email' => 'Akun admin harus login melalui halaman login backend.',
            ]);
        }

        $request->session()->regenerate();

        return redirect()->intended(route('home'));
    }

    /**
     * Halaman login backend (khusus role admin).
     */
    public function showAdminLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user());
        }

        return view('auth.admin-login', [
            'title' => 'Login Admin',
        ]);
    }

    /**
     * Proses login backend.
     */
    public function loginAdmin(Request $request): RedirectResponse
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user());
        }

        $credentials = $this->validateCredentials($request);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            throw ValidationException::withMessages([
                'email' => 'Email atau password yang dimasukkan salah.',
            ]);
        }

        // Backend hanya untuk role admin, user biasa ditolak.
        if (! $request->user()->isAdmin()) {
            $this->logoutCurrentUser($request);

            throw ValidationException::withMessages([
                'email' => 'Akun ini bukan admin. Gunakan halaman login frontend.',
            ]);
        }

        $request->session()->regenerate();

        return redirect()->intended(route('admin.dashboard'));
    }

    public function logout(Request $request): RedirectResponse
    {
        $isAdmin = $request->user()?->isAdmin() ?? false;

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return $isAdmin
            ? redirect()->route('admin.login')
            : redirect()->route('home');
    }

    /**
     * Validasi input email dan password.
     *
     * @return array{email: string, password: string}
     */
    private function validateCredentials(Request $request): array
    {
        return $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);
    }

    /**
     * Arahkan user yang sudah login sesuai role-nya.
     */
    private function redirectByRole(User $user): RedirectResponse
    {
        return $user->isAdmin()
            ? redirect()->route('admin.dashboard')
            : redirect()->route('home');
    }

    /**
     * Batalkan sesi login yang role-nya tidak sesuai.
     */
    private function logoutCurrentUser(Request $request): void
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();
    }
}
