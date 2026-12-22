<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ForgotPasswordRequest;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Requests\Auth\ResetPasswordRequest;
use App\Models\Account;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Display the login page.
     */
    public function showLoginForm(): View
    {
        return view('auth.pages.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function login(LoginRequest $request): RedirectResponse
    {
        $credentials = $request->only('email', 'password');
        $remember = $request->boolean('remember');

        if (! Account::login($credentials, $remember)) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors([
                    'email' => 'Email atau password yang Anda masukkan salah.',
                ]);
        }

        $request->session()->regenerate();

        /** @var Account $account */
        $account = Auth::user();
        $defaultRoute = $account->isAdmin() ? route('admin.dashboard') : route('dashboard');

        return redirect()->intended($defaultRoute);
    }

    /**
     * Display the registration page.
     */
    public function showRegisterForm(): View
    {
        return view('auth.pages.register');
    }

    /**
     * Handle an incoming student registration request.
     */
    public function register(RegisterRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $account = DB::transaction(function () use ($validated): Account {
            $account = Account::create([
                'email' => $validated['email'],
                'password' => $validated['password'],
                'role' => Account::ROLE_USER,
            ]);

            $account->user()->create([
                'nama' => $validated['username'],
            ]);

            return $account;
        });

        Auth::login($account);
        $request->session()->regenerate();

        return redirect()->route('dashboard');
    }

    /**
     * Display the forgot-password page.
     */
    public function showForgotPasswordForm(): View
    {
        return view('auth.pages.forgot-password');
    }

    /**
     * Send a password reset link to the given account email.
     */
    public function sendResetLinkEmail(ForgotPasswordRequest $request): RedirectResponse
    {
        $status = Password::sendResetLink($request->only('email'));

        if ($status === Password::RESET_LINK_SENT) {
            return back()->with('status', 'Link reset password telah dikirim ke email Anda.');
        }

        $message = match ($status) {
            Password::RESET_THROTTLED => 'Terlalu banyak percobaan. Silakan tunggu beberapa saat sebelum mencoba lagi.',
            default => 'Kami tidak menemukan akun dengan alamat email tersebut.',
        };

        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => $message]);
    }

    /**
     * Display the change-password form for a password reset token.
     */
    public function showResetPasswordForm(Request $request, string $token): View
    {
        return view('auth.pages.change-password', [
            'token' => $token,
            'email' => (string) $request->query('email', ''),
        ]);
    }

    /**
     * Reset the given account's password using a valid reset token.
     */
    public function resetPassword(ResetPasswordRequest $request): RedirectResponse
    {
        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (Account $account, string $password): void {
                $account->setRememberToken(Str::random(60));
                $account->editPassword($password);

                event(new PasswordReset($account));
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()
                ->route('login')
                ->with('status', 'Password berhasil diperbarui. Silakan login dengan password baru Anda.');
        }

        $message = match ($status) {
            Password::INVALID_TOKEN => 'Token reset password tidak valid atau sudah kedaluwarsa.',
            default => 'Gagal mereset password. Pastikan email dan link reset Anda benar.',
        };

        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => $message]);
    }

    /**
     * Log the authenticated account out of the application.
     */
    public function logout(Request $request): RedirectResponse
    {
        Account::logout($request);

        return redirect()->route('login')
            ->with('status', 'Anda telah berhasil keluar.');
    }
}
