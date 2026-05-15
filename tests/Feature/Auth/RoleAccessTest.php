<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_for_customer_routes(): void
    {
        foreach (['/cart', '/checkout', '/account', '/wishlist'] as $uri) {
            $this->get($uri)->assertRedirect('/login');
        }
    }

    public function test_customer_can_access_customer_area(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_CUSTOMER]);

        $this->actingAs($user)->get('/account')->assertOk();
    }

    public function test_admin_cannot_access_customer_area(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($user)->get('/account')->assertForbidden();
    }

    public function test_dashboard_redirects_by_role(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $customer = User::factory()->create(['role' => User::ROLE_CUSTOMER]);

        $this->actingAs($admin)->get('/dashboard')->assertRedirect('/admin');
        $this->actingAs($customer)->get('/dashboard')->assertRedirect('/account');
    }
}
