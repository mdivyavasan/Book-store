<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class BookFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'title' => $this->faker->sentence(3),
            'author' => $this->faker->name(),
            'isbn' => $this->faker->isbn13(),
            'description' => $this->faker->paragraph(),
            'category_id' => \App\Models\Category::factory(),
            'price' => $this->faker->randomFloat(2, 100, 999),
            'is_available' => $this->faker->boolean(80),
            'cover' => null,
            'published_at' => $this->faker->date(),
        ];
    }
}
