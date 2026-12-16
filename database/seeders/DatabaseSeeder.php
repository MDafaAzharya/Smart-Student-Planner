<?php

namespace Database\Seeders;

use App\Models\Account;
use App\Models\Admin;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $studentAccount = Account::factory()->create([
            'email' => 'mahasiswa@ssp.test',
            'role' => Account::ROLE_USER,
        ]);

        User::factory()->create([
            'account_id' => $studentAccount->id,
            'nama' => 'Mahasiswa SSP',
        ]);

        $adminAccount = Account::factory()->admin()->create([
            'email' => 'admin@ssp.test',
        ]);

        Admin::factory()->create([
            'account_id' => $adminAccount->id,
            'nama' => 'Admin SSP',
        ]);
    }
}
