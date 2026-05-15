<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $subtotal = fake()->numberBetween(300000, 1500000);
        $discount = fake()->numberBetween(0, 100000);
        $shipping = fake()->randomElement([0, 15000, 25000]);

        return [
            'user_id' => User::factory(),
            'order_number' => 'MHR-'.now()->format('Ymd').'-'.Str::upper(Str::random(6)),
            'subtotal' => $subtotal,
            'discount_total' => $discount,
            'shipping_fee' => $shipping,
            'total_amount' => $subtotal - $discount + $shipping,
            'payment_method' => fake()->randomElement(['bank_transfer', 'e_wallet', 'cod']),
            'payment_status' => fake()->randomElement(['pending', 'paid', 'failed']),
            'order_status' => fake()->randomElement(['pending', 'processing', 'shipped', 'completed']),
            'shipping_address' => [
                'receiver_name' => fake()->name(),
                'phone' => fake()->phoneNumber(),
                'city' => fake()->city(),
                'full_address' => fake()->address(),
            ],
            'notes' => fake()->optional()->sentence(),
        ];
    }
}
