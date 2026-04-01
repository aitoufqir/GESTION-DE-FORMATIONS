<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Post>
 */
class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $titleFr = $this->faker->sentence(4);
        $titleEn = $this->faker->sentence(4);

        return [
            'category_id' => \App\Models\Category::factory(),
            'author_id' => \App\Models\User::factory(),
            'title_fr' => $titleFr,
            'title_en' => $titleEn,
            'slug_fr' => \Illuminate\Support\Str::slug($titleFr),
            'slug_en' => \Illuminate\Support\Str::slug($titleEn),
            'content_fr' => $this->faker->paragraph(5),
            'content_en' => $this->faker->paragraph(5),
            'status' => \App\Enums\PostStatus::Published->value,
            'published_at' => now()->subDays(rand(1, 60)),
            'seo_title_fr' => null,
            'seo_title_en' => null,
            'meta_description_fr' => null,
            'meta_description_en' => null,
        ];
    }
}
