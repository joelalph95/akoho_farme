<?php

namespace Database\Factories;

use App\Models\Farm;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

/** @extends Factory<User> */
class UserFactory extends Factory
{
    protected $model = User::class;

    protected static ?string $password = null;

    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => str()->random(10),
            'role' => User::ROLE_AGENT,
            'farm_id' => Farm::factory(),
        ];
    }

    public function admin(): static
    {
        return $this->state(['role' => User::ROLE_ADMIN, 'farm_id' => null]);
    }

    public function manager(?Farm $farm = null): static
    {
        return $this->state(['role' => User::ROLE_MANAGER] + ($farm ? ['farm_id' => $farm->id] : []));
    }

    public function agent(?Farm $farm = null): static
    {
        return $this->state(['role' => User::ROLE_AGENT] + ($farm ? ['farm_id' => $farm->id] : []));
    }
}
