<?php

namespace Tests\Feature;

use App\Models\InventoryItem;
use App\Models\Stock;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StockTransferFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_successful_transfer_moves_quantity_and_returns_201(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $from = Warehouse::factory()->create();
        $to = Warehouse::factory()->create();
        $item = InventoryItem::factory()->create();

        Stock::factory()->create([
            'warehouse_id' => $from->id,
            'inventory_item_id' => $item->id,
            'quantity' => 10,
        ]);

        $response = $this->postJson('/api/stock-transfers', [
            'from_warehouse_id' => $from->id,
            'to_warehouse_id' => $to->id,
            'inventory_item_id' => $item->id,
            'quantity' => 4,
        ]);

        $response->assertCreated();
        $this->assertDatabaseHas('stocks', [
            'warehouse_id' => $from->id,
            'inventory_item_id' => $item->id,
            'quantity' => 6,
        ]);
        $this->assertDatabaseHas('stocks', [
            'warehouse_id' => $to->id,
            'inventory_item_id' => $item->id,
            'quantity' => 4,
        ]);
    }
} 