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

class CartTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_add_item_to_cart(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->for(Category::factory())->create();
        ProductVariant::factory()->for($product)->create(['size' => '38', 'color' => 'Nude', 'stock' => 5]);

        $response = $this->actingAs($user)->post('/cart/add', [
            'product_id' => $product->id,
            'size' => '38',
            'color' => 'Nude',
            'quantity' => 2,
        ]);

        $response->assertRedirect(route('cart.index', absolute: false));

        $this->assertDatabaseHas('cart_items', [
            'product_id' => $product->id,
            'quantity' => 2,
        ]);
    }

    public function test_same_item_quantity_is_incremented(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->for(Category::factory())->create();
        ProductVariant::factory()->for($product)->create(['size' => '38', 'color' => 'Nude', 'stock' => 5]);

        $payload = [
            'product_id' => $product->id,
            'size' => '38',
            'color' => 'Nude',
            'quantity' => 2,
        ];

        $this->actingAs($user)->post('/cart/add', $payload);
        $this->actingAs($user)->post('/cart/add', [...$payload, 'quantity' => 1]);

        $this->assertDatabaseHas('cart_items', [
            'product_id' => $product->id,
            'quantity' => 3,
        ]);
    }

    public function test_quantity_cannot_exceed_variant_stock(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->for(Category::factory())->create();
        ProductVariant::factory()->for($product)->create(['size' => '38', 'color' => 'Nude', 'stock' => 1]);

        $response = $this->actingAs($user)->post('/cart/add', [
            'product_id' => $product->id,
            'size' => '38',
            'color' => 'Nude',
            'quantity' => 2,
        ]);

        $response->assertSessionHasErrors(['quantity']);
    }

    public function test_customer_can_update_and_remove_cart_item(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->for(Category::factory())->create();
        $variant = ProductVariant::factory()->for($product)->create(['stock' => 5]);
        $cart = Cart::factory()->for($user)->create();
        $item = $cart->items()->create([
            'product_id' => $product->id,
            'product_variant_id' => $variant->id,
            'quantity' => 1,
        ]);

        $this->actingAs($user)
            ->patch('/cart/items/'.$item->id, ['quantity' => 4])
            ->assertRedirect();

        $this->assertSame(4, $item->refresh()->quantity);

        $this->actingAs($user)
            ->delete('/cart/items/'.$item->id)
            ->assertRedirect();

        $this->assertDatabaseMissing('cart_items', ['id' => $item->id]);
    }

    public function test_customer_can_apply_percentage_coupon_to_session(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->for(Category::factory())->create(['price' => 500000, 'discount_price' => null]);
        $variant = ProductVariant::factory()->for($product)->create(['stock' => 5]);
        $cart = Cart::factory()->for($user)->create();
        $cart->items()->create([
            'product_id' => $product->id,
            'product_variant_id' => $variant->id,
            'quantity' => 1,
        ]);

        Coupon::factory()->create([
            'code' => 'MAHREEN10',
            'type' => Coupon::TYPE_PERCENTAGE,
            'value' => 10,
            'minimum_purchase' => 300000,
            'max_discount' => 40000,
            'expired_at' => now()->addDay(),
            'is_active' => true,
        ]);

        $response = $this->actingAs($user)->post('/cart/coupon', [
            'coupon_code' => 'mahreen10',
        ]);

        $response
            ->assertRedirect()
            ->assertSessionHas('cart_coupon_code', 'MAHREEN10');
    }

    public function test_inactive_coupon_is_rejected(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->for(Category::factory())->create(['price' => 500000]);
        $variant = ProductVariant::factory()->for($product)->create(['stock' => 5]);
        $cart = Cart::factory()->for($user)->create();
        $cart->items()->create([
            'product_id' => $product->id,
            'product_variant_id' => $variant->id,
            'quantity' => 1,
        ]);

        Coupon::factory()->create(['code' => 'OFF10', 'is_active' => false]);

        $this->actingAs($user)
            ->post('/cart/coupon', ['coupon_code' => 'OFF10'])
            ->assertSessionHasErrors(['coupon_code']);
    }

    public function test_customer_can_remove_coupon_from_session(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->withSession(['cart_coupon_code' => 'MAHREEN10'])
            ->delete('/cart/coupon')
            ->assertRedirect()
            ->assertSessionMissing('cart_coupon_code');
    }
}
