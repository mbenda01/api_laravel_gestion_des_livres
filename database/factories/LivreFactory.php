<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class LivreFactory extends Factory
{
    public function definition(): array
    {
        return [
            'titre' => fake()->sentence(3),
            'auteur' => fake()->name(),
            'genre' => fake()->randomElement(['roman', 'thriller', 'science']),
            'prix' => fake()->randomFloat(2, 5, 50),
            'stock' => fake()->numberBetween(0, 100),
            'disponible' => fake()->boolean(80),
        ];
    }
}
