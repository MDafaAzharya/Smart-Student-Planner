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
use Laravel\Socialite\Facades\Socialite;
use Symfony\Component\HttpFoundation\RedirectResponse as SymfonyRedirectResponse;
use Throwable;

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
     * Redirect the user to Google's OAuth consent screen.
     */
    public function redirectToGoogle(): SymfonyRedirectResponse
    {
        return Socialite::driver('google')->redirect();
    }

    /**
     * Handle the callback from Google OAuth and log in or register the account.
     */
    public function handleGoogleCallback(Request $request): RedirectResponse
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (Throwable) {
            return redirect()
                ->route('login')
                ->withErrors([
                    'email' => 'Autentikasi Google dibatalkan atau gagal. Silakan coba lagi.',
                ]);
        }

        $email = strtolower(trim((string) $googleUser->getEmail()));
        if ($email === '') {
            return redirect()
                ->route('login')
                ->withErrors([
                    'email' => 'Akun Google Anda tidak menyediakan alamat email yang valid.',
                ]);
        }

        $displayName = trim((string) $googleUser->getName());
        if ($displayName === '') {
            $displayName = explode('@', $email)[0] ?: 'Mahasiswa';
        }

        $account = DB::transaction(function () use ($email, $displayName): Account {
            $account = Account::where('email', $email)->first();

            if (! $account) {
                $account = Account::create([
                    'email' => $email,
                    'password' => Str::random(32),
                    'role' => Account::ROLE_USER,
                ]);
                $account->forceFill(['email_verified_at' => now()])->save();

                $account->user()->create([
                    'nama' => mb_substr($displayName, 0, 100),
                ]);

                return $account;
            }

            if ($account->email_verified_at === null) {
                $account->forceFill(['email_verified_at' => now()])->save();
            }

            if ($account->isUser()) {
                $account->resolveUserProfile();
            }

            return $account;
        });

        Auth::login($account, true);
        $request->session()->regenerate();

        $defaultRoute = $account->isAdmin() ? route('admin.dashboard') : route('dashboard');

        return redirect()->intended($defaultRoute);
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
