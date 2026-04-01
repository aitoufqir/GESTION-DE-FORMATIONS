<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Category>
 */
class CategoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $nameFr = $this->faker->words(2, true);
        $nameEn = $this->faker->words(2, true);

        return [
            'name_fr' => ucfirst($nameFr),
            'name_en' => ucfirst($nameEn),
            'slug_fr' => \Illuminate\Support\Str::slug($nameFr),
            'slug_en' => \Illuminate\Support\Str::slug($nameEn),
        ];
    }
}
