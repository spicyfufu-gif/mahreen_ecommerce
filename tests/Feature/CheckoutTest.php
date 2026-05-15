<?php

namespace Tests\Feature;

use App\Models\Cart;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CheckoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_checkout_redirects_to_cart_when_cart_is_empty(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/checkout')
            ->assertRedirect('/cart');
    }

    public function test_customer_can_place_bank_transfer_order(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->for(Category::factory())->create(['price' => 500000, 'discount_price' => null]);
        $variant = ProductVariant::factory()->for($product)->create(['size' => '38', 'color' => 'Nude', 'stock' => 5]);
        $cart = Cart::factory()->for($user)->create();
        $cart->items()->create([
            'product_id' => $product->id,
            'product_variant_id' => $variant->id,
            'quantity' => 2,
        ]);

        Coupon::factory()->create([
            'code' => 'MAHREEN10',
            'type' => Coupon::TYPE_PERCENTAGE,
            'value' => 10,
            'minimum_purchase' => 300000,
            'max_discount' => 75000,
            'expired_at' => now()->addDay(),
            'is_active' => true,
        ]);

        $response = $this
            ->actingAs($user)
            ->withSession(['cart_coupon_code' => 'MAHREEN10'])
            ->post('/checkout', $this->checkoutPayload());

        $orderNumber = $user->orders()->firstOrFail()->order_number;

        $response->assertRedirect('/checkout/success/'.$orderNumber);
        $this->assertDatabaseHas('orders', [
            'user_id' => $user->id,
            'payment_method' => 'bank_transfer',
            'payment_status' => 'unpaid',
            'coupon_code' => 'MAHREEN10',
            'discount_total' => 75000,
        ]);
        $this->assertDatabaseHas('order_items', [
            'product_id' => $product->id,
            'product_variant_id' => $variant->id,
            'quantity' => 2,
        ]);
        $this->assertSame(3, $variant->refresh()->stock);
        $this->assertDatabaseMissing('cart_items', ['cart_id' => $cart->id]);
        $this->assertFalse(session()->has('cart_coupon_code'));
    }

    public function test_payment_gateway_order_is_pending(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->for(Category::factory())->create();
        $variant = ProductVariant::factory()->for($product)->create(['stock' => 3]);
        $cart = Cart::factory()->for($user)->create();
        $cart->items()->create([
            'product_id' => $product->id,
            'product_variant_id' => $variant->id,
            'quantity' => 1,
        ]);

        $this->actingAs($user)
            ->post('/checkout', [
                ...$this->checkoutPayload(),
                'payment_method' => 'payment_gateway',
            ])
            ->assertRedirect('/payment/dummy/'.$user->orders()->firstOrFail()->order_number);

        $this->assertDatabaseHas('orders', [
            'user_id' => $user->id,
            'payment_method' => 'payment_gateway',
            'payment_status' => 'pending',
        ]);

        $this->assertNotNull($user->orders()->firstOrFail()->payment_reference);
    }

    private function checkoutPayload(): array
    {
        return [
            'receiver_name' => 'Mahreen Customer',
            'phone' => '081200001002',
            'email' => 'customer@mahreen.test',
            'province' => 'DKI Jakarta',
            'city' => 'Jakarta Selatan',
            'district' => 'Kebayoran Baru',
            'postal_code' => '12120',
            'full_address' => 'Jl. Melati No. 18',
            'notes' => 'Tolong packing rapi.',
            'payment_method' => 'bank_transfer',
        ];
    }
}
