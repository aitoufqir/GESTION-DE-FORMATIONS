<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Enrollment>
 */
class EnrollmentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => \App\Models\User::factory(),
            'session_id' => \App\Models\Session::factory(),
            'reference' => \Illuminate\Support\Str::upper(\Illuminate\Support\Str::random(10)),
            'status' => \App\Enums\EnrollmentStatus::Pending->value,
            'note' => $this->faker->sentence(8),
            'confirmed_at' => null,
            'cancelled_at' => null,
        ];
    }
}
