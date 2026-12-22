<?php

namespace Tests\Feature\User;

use App\Models\Account;
use App\Models\Admin;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    private function createStudent(string $email = 'student@ssp.test'): array
    {
        $account = Account::factory()->create([
            'email' => $email,
            'role' => Account::ROLE_USER,
        ]);

        $user = User::factory()->create([
            'account_id' => $account->id,
            'nama' => 'Amanda Putri',
            'pekerjaan' => 'Mahasiswa S1',
            'no_telepon' => '081234567890',
            'institusi' => 'Universitas Indonesia',
        ]);

        return [$account, $user];
    }

    public function test_guest_and_admin_cannot_access_student_profile(): void
    {
        $this->get(route('user.profile.index'))->assertRedirect(route('login'));
        $this->get(route('user.profile.avatar'))->assertRedirect(route('login'));

        $adminAccount = Account::factory()->admin()->create();
        Admin::factory()->create(['account_id' => $adminAccount->id]);

        $this->actingAs($adminAccount)
            ->get(route('user.profile.index'))
            ->assertStatus(403);
    }

    public function test_student_can_view_and_update_profile_including_email_and_profile_picture(): void
    {
        Storage::fake('public');

        [$account, $user] = $this->createStudent();

        $this->actingAs($account)
            ->get(route('user.profile.index'))
            ->assertStatus(200)
            ->assertSee('Amanda Putri')
            ->assertSee('student@ssp.test')
            ->assertSee('Alamat Email Saya');

        $newAvatar = UploadedFile::fake()->image('avatar.png', 300, 300);

        $response = $this->actingAs($account)
            ->put(route('user.profile.update'), [
                'nama' => 'Amanda Rawles',
                'pekerjaan' => 'Mahasiswa RPL',
                'no_telepon' => '089876543210',
                'institusi' => 'Institut Teknologi',
                'email' => 'amanda.baru@ssp.test',
                'profile_picture' => $newAvatar,
            ]);

        $response->assertRedirect(route('user.profile.index'));
        $response->assertSessionHas('status', 'Profil berhasil diperbarui.');

        $account->refresh();
        $user->refresh();

        $this->assertSame('amanda.baru@ssp.test', $account->email);
        $this->assertSame('Amanda Rawles', $user->nama);
        $this->assertSame('Mahasiswa RPL', $user->pekerjaan);
        $this->assertSame('089876543210', $user->no_telepon);
        $this->assertSame('Institut Teknologi', $user->institusi);
        $this->assertNotNull($user->profile_picture);
        $this->assertStringStartsWith('uploads/user/profile/', $user->profile_picture);
        Storage::disk('public')->assertExists($user->profile_picture);

        // Avatar endpoint serves the stored picture
        $this->actingAs($account)
            ->get(route('user.profile.avatar'))
            ->assertStatus(200);

        // Replacing or deleting profile picture removes old file
        $oldPath = $user->profile_picture;

        $this->actingAs($account)
            ->put(route('user.profile.update'), [
                'nama' => 'Amanda Rawles',
                'pekerjaan' => 'Mahasiswa RPL',
                'no_telepon' => '089876543210',
                'institusi' => 'Institut Teknologi',
                'email' => 'amanda.baru@ssp.test',
                'hapus_profile_picture' => '1',
            ])
            ->assertRedirect(route('user.profile.index'));

        $this->assertNull($user->fresh()->profile_picture);
        Storage::disk('public')->assertMissing($oldPath);

        $this->actingAs($account)
            ->get(route('user.profile.avatar'))
            ->assertStatus(404);
    }

    public function test_profile_update_validates_unique_email(): void
    {
        [$accountA] = $this->createStudent('usera@ssp.test');
        $this->createStudent('userb@ssp.test');

        $this->actingAs($accountA)
            ->from(route('user.profile.index'))
            ->put(route('user.profile.update'), [
                'nama' => 'User A',
                'email' => 'userb@ssp.test',
            ])
            ->assertRedirect(route('user.profile.index'))
            ->assertSessionHasErrors('email');
    }
}
