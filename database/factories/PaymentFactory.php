<?php

namespace Database\Factories;

use App\Models\Payment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Payment>
 */
class PaymentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'house_id' => null,
            'resident_id' => null,
            'amount' => fake()->randomElement([150000, 200000, 100000]),
            'payment_date' => fake()->date(),
            'type' => fake()->randomElement(['kebersihan', 'satpam']),
            'for_month' => fake()->randomElement(['2024-01', '2024-02', '2024-03']),
            'status' => fake()->randomElement(['lunas', 'belum']),
        ];
    }
}
