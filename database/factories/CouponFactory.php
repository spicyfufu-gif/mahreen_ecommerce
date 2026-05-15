<?php

namespace Database\Factories;

use App\Models\Coupon;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Coupon>
 */
class CouponFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'code' => Str::upper(fake()->unique()->bothify('MHR####')),
            'type' => fake()->randomElement([Coupon::TYPE_PERCENTAGE, Coupon::TYPE_FIXED]),
            'value' => fake()->numberBetween(10, 75000),
            'minimum_purchase' => fake()->numberBetween(150000, 500000),
            'max_discount' => fake()->numberBetween(50000, 150000),
            'expired_at' => now()->addMonths(fake()->numberBetween(1, 6)),
            'is_active' => true,
        ];
    }
}
