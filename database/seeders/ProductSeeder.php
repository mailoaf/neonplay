<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'PLAYSTATION 5',
                'description' => 'Experience lightning-fast loading with an ultra-high speed SSD, deeper immersion with support for haptic feedback, adaptive triggers, and 3D Audio.',
                'category' => 'PlayStation 5',
                'price_per_day' => 375000,
                'stock' => 10,
                'status' => 'active',
                'image' => 'products/9u44k9LQnllipmgUaXeIWAHVvtn7NxXY1aw1iVfa.jpg',
                'specs' => [
                    'CPU' => 'AMD Ryzen Zen 2 (8 Cores)',
                    'GPU' => 'AMD Radeon RDNA 2',
                    'Storage' => '825GB Custom NVMe SSD',
                    'Output' => '4K @ 120Hz / 8K Support'
                ],
                'games' => [
                    "Marvel's Spider-Man 2",
                    "God of War Ragnarök",
                    "Horizon Forbidden West",
                    "Cyberpunk 2077"
                ]
            ],
            [
                'name' => 'PLAYSTATION 4 PRO',
                'description' => 'Dive into virtual reality with the PS4 Pro. Enhanced performance from the PS4 Pro makes for an even more immersive gaming experience.',
                'category' => 'PlayStation 4',
                'price_per_day' => 280000,
                'stock' => 5,
                'status' => 'active',
                'image' => 'products/XbboO3VQFdeP9LGgGKffh8KpnM91TDzmVaOARCAT.jpg',
                'specs' => [
                    'CPU' => '8-core AMD Jaguar',
                    'GPU' => '4.20 TFLOPS, AMD Radeon',
                    'Storage' => '1TB HDD',
                    'Output' => '4K / HDR Support'
                ],
                'games' => [
                    "Ghost of Tsushima",
                    "The Last of Us Part II",
                    "Bloodborne",
                    "Uncharted 4"
                ]
            ],
            [
                'name' => 'PLAYSTATION 3',
                'description' => 'Revisit a classic generation of gaming with the PlayStation 3 Super Slim.',
                'category' => 'PlayStation 3',
                'price_per_day' => 150000,
                'stock' => 3,
                'status' => 'active',
                'image' => 'products/fgiRXEi3zf1iEFd6Je0KSrwWHODidb2u6IGtddRb.jpg',
                'specs' => [
                    'CPU' => 'Cell Broadband Engine',
                    'GPU' => 'RSX \'Reality Synthesizer\'',
                    'Storage' => '500GB HDD',
                    'Output' => '1080p Support'
                ],
                'games' => [
                    "GTA V",
                    "The Last of Us",
                    "Red Dead Redemption",
                    "God of War III"
                ]
            ]
        ];

        Product::truncate();

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
