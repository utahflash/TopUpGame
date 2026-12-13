<?php

namespace Tests\Feature;

use App\Models\Game;
use App\Models\TopupOrder;
use App\Models\TopupPackage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminOrderControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_orders_page_displays_order_status_without_status_edit_controls(): void
    {
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@example.test',
            'password' => 'password',
            'is_admin' => true,
        ]);
        $game = Game::create([
            'name' => 'Free Fire',
            'slug' => 'free-fire',
            'description' => 'Game test',
            'is_active' => true,
        ]);
        $package = TopupPackage::create([
            'game_id' => $game->id,
            'name' => '250 Diamonds',
            'quantity' => 250,
            'price' => 25000,
            'is_active' => true,
        ]);
        $order = TopupOrder::create([
            'order_code' => 'TU-ADMIN-ORDER',
            'game_id' => $game->id,
            'topup_package_id' => $package->id,
            'game_user_id' => 'player-123',
            'package_name' => $package->name,
            'quantity' => $package->quantity,
            'total_price' => $package->price,
            'status' => 'pending',
            'payment_status' => 'paid',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.orders.index'))
            ->assertOk()
            ->assertSee($order->order_code)
            ->assertSee('Status Saat Ini')
            ->assertSee('pollOrderStatuses')
            ->assertDontSee('Ubah Status')
            ->assertDontSee('save-status');
    }

    public function test_admin_status_update_endpoint_is_no_longer_available(): void
    {
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@example.test',
            'password' => 'password',
            'is_admin' => true,
        ]);

        $this->actingAs($admin)
            ->patch('/admin/pesanan/1/status', ['status' => 'completed'])
            ->assertNotFound();
    }

    public function test_admin_status_endpoint_returns_latest_status_for_current_orders(): void
    {
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@example.test',
            'password' => 'password',
            'is_admin' => true,
        ]);
        $game = Game::create([
            'name' => 'Free Fire',
            'slug' => 'free-fire',
            'description' => 'Game test',
            'is_active' => true,
        ]);
        $package = TopupPackage::create([
            'game_id' => $game->id,
            'name' => '250 Diamonds',
            'quantity' => 250,
            'price' => 25000,
            'is_active' => true,
        ]);
        $order = TopupOrder::create([
            'order_code' => 'TU-ADMIN-POLL',
            'game_id' => $game->id,
            'topup_package_id' => $package->id,
            'game_user_id' => 'player-123',
            'package_name' => $package->name,
            'quantity' => $package->quantity,
            'total_price' => $package->price,
            'status' => 'pending',
            'payment_status' => 'pending',
        ]);

        $order->update([
            'status' => 'completed',
            'payment_status' => 'paid',
        ]);

        $this->actingAs($admin)
            ->getJson(route('admin.orders.status'))
            ->assertOk()
            ->assertJsonPath('orders.0.order_code', $order->order_code)
            ->assertJsonPath('orders.0.status', 'completed')
            ->assertJsonPath('orders.0.payment_status', 'paid');
    }

    public function test_non_admin_cannot_poll_admin_order_statuses(): void
    {
        $customer = User::create([
            'name' => 'Customer',
            'email' => 'customer@example.test',
            'password' => 'password',
            'is_admin' => false,
        ]);

        $this->actingAs($customer)
            ->getJson(route('admin.orders.status'))
            ->assertForbidden();
    }
}
