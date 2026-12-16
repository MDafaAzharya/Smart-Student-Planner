<?php

namespace Tests\Feature\Auth;

use App\Models\Account;
use App\Models\Admin;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_can_be_rendered(): void
    {
        $response = $this->get(route('login'));

        $response->assertStatus(200);
        $response->assertSee('Sign in');
        $response->assertSee('SSP-Main-Logo.png');
    }

    public function test_register_page_can_be_rendered(): void
    {
        $response = $this->get(route('register'));

        $response->assertStatus(200);
        $response->assertSee('Register');
        $response->assertSee('SSP-Main-Logo.png');
    }

    public function test_student_can_register_and_creates_account_and_user_hierarchy(): void
    {
        $response = $this->post(route('register.store'), [
            'username' => 'Budi Santoso',
            'email' => 'budi@student.ac.id',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();

        $account = Account::where('email', 'budi@student.ac.id')->first();
        $this->assertNotNull($account);
        $this->assertSame(Account::ROLE_USER, $account->role);
        $this->assertTrue(Hash::check('password123', $account->password));

        $this->assertDatabaseHas('users', [
            'account_id' => $account->id,
            'nama' => 'Budi Santoso',
        ]);
    }

    public function test_registration_validates_duplicate_email_and_password_confirmation(): void
    {
        Account::factory()->create(['email' => 'existing@student.ac.id']);

        $response = $this->from(route('register'))->post(route('register.store'), [
            'username' => 'Ani',
            'email' => 'existing@student.ac.id',
            'password' => 'password123',
            'password_confirmation' => 'different123',
        ]);

        $response->assertRedirect(route('register'));
        $response->assertSessionHasErrors(['email', 'password']);
        $this->assertGuest();
    }

    public function test_student_can_login_and_is_redirected_to_student_dashboard(): void
    {
        $account = Account::factory()->create([
            'email' => 'mahasiswa@ssp.test',
            'password' => 'secret123',
            'role' => Account::ROLE_USER,
        ]);
        User::factory()->create([
            'account_id' => $account->id,
            'nama' => 'Mahasiswa Uji',
        ]);

        $response = $this->post(route('login.attempt'), [
            'email' => 'mahasiswa@ssp.test',
            'password' => 'secret123',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($account);
    }

    public function test_admin_can_login_and_is_redirected_to_admin_dashboard(): void
    {
        $account = Account::factory()->admin()->create([
            'email' => 'admin@ssp.test',
            'password' => 'secret123',
        ]);
        Admin::factory()->create([
            'account_id' => $account->id,
            'nama' => 'Admin Uji',
        ]);

        $response = $this->post(route('login.attempt'), [
            'email' => 'admin@ssp.test',
            'password' => 'secret123',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($account);
    }

    public function test_login_fails_with_invalid_credentials(): void
    {
        Account::factory()->create([
            'email' => 'mahasiswa@ssp.test',
            'password' => 'secret123',
        ]);

        $response = $this->from(route('login'))->post(route('login.attempt'), [
            'email' => 'mahasiswa@ssp.test',
            'password' => 'wrong-password',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_guest_cannot_access_protected_dashboards(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
    }

    public function test_role_middleware_enforces_user_and_admin_isolation(): void
    {
        $student = Account::factory()->create(['role' => Account::ROLE_USER]);
        User::factory()->create(['account_id' => $student->id]);

        $admin = Account::factory()->admin()->create();
        Admin::factory()->create(['account_id' => $admin->id]);

        $this->actingAs($student)
            ->get(route('dashboard'))
            ->assertStatus(200)
            ->assertViewIs('dashboard.pages.user.index')
            ->assertSee('Menu Utama')
            ->assertSee('Manajemen Tugas')
            ->assertSee('breadcrumb');

        $this->actingAs($student)
            ->get(route('admin.dashboard'))
            ->assertStatus(403);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertStatus(200)
            ->assertViewIs('dashboard.pages.admin.index')
            ->assertSee('Menu Utama')
            ->assertSee('Dashboard Admin')
            ->assertSee('breadcrumb');

        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertStatus(403);
    }

    public function test_authenticated_user_is_redirected_away_from_guest_routes(): void
    {
        $student = Account::factory()->create(['role' => Account::ROLE_USER]);
        User::factory()->create(['account_id' => $student->id]);

        $this->actingAs($student)->get(route('login'))->assertRedirect(route('dashboard'));
        $this->actingAs($student)->get(route('register'))->assertRedirect(route('dashboard'));
    }

    public function test_authenticated_account_can_logout(): void
    {
        $student = Account::factory()->create(['role' => Account::ROLE_USER]);

        $response = $this->actingAs($student)->post(route('logout'));

        $response->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_class_diagram_methods_work_on_account_admin_and_user(): void
    {
        $account = Account::factory()->create([
            'email' => 'awal@ssp.test',
            'password' => 'oldpass123',
        ]);

        $user = User::factory()->create([
            'account_id' => $account->id,
            'nama' => 'Nama Awal',
        ]);

        $this->assertTrue($account->editEmail('baru@ssp.test'));
        $this->assertTrue($account->editPassword('newpass123'));
        $this->assertTrue($user->editProfile([
            'nama' => 'Nama Baru',
            'pekerjaan' => 'Mahasiswa S1',
            'no_telepon' => '081234567890',
            'institusi' => 'Universitas Indonesia',
        ]));

        $account->refresh();
        $user->refresh();

        $this->assertSame('baru@ssp.test', $account->email);
        $this->assertTrue(Hash::check('newpass123', $account->password));
        $this->assertSame('Nama Baru', $user->nama);
        $this->assertSame('Mahasiswa S1', $user->pekerjaan);
        $this->assertSame('081234567890', $user->no_telepon);
        $this->assertSame('Universitas Indonesia', $user->institusi);

        $adminAccount = Account::factory()->admin()->create();
        $admin = Admin::factory()->create([
            'account_id' => $adminAccount->id,
            'nama' => 'Admin Lama',
        ]);

        $this->assertTrue($admin->editProfile(['nama' => 'Admin Baru']));
        $this->assertSame('Admin Baru', $admin->fresh()->nama);
    }
}
