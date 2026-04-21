<?php

namespace Database\Factories;

use App\Models\Event;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Event>
 */
class EventFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(4),
            'event_date' => fake()->dateTimeBetween('+1 day', '+3 months'),
            'description' => fake()->paragraph(),
            'organizer_name' => 'ACLC College',
            'max_participants' => 300,
        ];
    }
}
