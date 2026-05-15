<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->words(3, true);
        $price = fake()->numberBetween(299000, 899000);

        return [
            'category_id' => Category::factory(),
            'name' => Str::title($name),
            'slug' => Str::slug($name),
            'short_description' => fake()->sentence(10),
            'description' => fake()->paragraphs(3, true),
            'price' => $price,
            'discount_price' => fake()->boolean(35) ? $price - fake()->numberBetween(25000, 125000) : null,
            'images' => [
                'products/'.Str::slug($name).'-1.jpg',
                'products/'.Str::slug($name).'-2.jpg',
            ],
            'is_featured' => fake()->boolean(30),
            'is_best_seller' => fake()->boolean(30),
            'is_new_arrival' => fake()->boolean(30),
            'is_active' => true,
        ];
    }
}
