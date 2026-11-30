<?php

namespace Database\Factories;

use App\Models\Activity;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Activity>
 */
class ActivityFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),            // si no se indica, crea uno
            'category_id' => Category::factory(),
            'title' => 'Taller de '.fake()->randomElement(['Git', 'Docker', 'Vue', 'Laravel', 'Linux', 'Figma']),
            'description' => fake()->paragraph(),
            'location' => fake()->randomElement(['Aula 101', 'Laboratorio 2', 'Salón de actos', 'Polideportivo', 'Biblioteca']),
            'starts_at' => fake()->dateTimeBetween('+1 day', '+3 months'),
            'capacity' => fake()->numberBetween(10, 60),
        ];
    }

    /**
     * State: actividad pasada.
     */
    public function past(): static
    {
        return $this->state(fn () => [
            'starts_at' => fake()->dateTimeBetween('-3 months', '-1 day'),
        ]);
    }
}
