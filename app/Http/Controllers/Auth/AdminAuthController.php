<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AdminAuthController extends Controller
{
    public function __construct(
        private readonly AuditLogService $audit
    ) {
    }

    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.admin-login');
    }

    public function login(LoginRequest $request): RedirectResponse
    {
        $email = strtolower(trim((string) $request->input('email')));
        $user = User::query()->where('email', $email)->first();

        if ($user === null || ! $user->isAdmin()) {
            throw ValidationException::withMessages([
                'email' => 'Akun ini tidak memiliki akses admin.',
            ]);
        }

        if (! $user->is_active) {
            throw ValidationException::withMessages([
                'email' => 'Akun admin sedang dinonaktifkan.',
            ]);
        }

        if (! Auth::attempt(['email' => $email, 'password' => (string) $request->input('password')], $request->boolean('remember'))) {
            throw ValidationException::withMessages([
                'email' => 'Email atau password salah.',
            ]);
        }

        $request->session()->regenerate();

        $this->audit->record('admin.login', $user, null, null, $user);

        return redirect()->intended(route('admin.dashboard'));
    }
}
