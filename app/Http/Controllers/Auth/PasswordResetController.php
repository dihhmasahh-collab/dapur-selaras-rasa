<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AuditLogService;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password as PwBroker;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PwRules;
use Illuminate\View\View;

class PasswordResetController extends Controller
{
    public function __construct(
        private readonly AuditLogService $audit
    ) {
    }

    public function showForgotForm(): View
    {
        return view('auth.forgot-password');
    }

    public function sendResetLink(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'string', 'email', 'max:150'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
        ]);

        $email = strtolower(trim((string) $request->input('email')));
        $user = User::query()->where('email', $email)->first();

        // Pesan sama untuk email tidak terdaftar / nonaktif agar tidak
        // membocorkan data akun.
        $genericMessage = 'Jika email terdaftar, kami sudah mengirimkan tautan untuk mengatur ulang password. Cek kotak masuk atau folder spam Anda.';

        if ($user === null || ! $user->is_active) {
            return back()->withInput($request->only('email'))->with('success', $genericMessage);
        }

        $status = PwBroker::broker()->sendResetLink(['email' => $email]);

        if ($status === PwBroker::RESET_THROTTLED) {
            return back()->withInput($request->only('email'))->withErrors([
                'email' => 'Terlalu banyak permintaan reset. Coba lagi beberapa saat lagi.',
            ]);
        }

        return back()->withInput($request->only('email'))->with('success', $genericMessage);
    }

    public function showResetForm(Request $request, string $token): View
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->string('email')->toString(),
        ]);
    }

    public function reset(Request $request): RedirectResponse
    {
        $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'string', 'email', 'max:150'],
            'password' => ['required', 'confirmed', PwRules::min(8)->letters()->numbers()],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password baru wajib diisi.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $status = PwBroker::broker()->reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                $user->forceFill([
                    'password' => $password,
                    'remember_token' => Str::random(60),
                ])->save();

                $this->audit->record('password.reset', $user, null, null, $user);

                event(new PasswordReset($user));
            }
        );

        if ($status !== PwBroker::PASSWORD_RESET) {
            return back()->withInput($request->only('email'))->withErrors([
                'email' => 'Tautan reset tidak valid atau sudah kedaluwarsa. Ajukan tautan baru.',
            ]);
        }

        return redirect()
            ->route('login')
            ->with('success', 'Password berhasil diperbarui. Silakan masuk dengan password baru Anda.');
    }
}
