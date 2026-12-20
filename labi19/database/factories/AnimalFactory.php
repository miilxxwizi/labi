<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class AnimalFactory extends Factory
{
    public function definition(): array
    {
        return [
            'enclosure_id' => \App\Models\Enclosure::factory(),
            'nickname' => fake()->unique()->firstName(),
            'description' => fake()->optional()->realText(120),
            'species' => fake()->randomElement(['Амурский тигр', 'Африканский лев', 'Индийский слон', 'Зебра',
                'Белый медведь', 'Пингвин', 'Шимпанзе', 'Жираф', 'Красная панда', 'Фламинго']),
            'birth_year' => fake()->numberBetween(2000, 2026),
            'daily_food_kg' => fake()->randomFloat(2, 0.5, 150),
            'is_endangered' => fake()->boolean(40),
        ];
    }
}
