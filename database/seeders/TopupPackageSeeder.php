<?php

namespace Database\Seeders;

use App\Models\Game;
use App\Models\TopupPackage;
use App\Models\TopupOrder;
use Illuminate\Database\Seeder;

class TopupPackageSeeder extends Seeder
{
    public function run(): void
    {
        $catalog = [
            [
                'game' => [
                    'name' => 'Mobile Legends',
                    'slug' => 'mobile-legends',
                    'description' => 'Top up Diamond Mobile Legends untuk mendukung petualangan dan pertandinganmu.',
                    'icon' => '💎',
                    'theme' => 'ml',
                    'is_active' => true,
                ],
                'packages' => [
                    ['name' => '86 Diamonds', 'quantity' => 86, 'price' => 20000],
                    ['name' => '172 Diamonds', 'quantity' => 172, 'price' => 39000],
                    ['name' => '257 Diamonds', 'quantity' => 257, 'price' => 58000],
                    ['name' => '344 Diamonds', 'quantity' => 344, 'price' => 77000],
                    ['name' => '514 Diamonds', 'quantity' => 514, 'price' => 115000],
                    ['name' => '878 Diamonds', 'quantity' => 878, 'price' => 193000],
                    ['name' => '1050 Diamonds', 'quantity' => 1050, 'price' => 230000],
                    ['name' => '2195 Diamonds', 'quantity' => 2195, 'price' => 470000],
                ],
            ],
            [
                'game' => [
                    'name' => 'Free Fire',
                    'slug' => 'free-fire',
                    'description' => 'Top up Diamond Free Fire untuk kebutuhan permainan dan item favoritmu.',
                    'icon' => '🔥',
                    'theme' => 'ff',
                    'is_active' => true,
                ],
                'packages' => [
                    ['name' => '70 Diamonds', 'quantity' => 70, 'price' => 10000],
                    ['name' => '140 Diamonds', 'quantity' => 140, 'price' => 20000],
                    ['name' => '355 Diamonds', 'quantity' => 355, 'price' => 50000],
                    ['name' => '720 Diamonds', 'quantity' => 720, 'price' => 100000],
                    ['name' => '1450 Diamonds', 'quantity' => 1450, 'price' => 200000],
                    ['name' => '2180 Diamonds', 'quantity' => 2180, 'price' => 300000],
                    ['name' => '3650 Diamonds', 'quantity' => 3650, 'price' => 500000],
                ],
            ],
            [
                'game' => [
                    'name' => 'PUBG Mobile',
                    'slug' => 'pubg-mobile',
                    'description' => 'Top up UC PUBG Mobile untuk mendukung pengalaman bermainmu.',
                    'icon' => '🎯',
                    'theme' => 'pubg',
                    'is_active' => true,
                ],
                'packages' => [
                    ['name' => '60 UC', 'quantity' => 60, 'price' => 15000],
                    ['name' => '325 UC', 'quantity' => 325, 'price' => 75000],
                    ['name' => '660 UC', 'quantity' => 660, 'price' => 150000],
                    ['name' => '1800 UC', 'quantity' => 1800, 'price' => 375000],
                    ['name' => '3850 UC', 'quantity' => 3850, 'price' => 750000],
                    ['name' => '8100 UC', 'quantity' => 8100, 'price' => 1500000],
                ],
            ],
            [
                'game' => [
                    'name' => 'Roblox',
                    'slug' => 'roblox',
                    'description' => 'Temukan pilihan paket Robux untuk pengalaman bermain Roblox.',
                    'icon' => '🎮',
                    'theme' => 'ml',
                    'is_active' => true,
                ],
                'packages' => [
                    ['name' => '80 Robux', 'quantity' => 80, 'price' => 15000],
                    ['name' => '400 Robux', 'quantity' => 400, 'price' => 65000],
                    ['name' => '800 Robux', 'quantity' => 800, 'price' => 125000],
                    ['name' => '1700 Robux', 'quantity' => 1700, 'price' => 250000],
                    ['name' => '4500 Robux', 'quantity' => 4500, 'price' => 650000],
                ],
            ],
        ];

        foreach ($catalog as $item) {
            $game = Game::updateOrCreate(
                ['slug' => $item['game']['slug']],
                $item['game']
            );

            foreach ($item['packages'] as $package) {
                TopupPackage::updateOrCreate(
                    [
                        'game_id' => $game->id,
                        'name' => $package['name'],
                    ],
                    [
                        'quantity' => $package['quantity'],
                        'price' => $package['price'],
                        'is_active' => true,
                    ]
                );
            }
        }

        $valorant = Game::where('slug', 'valorant')->first();

        if ($valorant) {
            $hasOrders = TopupOrder::where('game_id', $valorant->id)->exists();

            if (!$hasOrders) {
                $valorant->topupPackages()->delete();
                $valorant->delete();
            } else {
                $valorant->update(['is_active' => false]);
            }
        }
    }
}