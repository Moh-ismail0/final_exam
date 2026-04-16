<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Category>
 */
class CategoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
public function definition()
{
    return [
        'name'  => fake()->word(),
        'color' => fake()->randomElement(['primary', 'success', 'warning', 'danger', 'secondary']),
    ];
}

}
