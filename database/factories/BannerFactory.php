<?php

namespace Database\Factories;

use App\Models\Banner;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Banner>
 */
class BannerFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->sentence(4);

        return [
            'title' => $title,
            'subtitle' => fake()->sentence(8),
            'image' => 'banners/'.Str::slug($title).'.jpg',
            'cta_text' => fake()->randomElement(['Shop Now', 'Explore Collection', 'View Deals']),
            'cta_link' => '/products',
            'is_active' => true,
        ];
    }
}
