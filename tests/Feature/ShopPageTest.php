<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShopPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_shop_page_is_displayed(): void
    {
        $category = Category::factory()->create(['name' => 'Heels', 'slug' => 'heels']);
        $product = Product::factory()->for($category)->create(['name' => 'Mahreen Test Heels']);

        ProductVariant::factory()->for($product)->create(['size' => '37', 'color' => 'Black']);

        $response = $this->get('/shop');

        $response
            ->assertOk()
            ->assertSee('Semua koleksi footwear')
            ->assertSee('Mahreen Test Heels');
    }

    public function test_shop_filters_products_by_search_category_variant_and_price(): void
    {
        $heels = Category::factory()->create(['name' => 'Heels', 'slug' => 'heels']);
        $flats = Category::factory()->create(['name' => 'Flats', 'slug' => 'flats']);

        $matchingProduct = Product::factory()->for($heels)->create([
            'name' => 'Aurelia Soft Heels',
            'price' => 500000,
            'discount_price' => 450000,
        ]);

        ProductVariant::factory()->for($matchingProduct)->create([
            'size' => '38',
            'color' => 'Nude',
        ]);

        $otherProduct = Product::factory()->for($flats)->create([
            'name' => 'Clara Ballet Flats',
            'price' => 320000,
            'discount_price' => null,
        ]);

        ProductVariant::factory()->for($otherProduct)->create([
            'size' => '36',
            'color' => 'Black',
        ]);

        $response = $this->get('/shop?search=Aurelia&category=heels&size[]=38&color[]=Nude&min_price=400000&max_price=500000');

        $response
            ->assertOk()
            ->assertSee('Aurelia Soft Heels')
            ->assertDontSee('Clara Ballet Flats');
    }
}
