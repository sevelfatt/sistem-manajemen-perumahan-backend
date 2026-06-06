<?php

namespace Database\Factories;

use App\Models\Resident;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Resident>
 */
class ResidentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'full_name' => fake()->name(),
            'ktp_photo' => null,
            'status' => fake()->randomElement(['tetap', 'kontrak']),
            'phone_number' => fake()->phoneNumber(),
            'is_married' => fake()->boolean(),
        ];
    }
}
