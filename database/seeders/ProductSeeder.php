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
        $path = public_path('home-products.json');

        if (!file_exists($path)) {
            $this->command->warn('home-products.json not found in public folder.');
            return;
        }

        $products = json_decode(file_get_contents($path), true);

        foreach ($products as $product) {
            Product::updateOrCreate(
                ['name' => $product['name']],
                [
                    'category' => $product['category'] ?? null,
                    'price' => $product['price'] ?? 0,
                    'old_price' => $product['old_price'] ?? null,
                    'rating' => $product['rating'] ?? null,
                    'badge' => $product['badge'] ?? null,
                    'description' => $product['description'] ?? '',
                    'image_url' => $product['image_url'] ?? null,
                    'hover_image_url' => $product['hover_image_url'] ?? null,
                    'stock' => $product['stock'] ?? 0,
                ]
            );
        }

        $this->command->info('Products imported from home-products.json successfully.');
    }
}
