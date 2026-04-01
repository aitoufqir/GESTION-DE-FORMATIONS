<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Training>
 */
class TrainingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $titleFr = $this->faker->sentence(3);
        $titleEn = $this->faker->sentence(3);

        return [
            'category_id' => \App\Models\Category::factory(),
            'title_fr' => $titleFr,
            'title_en' => $titleEn,
            'slug_fr' => \Illuminate\Support\Str::slug($titleFr),
            'slug_en' => \Illuminate\Support\Str::slug($titleEn),
            'short_description_fr' => $this->faker->sentence(8),
            'short_description_en' => $this->faker->sentence(8),
            'description_fr' => $this->faker->paragraph(3),
            'description_en' => $this->faker->paragraph(3),
            'image_path' => null,
            'price' => $this->faker->randomFloat(2, 0, 2000),
            'duration_hours' => $this->faker->numberBetween(1, 40),
            'level' => $this->faker->randomElement(['beginner', 'intermediate', 'advanced']),
            'status' => \App\Enums\TrainingStatus::Published->value,
            'published_at' => now()->subDays(rand(1, 60)),
            'seo_title_fr' => null,
            'seo_title_en' => null,
            'meta_description_fr' => null,
            'meta_description_en' => null,
        ];
    }
}
