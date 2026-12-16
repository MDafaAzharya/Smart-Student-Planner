<?php

namespace Database\Factories;

use App\Models\Account;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'account_id' => Account::factory(),
            'nama' => fake()->name(),
            'pekerjaan' => 'Mahasiswa',
            'no_telepon' => fake()->numerify('08##########'),
            'institusi' => fake()->company(),
        ];
    }
}
