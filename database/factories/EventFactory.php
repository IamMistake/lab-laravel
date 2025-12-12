<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Organizer;

class EventFactory extends Factory
{
    public function definition()
    {
        return [
            'name' => $this->faker->sentence(3),
            'description' => $this->faker->paragraph(),
            'type' => $this->faker->randomElement(['conference', 'concert', 'workshop']),
            'date' => $this->faker->dateTimeBetween('+1 week', '+1 year'),
            'organizer_id' => Organizer::factory(),
        ];
    }
}
