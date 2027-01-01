<?php

namespace Database\Factories;

use App\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    protected $model = User::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'mobile' => fake()->numerify('017########'),
            'email' => fake()->unique()->safeEmail(),
            'address' => fake()->address(),
            'user_role_id' => 3,
            'role_name' => 'Operator',
            'status' => 1,
            'password' => Hash::make('password'),
            'remember_token' => Str::random(10),
        ];
    }
}
