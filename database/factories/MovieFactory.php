<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Movie>
 */
class MovieFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $statuses = [
            'published',
            'draft'
        ];

        return [
            'title' => fake()->sentence(3),
            'status' => fake()->randomElement($statuses),
            'poster_url' => 'posters/default_poster.jpg'
        ];
    }
}
