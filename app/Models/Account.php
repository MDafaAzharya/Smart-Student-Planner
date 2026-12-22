<?php

namespace App\Models;

use App\Notifications\Auth\ResetPasswordNotification;
use Database\Factories\AccountFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Http\Request;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Auth;

#[Fillable(['email', 'password', 'role'])]
#[Hidden(['password', 'remember_token'])]
class Account extends Authenticatable
{
    /** @use HasFactory<AccountFactory> */
    use HasFactory, Notifiable;

    public const ROLE_ADMIN = 'admin';
    public const ROLE_USER = 'user';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Admin profile associated with this account.
     */
    public function admin(): HasOne
    {
        return $this->hasOne(Admin::class, 'account_id');
    }

    /**
     * Student (user) profile associated with this account.
     */
    public function user(): HasOne
    {
        return $this->hasOne(User::class, 'account_id');
    }

    /**
     * Update the account email address.
     */
    public function editEmail(string $email): bool
    {
        $this->email = $email;

        return $this->save();
    }

    /**
     * Update the account password (automatically hashed via model cast).
     */
    public function editPassword(string $password): bool
    {
        $this->password = $password;

        return $this->save();
    }

    /**
     * Attempt to authenticate an account with email and password credentials.
     *
     * @param  array{email: string, password: string}  $credentials
     */
    public static function login(array $credentials, bool $remember = false): bool
    {
        return Auth::attempt($credentials, $remember);
    }

    /**
     * Log out the currently authenticated account and invalidate its session.
     */
    public static function logout(?Request $request = null): void
    {
        Auth::logout();

        if ($request && $request->hasSession()) {
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }
    }

    /**
     * Determine whether this account has the admin role.
     */
    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    /**
     * Determine whether this account has the student (user) role.
     */
    public function isUser(): bool
    {
        return $this->role === self::ROLE_USER;
    }

    /**
     * Retrieve the corresponding role profile model (Admin or User).
     */
    public function profile(): Admin|User|null
    {
        return $this->isAdmin() ? $this->admin : $this->user;
    }

    /**
     * Resolve the student profile for this account, creating one if missing.
     */
    public function resolveUserProfile(): User
    {
        if ($this->user) {
            return $this->user;
        }

        $defaultName = explode('@', $this->email)[0] ?: 'Mahasiswa';

        return $this->user()->firstOrCreate(
            ['account_id' => $this->id],
            ['nama' => $defaultName]
        );
    }

    /**
     * Get the display name from the linked profile or fall back to email.
     */
    public function getDisplayNameAttribute(): string
    {
        return $this->profile()?->nama ?? $this->email;
    }

    /**
     * Send the password reset notification using the SSP email template.
     */
    public function sendPasswordResetNotification($token): void
    {
        $this->notify(new ResetPasswordNotification((string) $token));
    }
}
