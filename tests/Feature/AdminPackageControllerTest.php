<?php

namespace Tests\Feature;

use App\Models\Game;
use App\Models\TopupPackage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPackageControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_a_package_with_configured_stock(): void
    {
        $admin = $this->createAdmin();
        $game = $this->createGame();

        $this->actingAs($admin)
            ->post(route('admin.packages.store'), [
                'game_id' => $game->id,
                'name' => '250 Diamonds',
                'quantity' => 250,
                'stock' => 12,
                'price' => 25000,
                'is_active' => 1,
            ])
            ->assertRedirect(route('admin.packages.index'));

        $this->assertDatabaseHas('topup_packages', [
            'game_id' => $game->id,
            'name' => '250 Diamonds',
            'stock' => 12,
        ]);
    }

    public function test_admin_can_set_stock_for_an_existing_package(): void
    {
        $admin = $this->createAdmin();
        $game = $this->createGame();
        $package = TopupPackage::create([
            'game_id' => $game->id,
            'name' => '250 Diamonds',
            'quantity' => 250,
            'stock' => 0,
            'price' => 25000,
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->put(route('admin.packages.update', ['topupPackage' => $package]), [
                'game_id' => $game->id,
                'name' => $package->name,
                'quantity' => $package->quantity,
                'stock' => 12,
                'price' => $package->price,
                'is_active' => 1,
            ])
            ->assertRedirect(route('admin.packages.index'));

        $this->assertDatabaseHas('topup_packages', [
            'id' => $package->id,
            'stock' => 12,
        ]);
    }

    private function createAdmin(): User
    {
        return User::create([
            'name' => 'Admin',
            'email' => 'admin@example.test',
            'password' => 'password',
            'is_admin' => true,
        ]);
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
}
