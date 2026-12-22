<?php

namespace App\Notifications\Auth;

use App\Models\Account;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ResetPasswordNotification extends Notification
{
    use Queueable;

    public function __construct(public readonly string $token)
    {
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Build the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $email = method_exists($notifiable, 'getEmailForPasswordReset')
            ? $notifiable->getEmailForPasswordReset()
            : ($notifiable->email ?? '');

        $resetUrl = url(route('password.reset', [
            'token' => $this->token,
            'email' => $email,
        ], false));

        $broker = config('auth.defaults.passwords', 'users');
        $expireMinutes = (int) config("auth.passwords.{$broker}.expire", 60);
        $expiresAt = now()
            ->timezone('Asia/Jakarta')
            ->addMinutes($expireMinutes)
            ->format('d M Y - h:i A') . ' GMT +7';

        $displayName = $notifiable instanceof Account
            ? $notifiable->display_name
            : ($notifiable->name ?? $email);

        $supportEmail = config('mail.from.address', 'support@smartstudentplanner.ac.id');

        return (new MailMessage)
            ->subject('Permintaan Reset Password - Smart Student Planner')
            ->view('emails.auth.reset-password', [
                'displayName' => $displayName,
                'resetUrl' => $resetUrl,
                'requestNewUrl' => route('password.request'),
                'expiresAt' => $expiresAt,
                'supportEmail' => $supportEmail,
            ]);
    }
}
