<?php

namespace Tests\Feature\Admin;

use App\Models\Account;
use App\Models\Admin;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dashboard_displays_account_totals_and_daily_user_registration_chart(): void
    {
        $adminAccount = Account::factory()->admin()->create([
            'created_at' => now()->subDays(10),
        ]);
        Admin::factory()->create(['account_id' => $adminAccount->id]);

        $secondAdmin = Account::factory()->admin()->create([
            'created_at' => now(),
        ]);
        Admin::factory()->create(['account_id' => $secondAdmin->id]);

        // 2 users registered today, 1 user registered 2 days ago, 1 user registered 20 days ago
        Account::factory()->count(2)->create([
            'role' => Account::ROLE_USER,
            'created_at' => now(),
        ]);
        Account::factory()->create([
            'role' => Account::ROLE_USER,
            'created_at' => now()->subDays(2),
        ]);
        Account::factory()->create([
            'role' => Account::ROLE_USER,
            'created_at' => now()->subDays(20),
        ]);

        // Default 14-day window: 2 today + 1 two days ago = 3 users in period; totals = 6 accounts (2 admin, 4 user)
        $response = $this->actingAs($adminAccount)->get(route('admin.dashboard'));

        $response->assertStatus(200)
            ->assertViewIs('dashboard.pages.admin.index')
            ->assertViewHas('totalAkun', 6)
            ->assertViewHas('totalAdmin', 2)
            ->assertViewHas('totalUser', 4)
            ->assertViewHas('days', 14)
            ->assertViewHas('periodTotalRegistrations', 3)
            ->assertSee('Total Akun')
            ->assertSee('Role Admin')
            ->assertSee('Role User')
            ->assertSee('Pertambahan User Register per Hari')
            ->assertSee('userRegistrationChart');

        $chartValues = $response->viewData('chartValues');
        $this->assertCount(14, $chartValues);
        $this->assertSame(2, $chartValues[13]); // today
        $this->assertSame(1, $chartValues[11]); // 2 days ago

        // 30-day window includes the user from 20 days ago (total 4 in period)
        $this->actingAs($adminAccount)
            ->get(route('admin.dashboard', ['days' => 30]))
            ->assertStatus(200)
            ->assertViewHas('days', 30)
            ->assertViewHas('periodTotalRegistrations', 4);
    }

    public function test_student_cannot_access_admin_dashboard(): void
    {
        $studentAccount = Account::factory()->create(['role' => Account::ROLE_USER]);
        User::factory()->create(['account_id' => $studentAccount->id]);

        $this->actingAs($studentAccount)
            ->get(route('admin.dashboard'))
            ->assertStatus(403);
    }
}
