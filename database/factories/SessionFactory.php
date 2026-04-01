<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Session>
 */
class SessionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $start = $this->faker->dateTimeBetween('+5 days', '+60 days');
        $end = (clone $start)->modify('+2 days');

        return [
            'training_id' => \App\Models\Training::factory(),
            'trainer_id' => \App\Models\User::factory(),
            'start_date' => $start->format('Y-m-d'),
            'end_date' => $end->format('Y-m-d'),
            'capacity' => $this->faker->numberBetween(10, 50),
            'mode' => \App\Enums\SessionMode::InPerson->value,
            'city' => $this->faker->city,
            'meeting_link' => null,
            'status' => \App\Enums\SessionStatus::Open->value,
        ];
    }
}
