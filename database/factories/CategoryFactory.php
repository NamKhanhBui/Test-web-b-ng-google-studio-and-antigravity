<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class CategoryFactory extends Factory
{
    public function definition(): array
    {
        $name = $this->faker->unique()->words(2, true);
        return [
            'name'        => ucfirst($name),
            'slug'        => \Illuminate\Support\Str::slug($name) . '-' . $this->faker->numberBetween(100, 999),
            'description' => $this->faker->sentence(),
            'sort_order'  => $this->faker->numberBetween(1, 10),
            'is_active'   => true,
        ];
    }
}
