<?php

namespace Tests\Unit;

use App\Models\InventoryItem;
use App\Models\Stock;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StockTransferLogicTest extends TestCase
{
    use RefreshDatabase;

    public function test_cannot_transfer_more_than_available(): void
    {
        $from = Warehouse::factory()->create();
        $to = Warehouse::factory()->create();
        $item = InventoryItem::factory()->create();

        $stock = Stock::factory()->create([
            'warehouse_id' => $from->id,
            'inventory_item_id' => $item->id,
            'quantity' => 2,
        ]);

        $this->actingAs(User::factory()->create());

        $response = $this->postJson('/api/stock-transfers', [
            'from_warehouse_id' => $from->id,
            'to_warehouse_id' => $to->id,
            'inventory_item_id' => $item->id,
            'quantity' => 3,
        ]);

        $response->assertStatus(422);
        $this->assertDatabaseHas('stocks', [
            'warehouse_id' => $from->id,
            'inventory_item_id' => $item->id,
            'quantity' => 2,
        ]);
        $this->assertDatabaseMissing('stocks', [
            'warehouse_id' => $to->id,
            'inventory_item_id' => $item->id,
        ]);
    }
} 