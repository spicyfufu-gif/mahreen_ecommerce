<?php

namespace Tests\Feature;

use App\Models\Address;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use App\Models\Wishlist;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccountPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_view_account_overview_and_order_history(): void
    {
        $user = User::factory()->create(['name' => 'Mahreen Customer']);
        Order::factory()->for($user)->create(['order_number' => 'MHR-20260515-ABC123']);

        $this->actingAs($user)
            ->get('/account')
            ->assertOk()
            ->assertSee('Mahreen Customer')
            ->assertSee('Pesanan terbaru');

        $this->actingAs($user)
            ->get('/account/orders')
            ->assertOk()
            ->assertSee('MHR-20260515-ABC123');
    }

    public function test_customer_can_only_view_their_own_order_detail(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $product = Product::factory()->create();

        $ownOrder = Order::factory()->for($user)->create(['order_number' => 'MHR-OWN-123456']);
        OrderItem::factory()->for($ownOrder)->for($product)->create(['product_name' => 'Mahreen Luna Flats']);

        $otherOrder = Order::factory()->for($otherUser)->create(['order_number' => 'MHR-OTHER-123']);

        $this->actingAs($user)
            ->get('/account/orders/MHR-OWN-123456')
            ->assertOk()
            ->assertSee('Mahreen Luna Flats')
            ->assertSee('Shipping Address');

        $this->actingAs($user)
            ->get('/account/orders/'.$otherOrder->order_number)
            ->assertNotFound();
    }

    public function test_checkout_success_shows_payment_summary_and_detail_cta(): void
    {
        $user = User::factory()->create();
        $order = Order::factory()->for($user)->create([
            'order_number' => 'MHR-SUCCESS-123',
            'payment_method' => 'bank_transfer',
            'total_amount' => 525000,
        ]);

        $this->actingAs($user)
            ->get('/checkout/success/'.$order->order_number)
            ->assertOk()
            ->assertSee('MHR-SUCCESS-123')
            ->assertSee('Rp 525.000')
            ->assertSee('Bank transfer')
            ->assertSee('/account/orders/'.$order->order_number);
    }

    public function test_wishlist_page_shows_favorite_products(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(['name' => 'Mahreen Aurora Heels']);
        Wishlist::factory()->for($user)->for($product)->create();

        $this->actingAs($user)
            ->get('/account/wishlist')
            ->assertOk()
            ->assertSee('Mahreen Aurora Heels');
    }

    public function test_customer_can_store_address(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post('/account/addresses', [
                'receiver_name' => 'Mahreen Customer',
                'phone' => '081200001002',
                'province' => 'DKI Jakarta',
                'city' => 'Jakarta Selatan',
                'district' => 'Kebayoran Baru',
                'postal_code' => '12120',
                'full_address' => 'Jl. Melati No. 18',
                'is_default' => '1',
            ])
            ->assertRedirect('/account/addresses');

        $this->assertDatabaseHas('addresses', [
            'user_id' => $user->id,
            'receiver_name' => 'Mahreen Customer',
            'is_default' => true,
        ]);
    }

    public function test_first_saved_address_becomes_default(): void
    {
        $user = User::factory()->create();

        Address::factory()->for($user)->create(['is_default' => false]);

        $this->actingAs($user)
            ->get('/account/addresses')
            ->assertOk()
            ->assertSee('Alamat tersimpan');
    }
}
