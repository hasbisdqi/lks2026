<?php

namespace Database\Factories;

use App\Enums\FinancingStatus;
use App\Models\Financing;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Financing>
 */
class FinancingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'amount' => $this->faker->numberBetween(1000000, 50000000),
            'tenor' => $this->faker->randomElement([6, 12, 24]),
            'purpose' => $this->faker->sentence(),
            'status' => FinancingStatus::Submitted,
        ];
    }
}
