<?php

namespace Database\Factories;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class AdminFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'first_name' => 'admin',
            'second_name' => 'admin',
            'email' => $this->faker->email(),
            'password' => '123456',
            'role' => 'admin',
            'birth-date' => Carbon::now()->format('Y:m:d'),
        ];
    }
}
