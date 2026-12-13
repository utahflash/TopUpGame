<?php

namespace Tests\Feature;

use App\Models\Game;
use App\Models\TopupOrder;
use App\Models\TopupPackage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TopUpControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_creating_an_order_decreases_package_stock_by_one(): void
    {
        $game = $this->createGame();
        $package = $this->createPackage($game, stock: 3);

        $response = $this->post(route('topup.store', ['game' => $game->slug]), [
            'game_user_id' => 'player-123',
            'topup_package_id' => $package->id,
        ]);

        $response->assertRedirect();

        $order = TopupOrder::query()->firstOrFail();

        $this->assertDatabaseHas('topup_packages', [
            'id' => $package->id,
            'stock' => 2,
        ]);
        $this->assertDatabaseHas('topup_orders', [
            'id' => $order->id,
            'stock_reserved' => true,
        ]);
    }

    public function test_order_creation_is_rejected_when_package_stock_is_empty(): void
    {
        $game = $this->createGame();
        $package = $this->createPackage($game, stock: 0);

        $this->post(route('topup.store', ['game' => $game->slug]), [
            'game_user_id' => 'player-123',
            'topup_package_id' => $package->id,
        ])
            ->assertSessionHasErrors([
                'topup_package_id' => 'Stok paket habis. Silakan pilih paket lain.',
            ]);

        $this->assertDatabaseCount('topup_orders', 0);
        $this->assertDatabaseHas('topup_packages', [
            'id' => $package->id,
            'stock' => 0,
        ]);
    }

    public function test_sold_out_packages_are_disabled_in_the_catalog(): void
    {
        $game = $this->createGame();
        $this->createPackage($game, stock: 0);

        $this->get(route('topup.show', ['game' => $game->slug]))
            ->assertOk()
            ->assertSee('Stok habis')
            ->assertSee('disabled', false);
    }

    private function createGame(): Game
    {
        return Game::create([
            'name' => 'Free Fire',
            'slug' => 'free-fire',
            'description' => 'Game test',
            'is_active' => true,
        ]);
    }

    private function createPackage(Game $game, int $stock): TopupPackage
    {
        return TopupPackage::create([
            'game_id' => $game->id,
            'name' => '250 Diamonds',
            'quantity' => 250,
            'stock' => $stock,
            'price' => 25000,
            'is_active' => true,
        ]);
    }
}
