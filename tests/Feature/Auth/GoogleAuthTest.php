<?php

namespace Tests\Feature\Auth;

use App\Models\Account;
use App\Models\Admin;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Socialite\Contracts\Provider as SocialiteProvider;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as SocialiteUser;
use Mockery;
use Tests\TestCase;

class GoogleAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_and_register_pages_link_to_google_redirect_route(): void
    {
        $this->get(route('login'))
            ->assertStatus(200)
            ->assertSee(route('auth.google.redirect'))
            ->assertSee('Lanjutkan dengan Google');

        $this->get(route('register'))
            ->assertStatus(200)
            ->assertSee(route('auth.google.redirect'))
            ->assertSee('Lanjutkan dengan Google');
    }

    public function test_google_redirect_sends_user_to_google_oauth(): void
    {
        config([
            'services.google.client_id' => 'test-client-id',
            'services.google.client_secret' => 'test-client-secret',
            'services.google.redirect' => '/auth/google/callback',
        ]);

        $response = $this->get(route('auth.google.redirect'));

        $response->assertRedirect();
        $this->assertStringContainsString('accounts.google.com', (string) $response->headers->get('Location'));
    }

    public function test_google_callback_registers_and_logs_in_new_student(): void
    {
        $socialiteUser = Mockery::mock(SocialiteUser::class);
        $socialiteUser->shouldReceive('getEmail')->andReturn('baru.google@student.ac.id');
        $socialiteUser->shouldReceive('getName')->andReturn('Mahasiswa Google');

        $provider = Mockery::mock(SocialiteProvider::class);
        $provider->shouldReceive('user')->once()->andReturn($socialiteUser);

        Socialite::shouldReceive('driver')->with('google')->once()->andReturn($provider);

        $response = $this->get(route('auth.google.callback'));

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();

        $account = Account::where('email', 'baru.google@student.ac.id')->first();
        $this->assertNotNull($account);
        $this->assertSame(Account::ROLE_USER, $account->role);
        $this->assertNotNull($account->email_verified_at);

        $this->assertDatabaseHas('users', [
            'account_id' => $account->id,
            'nama' => 'Mahasiswa Google',
        ]);
    }

    public function test_google_callback_logs_in_existing_student_and_admin_without_duplicating(): void
    {
        $studentAccount = Account::factory()->create([
            'email' => 'existing.student@ssp.test',
            'role' => Account::ROLE_USER,
        ]);
        User::factory()->create([
            'account_id' => $studentAccount->id,
            'nama' => 'Existing Student',
        ]);

        $socialiteStudent = Mockery::mock(SocialiteUser::class);
        $socialiteStudent->shouldReceive('getEmail')->andReturn('existing.student@ssp.test');
        $socialiteStudent->shouldReceive('getName')->andReturn('Existing Student');

        $provider1 = Mockery::mock(SocialiteProvider::class);
        $provider1->shouldReceive('user')->once()->andReturn($socialiteStudent);
        Socialite::shouldReceive('driver')->with('google')->once()->andReturn($provider1);

        $this->get(route('auth.google.callback'))
            ->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($studentAccount);
        $this->assertSame(1, Account::where('email', 'existing.student@ssp.test')->count());

        $this->post(route('logout'));

        $adminAccount = Account::factory()->admin()->create([
            'email' => 'existing.admin@ssp.test',
        ]);
        Admin::factory()->create([
            'account_id' => $adminAccount->id,
            'nama' => 'Existing Admin',
        ]);

        $socialiteAdmin = Mockery::mock(SocialiteUser::class);
        $socialiteAdmin->shouldReceive('getEmail')->andReturn('existing.admin@ssp.test');
        $socialiteAdmin->shouldReceive('getName')->andReturn('Existing Admin');

        $provider2 = Mockery::mock(SocialiteProvider::class);
        $provider2->shouldReceive('user')->once()->andReturn($socialiteAdmin);
        Socialite::shouldReceive('driver')->with('google')->once()->andReturn($provider2);

        $this->get(route('auth.google.callback'))
            ->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($adminAccount);
    }

    public function test_google_callback_handles_oauth_failure_gracefully(): void
    {
        $provider = Mockery::mock(SocialiteProvider::class);
        $provider->shouldReceive('user')->once()->andThrow(new \RuntimeException('Access denied'));

        Socialite::shouldReceive('driver')->with('google')->once()->andReturn($provider);

        $this->get(route('auth.google.callback'))
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }
}
