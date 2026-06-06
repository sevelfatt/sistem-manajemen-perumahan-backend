<?php

namespace Database\Factories;

use App\Models\Expense;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Expense>
 */
class ExpenseFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'description' => fake()->sentence(3),
            'amount' => fake()->randomElement([100000, 250000, 500000, 150000]),
            'expense_date' => fake()->date(),
            'type' => fake()->randomElement(['rutin', 'insidental']),
        ];
    }
}
