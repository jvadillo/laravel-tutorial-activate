<?php

namespace Database\Factories;

use App\Models\ContactMessage;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ContactMessage>
 */
class ContactMessageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->safeEmail(),
            'subject' => fake()->randomElement(array_keys(ContactMessage::SUBJECTS)),
            'message' => fake()->paragraph(),
            'read_at' => null,
        ];
    }

    /**
     * State: mensaje ya leído.
     */
    public function read(): static
    {
        return $this->state(fn () => [
            'read_at' => fake()->dateTimeBetween('-1 week'),
        ]);
    }
}
