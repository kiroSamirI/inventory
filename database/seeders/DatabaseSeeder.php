<?php

namespace Database\Seeders;

use App\Models\InventoryItem;
use App\Models\User;
use App\Models\Warehouse;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // $this->call([
        //     UserSeeder::class,
        // ]);
        for ($i = 0; $i < 10; $i++) {
            $warehouse = Warehouse::factory()->create([
                "name" => "Warehouse " . $i,
                "address" => "Warehouse " . $i . " address",
                "longitude" => rand(-180, 180),
                "latitude" => rand(-90, 90),
            ]);
            for ($j = 0; $j < 10; $j++) {
                $inventoryItem = InventoryItem::factory()->create([
                    "name" => "Inventory Item " . $j,
                    "sku" => rand(100000, 999999),
                ]);
            }
            // Attach a random inventory item to the warehouse
            $randomInventoryItem = InventoryItem::inRandomOrder()->take(10)->get();
            foreach ($randomInventoryItem as $item) {
                $warehouse->inventoryItems()->attach($item->id , [
                    "quantity" => rand(1, 100),
                ]);
            }
        }
    
    }
}
