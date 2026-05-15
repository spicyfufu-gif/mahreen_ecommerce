<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use App\Models\Wishlist;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WishlistTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_when_toggling_wishlist(): void
    {
        $product = Product::factory()->create();

        $this->post('/wishlist/toggle', ['product_id' => $product->id])
            ->assertRedirect('/login');
    }

    public function test_customer_can_toggle_product_to_wishlist_without_duplicates(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create();

        $this->actingAs($user)
            ->post('/wishlist/toggle', ['product_id' => $product->id])
            ->assertRedirect();

        $this->assertDatabaseHas('wishlists', [
            'user_id' => $user->id,
            'product_id' => $product->id,
        ]);

        $user->wishlists()->firstOrCreate(['product_id' => $product->id]);

        $this->assertSame(1, Wishlist::query()
            ->where('user_id', $user->id)
            ->where('product_id', $product->id)
            ->count());
    }

    public function test_customer_can_remove_product_by_toggling_again(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create();
        Wishlist::factory()->for($user)->for($product)->create();

        $this->actingAs($user)
            ->post('/wishlist/toggle', ['product_id' => $product->id])
            ->assertRedirect();

        $this->assertDatabaseMissing('wishlists', [
            'user_id' => $user->id,
            'product_id' => $product->id,
        ]);
    }

    public function test_customer_can_delete_only_their_own_wishlist_item(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $ownWishlist = Wishlist::factory()->for($user)->for(Product::factory())->create();
        $otherWishlist = Wishlist::factory()->for($otherUser)->for(Product::factory())->create();

        $this->actingAs($user)
            ->delete('/wishlist/'.$ownWishlist->id)
            ->assertRedirect();

        $this->assertDatabaseMissing('wishlists', ['id' => $ownWishlist->id]);

        $this->actingAs($user)
            ->delete('/wishlist/'.$otherWishlist->id)
            ->assertNotFound();

        $this->assertDatabaseHas('wishlists', ['id' => $otherWishlist->id]);
    }

    public function test_product_card_and_detail_show_active_wishlist_state(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create([
            'name' => 'Mahreen Serena Heels',
            'slug' => 'mahreen-serena-heels',
        ]);
        Wishlist::factory()->for($user)->for($product)->create();

        $this->actingAs($user)
            ->get('/shop')
            ->assertOk()
            ->assertSee('Hapus Mahreen Serena Heels dari wishlist');

        $this->actingAs($user)
            ->get('/products/mahreen-serena-heels')
            ->assertOk()
            ->assertSee('Wishlisted');
    }

    public function test_wishlist_page_has_empty_state(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/account/wishlist')
            ->assertOk()
            ->assertSee('Wishlist masih kosong');
    }
}
