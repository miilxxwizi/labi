<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class EnclosureFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->randomElement(['Хищники', 'Саванна', 'Полярный', 'Приматы', 'Террариум',
                'Птичник', 'Аквариум', 'Детский зоопарк']),
            'area' => fake()->numberBetween(50, 2000),
        ];
    }
}
