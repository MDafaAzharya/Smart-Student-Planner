<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\Account;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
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
     * Log the authenticated account out of the application.
     */
    public function logout(Request $request): RedirectResponse
    {
        Account::logout($request);

        return redirect()->route('login')
            ->with('status', 'Anda telah berhasil keluar.');
    }
}
