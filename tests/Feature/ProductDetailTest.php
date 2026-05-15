<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductDetailTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_detail_page_is_displayed(): void
    {
        $category = Category::factory()->create(['name' => 'Heels', 'slug' => 'heels']);
        $product = Product::factory()->for($category)->create([
            'name' => 'Mahreen Aurelia Heels',
            'slug' => 'mahreen-aurelia-heels',
            'discount_price' => 449000,
        ]);

        ProductVariant::factory()->for($product)->create(['size' => '38', 'color' => 'Nude', 'stock' => 8]);

        $response = $this->get('/products/mahreen-aurelia-heels');

        $response
            ->assertOk()
            ->assertSee('Mahreen Aurelia Heels')
            ->assertSee('Sale')
            ->assertSee('Size Guide')
            ->assertSee('Related products');
    }

    public function test_add_to_cart_requires_size_and_color(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(['slug' => 'mahreen-test-product']);

        $response = $this
            ->actingAs($user)
            ->post('/cart/add', [
                'product_id' => $product->id,
                'quantity' => 1,
            ]);

        $response
            ->assertSessionHasErrors(['size', 'color'])
            ->assertRedirect();
    }

    public function test_add_to_cart_rejects_quantity_above_stock(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(['slug' => 'mahreen-stock-product']);

        ProductVariant::factory()->for($product)->create([
            'size' => '37',
            'color' => 'Black',
            'stock' => 2,
        ]);

        $response = $this
            ->actingAs($user)
            ->post('/cart/add', [
                'product_id' => $product->id,
                'size' => '37',
                'color' => 'Black',
                'quantity' => 3,
            ]);

        $response
            ->assertSessionHasErrors(['quantity'])
            ->assertRedirect();
    }
}
