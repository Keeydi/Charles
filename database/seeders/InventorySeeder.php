<?php

namespace Database\Seeders;

use App\Models\Inventory;
use Illuminate\Database\Seeder;

class InventorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $itemTypes = [
            ['name' => 'Holy Bible', 'base_price' => 450, 'stock_range' => [20, 50]],
            ['name' => 'Rosary Beads', 'base_price' => 150, 'stock_range' => [30, 80]],
            ['name' => 'Prayer Book', 'base_price' => 120, 'stock_range' => [25, 60]],
            ['name' => 'Blessed Candles', 'base_price' => 200, 'stock_range' => [40, 100]],
            ['name' => 'Scapular Medal', 'base_price' => 80, 'stock_range' => [50, 100]],
            ['name' => 'Religious Picture Frame', 'base_price' => 350, 'stock_range' => [10, 30]],
            ['name' => 'Holy Water Bottle', 'base_price' => 50, 'stock_range' => [60, 120]],
            ['name' => 'Catechism Book', 'base_price' => 380, 'stock_range' => [15, 40]],
            ['name' => 'Miraculous Medal', 'base_price' => 250, 'stock_range' => [30, 70]],
            ['name' => 'Mass Intentions Book', 'base_price' => 95, 'stock_range' => [40, 80]],
            ['name' => 'St. Christopher Medal', 'base_price' => 180, 'stock_range' => [25, 60]],
            ['name' => 'Cross Pendant', 'base_price' => 220, 'stock_range' => [20, 50]],
            ['name' => 'Prayer Cards Set', 'base_price' => 75, 'stock_range' => [50, 100]],
            ['name' => 'Religious Statue', 'base_price' => 500, 'stock_range' => [5, 20]],
            ['name' => 'Incense Set', 'base_price' => 300, 'stock_range' => [15, 40]],
        ];

        $materials = ['Wood', 'Silver', 'Gold', 'Bronze', 'Crystal', 'Leather', 'Fabric'];
        $languages = ['Tagalog', 'English', 'Spanish', 'Latin'];
        $sizes = ['Small', 'Medium', 'Large', 'Extra Large'];

        for ($i = 0; $i < 50; $i++) {
            $itemType = $itemTypes[array_rand($itemTypes)];
            $material = $materials[array_rand($materials)];
            $language = rand(0, 1) ? $languages[array_rand($languages)] : null;
            $size = rand(0, 1) ? $sizes[array_rand($sizes)] : null;
            
            $name = $itemType['name'];
            if ($language) $name .= ' (' . $language . ')';
            if ($size) $name .= ' - ' . $size;
            if (rand(0, 1)) $name .= ' - ' . $material;
            
            $price = $itemType['base_price'] + rand(-50, 200);
            $stock = rand($itemType['stock_range'][0], $itemType['stock_range'][1]);
            $lowThreshold = max(5, (int)($stock * 0.2));
            
            Inventory::create([
                'name' => $name,
                'sku' => 'ITEM-' . strtoupper(substr(md5($name . $i), 0, 8)) . '-' . str_pad($i + 1, 3, '0', STR_PAD_LEFT),
                'description' => fake()->paragraph(2),
                'price' => $price,
                'stock' => $stock,
                'low_stock_threshold' => $lowThreshold,
                'is_active' => true,
            ]);
        }
    }
}
