<?php

namespace Tests\Feature\Auth;

use App\Models\Account;
use App\Models\User;
use App\Notifications\Auth\ResetPasswordNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    public function test_forgot_password_page_can_be_rendered_and_linked_from_login(): void
    {
        $this->get(route('login'))
            ->assertStatus(200)
            ->assertSee(route('password.request'));

        $this->get(route('password.request'))
            ->assertStatus(200)
            ->assertViewIs('auth.pages.forgot-password')
            ->assertSee('Lupa password?')
            ->assertSee('Kirim link reset password')
            ->assertSee('SSP-Main-Logo.png');
    }

    public function test_reset_link_notification_and_email_template_can_be_sent(): void
    {
        Notification::fake();

        $account = Account::factory()->create([
            'email' => 'mahasiswa@ssp.test',
            'role' => Account::ROLE_USER,
        ]);
        User::factory()->create([
            'account_id' => $account->id,
            'nama' => 'Muhammad Dafa Azharya',
        ]);

        $response = $this->post(route('password.email'), [
            'email' => 'mahasiswa@ssp.test',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('status', 'Link reset password telah dikirim ke email Anda.');

        Notification::assertSentTo($account, ResetPasswordNotification::class, function (ResetPasswordNotification $notification) use ($account): bool {
            $mailMessage = $notification->toMail($account);
            $html = view($mailMessage->view, $mailMessage->viewData)->render();

            $this->assertSame('Permintaan Reset Password - Smart Student Planner', $mailMessage->subject);
            $this->assertStringContainsString('Permintaan Reset Password', $html);
            $this->assertStringContainsString('Muhammad Dafa Azharya', $html);
            $this->assertStringContainsString('Reset password', $html);
            $this->assertStringContainsString('SSP-Main-Logo.png', $html);
            $this->assertStringContainsString('GMT +7', $html);
            $this->assertStringContainsString($notification->token, $html);

            return true;
        });
    }

    public function test_forgot_password_returns_error_for_unregistered_email(): void
    {
        $response = $this->from(route('password.request'))
            ->post(route('password.email'), [
                'email' => 'tidakada@ssp.test',
            ]);

        $response->assertRedirect(route('password.request'));
        $response->assertSessionHasErrors('email');
    }

    public function test_password_can_be_reset_with_valid_token(): void
    {
        Notification::fake();

        $account = Account::factory()->create([
            'email' => 'reset@ssp.test',
            'password' => 'old-password-123',
            'role' => Account::ROLE_USER,
        ]);
        User::factory()->create([
            'account_id' => $account->id,
            'nama' => 'Mahasiswa Reset',
        ]);

        $this->post(route('password.email'), ['email' => 'reset@ssp.test']);

        $capturedToken = null;
        Notification::assertSentTo($account, ResetPasswordNotification::class, function (ResetPasswordNotification $notification) use (&$capturedToken): bool {
            $capturedToken = $notification->token;

            return true;
        });

        $this->assertNotNull($capturedToken);

        $this->get(route('password.reset', ['token' => $capturedToken, 'email' => 'reset@ssp.test']))
            ->assertStatus(200)
            ->assertViewIs('auth.pages.change-password')
            ->assertSee('Ubah password')
            ->assertSee('Simpan password baru');

        $response = $this->post(route('password.update'), [
            'token' => $capturedToken,
            'email' => 'reset@ssp.test',
            'password' => 'new-password-456',
            'password_confirmation' => 'new-password-456',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('status', 'Password berhasil diperbarui. Silakan login dengan password baru Anda.');
        $this->assertTrue(Hash::check('new-password-456', $account->fresh()->password));
    }

    public function test_password_reset_fails_with_invalid_token_or_mismatched_confirmation(): void
    {
        $account = Account::factory()->create([
            'email' => 'invalid@ssp.test',
            'password' => 'old-password-123',
        ]);

        $this->from(route('password.reset', ['token' => 'invalid-token', 'email' => 'invalid@ssp.test']))
            ->post(route('password.update'), [
                'token' => 'invalid-token',
                'email' => 'invalid@ssp.test',
                'password' => 'short',
                'password_confirmation' => 'different',
            ])
            ->assertSessionHasErrors('password');

        $this->from(route('password.reset', ['token' => 'invalid-token', 'email' => 'invalid@ssp.test']))
            ->post(route('password.update'), [
                'token' => 'invalid-token',
                'email' => 'invalid@ssp.test',
                'password' => 'valid-new-pass',
                'password_confirmation' => 'valid-new-pass',
            ])
            ->assertSessionHasErrors('email');

        $this->assertTrue(Hash::check('old-password-123', $account->fresh()->password));
    }
}
