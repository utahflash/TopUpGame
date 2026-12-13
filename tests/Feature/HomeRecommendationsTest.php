<?php

namespace Tests\Feature;

use App\Models\Game;
use App\Models\TopupOrder;
use App\Models\TopupPackage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeRecommendationsTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_does_not_render_recommendations_for_an_account_with_purchase_history(): void
    {
        $customer = User::create([
            'name' => 'Player One',
            'email' => 'player@example.test',
            'password' => 'password',
        ]);
        $game = $this->createGame('Free Fire', 'free-fire');
        $purchasedPackage = $this->createPackage($game, '100 Gems', 100, 10000);
        $recommendedPackage = $this->createPackage($game, '250 Gems', 250, 22000);
        $otherGame = $this->createGame('Battle Quest', 'battle-quest');
        $unrelatedPackage = $this->createPackage($otherGame, 'Starter Pack', 50, 5000);

        $this->createOrder($customer, $game, $purchasedPackage, 'TU-ACCOUNT-1');

        $this->actingAs($customer)
            ->get('/')
            ->assertOk()
            ->assertDontSee('Paket yang Mungkin Kamu Suka')
            ->assertSee('Free Fire');

        $this->assertDatabaseHas('topup_packages', ['id' => $unrelatedPackage->id]);
        $this->assertDatabaseHas('topup_packages', ['id' => $recommendedPackage->id]);
    }

    public function test_it_does_not_render_recommendations_for_a_guest_with_order_history(): void
    {
        $game = $this->createGame('Arena Legends', 'arena-legends');
        $purchasedPackage = $this->createPackage($game, '100 Gems', 100, 10000);
        $recommendedPackage = $this->createPackage($game, '250 Gems', 250, 22000);
        $this->createOrder(null, $game, $purchasedPackage, 'TU-GUEST-1');

        $this->withSession(['topup_guest_order_codes' => ['TU-GUEST-1']])
            ->get('/')
            ->assertOk()
            ->assertDontSee('Paket yang Mungkin Kamu Suka')
            ->assertSee('Arena Legends');
    }

    public function test_it_does_not_show_personalized_recommendations_without_purchase_history(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertDontSee('Paket yang Mungkin Kamu Suka');
    }

    private function createGame(string $name, string $slug): Game
    {
        return Game::create([
            'name' => $name,
            'slug' => $slug,
            'description' => 'Game test',
            'is_active' => true,
        ]);
    }

    private function createPackage(Game $game, string $name, int $quantity, int $price): TopupPackage
    {
        return TopupPackage::create([
            'game_id' => $game->id,
            'name' => $name,
            'quantity' => $quantity,
            'price' => $price,
            'is_active' => true,
        ]);
    }

    private function createOrder(?User $customer, Game $game, TopupPackage $package, string $code): TopupOrder
    {
        return TopupOrder::create([
            'user_id' => $customer?->id,
            'order_code' => $code,
            'game_id' => $game->id,
            'topup_package_id' => $package->id,
            'game_user_id' => 'player-123',
            'package_name' => $package->name,
            'quantity' => $package->quantity,
            'total_price' => $package->price,
            'status' => 'pending',
        ]);
    }
}
