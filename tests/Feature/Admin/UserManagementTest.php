<?php

namespace Tests\Feature\Admin;

use App\Models\Account;
use App\Models\Admin;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(string $email = 'admin@ssp.test', string $nama = 'Super Admin'): array
    {
        $account = Account::factory()->admin()->create(['email' => $email]);
        $admin = Admin::factory()->create([
            'account_id' => $account->id,
            'nama' => $nama,
        ]);

        return [$account, $admin];
    }

    public function test_guest_and_student_cannot_access_management_user(): void
    {
        $this->get(route('admin.users.index'))->assertRedirect(route('login'));

        $studentAccount = Account::factory()->create(['role' => Account::ROLE_USER]);
        User::factory()->create(['account_id' => $studentAccount->id]);

        $this->actingAs($studentAccount)
            ->get(route('admin.users.index'))
            ->assertStatus(403);

        $this->actingAs($studentAccount)
            ->post(route('admin.users.store'), [])
            ->assertStatus(403);
    }

    public function test_sidebar_menus_are_strictly_isolated_by_role(): void
    {
        [$adminAccount] = $this->createAdmin();

        $studentAccount = Account::factory()->create(['role' => Account::ROLE_USER]);
        User::factory()->create(['account_id' => $studentAccount->id]);

        $this->actingAs($adminAccount)
            ->get(route('admin.dashboard'))
            ->assertStatus(200)
            ->assertSee('Management User')
            ->assertDontSee('Manajemen Tugas')
            ->assertDontSee('Manajemen Jadwal Belajar')
            ->assertDontSee('Mata Kuliah');

        $this->actingAs($studentAccount)
            ->get(route('dashboard'))
            ->assertStatus(200)
            ->assertSee('Manajemen Tugas')
            ->assertSee('Manajemen Jadwal Belajar')
            ->assertSee('Schedule')
            ->assertSee('Mata Kuliah')
            ->assertDontSee('Management User');
    }

    public function test_admin_can_view_datatables_create_user_or_admin_and_delete_account(): void
    {
        [$adminAccount] = $this->createAdmin('admin.utama@ssp.test', 'Admin Utama');

        $existingStudent = Account::factory()->create([
            'email' => 'budi@student.ac.id',
            'role' => Account::ROLE_USER,
        ]);
        User::factory()->create([
            'account_id' => $existingStudent->id,
            'nama' => 'Budi Santoso',
            'pekerjaan' => 'Mahasiswa S1',
            'no_telepon' => '081234567890',
            'institusi' => 'Universitas Indonesia',
        ]);

        // Page renders DataTable without any edit profile action
        $this->actingAs($adminAccount)
            ->get(route('admin.users.index'))
            ->assertStatus(200)
            ->assertSee('Management User')
            ->assertSee('managementUserTable')
            ->assertSee('Tambah Akun');

        // DataTables AJAX returns expected columns & supports role filter
        $dtColumns = [
            ['data' => 'DT_RowIndex', 'name' => 'DT_RowIndex', 'searchable' => 'false', 'orderable' => 'false'],
            ['data' => 'nama', 'name' => 'nama', 'searchable' => 'true', 'orderable' => 'true'],
            ['data' => 'email', 'name' => 'accounts.email', 'searchable' => 'true', 'orderable' => 'true'],
            ['data' => 'pekerjaan', 'name' => 'pekerjaan', 'searchable' => 'true', 'orderable' => 'true'],
            ['data' => 'no_telepon', 'name' => 'no_telepon', 'searchable' => 'true', 'orderable' => 'true'],
            ['data' => 'institusi', 'name' => 'institusi', 'searchable' => 'true', 'orderable' => 'true'],
            ['data' => 'role', 'name' => 'accounts.role', 'searchable' => 'true', 'orderable' => 'true'],
            ['data' => 'aksi', 'name' => 'aksi', 'searchable' => 'false', 'orderable' => 'false'],
        ];

        $this->actingAs($adminAccount)
            ->getJson(route('admin.users.index', [
                'draw' => 1,
                'start' => 0,
                'length' => 10,
                'role' => Account::ROLE_USER,
                'columns' => $dtColumns,
            ]), ['X-Requested-With' => 'XMLHttpRequest'])
            ->assertStatus(200)
            ->assertJsonPath('recordsFiltered', 1)
            ->assertSee('Budi Santoso')
            ->assertSee('081234567890')
            ->assertSee('Universitas Indonesia');

        // Admin creates a new student (user) account
        $this->actingAs($adminAccount)
            ->post(route('admin.users.store'), [
                'role' => Account::ROLE_USER,
                'nama' => 'Siti Aminah',
                'email' => 'siti@student.ac.id',
                'password' => 'password123',
                'password_confirmation' => 'password123',
                'pekerjaan' => 'Mahasiswa D3',
                'no_telepon' => '085512345678',
                'institusi' => 'Politeknik Negeri',
            ])
            ->assertRedirect(route('admin.users.index'));

        $createdUserAccount = Account::where('email', 'siti@student.ac.id')->firstOrFail();
        $this->assertSame(Account::ROLE_USER, $createdUserAccount->role);
        $this->assertTrue(Hash::check('password123', $createdUserAccount->password));
        $this->assertDatabaseHas('users', [
            'account_id' => $createdUserAccount->id,
            'nama' => 'Siti Aminah',
            'pekerjaan' => 'Mahasiswa D3',
            'no_telepon' => '085512345678',
            'institusi' => 'Politeknik Negeri',
        ]);

        // Admin creates a new admin account
        $this->actingAs($adminAccount)
            ->post(route('admin.users.store'), [
                'role' => Account::ROLE_ADMIN,
                'nama' => 'Admin Kedua',
                'email' => 'admin2@ssp.test',
                'password' => 'adminpass123',
                'password_confirmation' => 'adminpass123',
            ])
            ->assertRedirect(route('admin.users.index'));

        $createdAdminAccount = Account::where('email', 'admin2@ssp.test')->firstOrFail();
        $this->assertSame(Account::ROLE_ADMIN, $createdAdminAccount->role);
        $this->assertDatabaseHas('admins', [
            'account_id' => $createdAdminAccount->id,
            'nama' => 'Admin Kedua',
        ]);

        // Admin cannot delete their own currently logged-in account
        $this->actingAs($adminAccount)
            ->delete(route('admin.users.destroy', $adminAccount->id))
            ->assertRedirect(route('admin.users.index'))
            ->assertSessionHasErrors('account');

        $this->assertDatabaseHas('accounts', ['id' => $adminAccount->id]);

        // Admin can delete other accounts
        $this->actingAs($adminAccount)
            ->delete(route('admin.users.destroy', $createdUserAccount->id))
            ->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseMissing('accounts', ['id' => $createdUserAccount->id]);
        $this->assertDatabaseMissing('users', ['account_id' => $createdUserAccount->id]);
    }
}
