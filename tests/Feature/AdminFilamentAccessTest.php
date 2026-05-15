<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminFilamentAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_access_filament_dashboard_and_store_resources(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        foreach ([
            '/admin',
            '/admin/products',
            '/admin/categories',
            '/admin/orders',
            '/admin/coupons',
            '/admin/banners',
            '/admin/reviews',
        ] as $uri) {
            $this->actingAs($admin)->get($uri)->assertOk();
        }
    }

    public function test_customer_cannot_access_filament_admin(): void
    {
        $customer = User::factory()->create(['role' => User::ROLE_CUSTOMER]);

        $this->actingAs($customer)->get('/admin')->assertForbidden();
    }

    public function test_admin_can_view_and_edit_order_status(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $product = Product::factory()->create(['name' => 'Mahreen Admin Order Heels']);
        $variant = ProductVariant::factory()->for($product)->create();
        $order = Order::factory()->create([
            'order_number' => 'MHR-ADMIN-123456',
            'order_status' => 'pending',
            'payment_status' => 'unpaid',
        ]);

        OrderItem::factory()->for($order)->create([
            'product_id' => $product->id,
            'product_variant_id' => $variant->id,
            'product_name' => $product->name,
        ]);

        $this->actingAs($admin)
            ->get('/admin/orders/'.$order->id)
            ->assertOk()
            ->assertSee('MHR-ADMIN-123456')
            ->assertSee('Mahreen Admin Order Heels');

        $this->actingAs($admin)
            ->get('/admin/orders/'.$order->id.'/edit')
            ->assertOk()
            ->assertSee('Order status');
    }
}
