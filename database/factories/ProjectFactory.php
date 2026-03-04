<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Project>
 */
class ProjectFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
{
    return [
        'title' => fake()->words(3, true),
        'description' => fake()->sentence(15),
        'tags' => 'React, Python, MySQL', // We can randomize this later
        'image' => 'https://via.placeholder.com/600x400',
        'link' => '#',
    ];
}
}
