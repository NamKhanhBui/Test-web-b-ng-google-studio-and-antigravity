<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class PromotionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'code'                => strtoupper($this->faker->unique()->bothify('??##')),
            'name'                => $this->faker->sentence(4),
            'description'         => $this->faker->sentence(),
            'discount_type'       => 'percent',
            'discount_value'      => $this->faker->randomElement([10, 15, 20, 25]),
            'min_order_amount'    => 50000,
            'max_discount_amount' => 50000,
            'usage_limit'         => 100,
            'used_count'          => 0,
            'per_user_limit'      => 1,
            'starts_at'           => now()->subDay(),
            'ends_at'             => now()->addMonth(),
            'is_active'           => true,
        ];
    }
}
