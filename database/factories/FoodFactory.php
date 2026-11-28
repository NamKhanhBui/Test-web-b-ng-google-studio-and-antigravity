<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class FoodFactory extends Factory
{
    public function definition(): array
    {
        $name = $this->faker->unique()->words(3, true);
        return [
            'category_id'  => Category::factory(),
            'name'         => ucfirst($name),
            'slug'         => Str::slug($name) . '-' . $this->faker->numberBetween(1000, 9999),
            'description'  => $this->faker->paragraph(),
            'price'        => $this->faker->randomElement([35000, 45000, 55000, 65000, 75000]),
            'is_available' => true,
            'is_featured'  => false,
            'sort_order'   => 1,
            'options'      => null,
        ];
    }
}
