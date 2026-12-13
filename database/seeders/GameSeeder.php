<?php

namespace Database\Seeders;

use App\Models\Game;
use Illuminate\Database\Seeder;

class GameSeeder extends Seeder
{
    public function run(): void
    {
        Game::where('slug', 'valorant')->update([
            'is_active' => false,
        ]);

        $games = [
            [
                'name' => 'Mobile Legends',
                'slug' => 'mobile-legends',
                'description' => 'Diamond Mobile Legends',
                'icon' => '⚔️',
                'theme' => 'ml',
                'is_active' => true,
            ],
            [
                'name' => 'Free Fire',
                'slug' => 'free-fire',
                'description' => 'Diamond Free Fire',
                'icon' => '🔥',
                'theme' => 'ff',
                'is_active' => true,
            ],
            [
                'name' => 'PUBG Mobile',
                'slug' => 'pubg-mobile',
                'description' => 'UC PUBG Mobile',
                'icon' => '🎯',
                'theme' => 'pubg',
                'is_active' => true,
            ],
            [
                'name' => 'Roblox',
                'slug' => 'roblox',
                'description' => 'Robux Roblox',
                'icon' => '🎮',
                'theme' => 'ml',
                'is_active' => true,
            ],
        ];

        foreach ($games as $game) {
            Game::updateOrCreate(
                ['slug' => $game['slug']],
                $game
            );
        }
    }
}
