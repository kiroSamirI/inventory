<?php

namespace Tests\Feature;

use App\Events\LowStockDetected;
use App\Models\InventoryItem;
use App\Models\Stock;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class LowStockEventTest extends TestCase
{
    use RefreshDatabase;

    public function test_low_stock_event_is_dispatched_on_transfer(): void
    {
        Event::fake([LowStockDetected::class]);

        $user = User::factory()->create();
        $this->actingAs($user);

        $from = Warehouse::factory()->create();
        $to = Warehouse::factory()->create();
        $item = InventoryItem::factory()->create();

        Stock::factory()->create([
            'warehouse_id' => $from->id,
            'inventory_item_id' => $item->id,
            'quantity' => 6,
        ]);

        $response = $this->postJson('/api/stock-transfers', [
            'from_warehouse_id' => $from->id,
            'to_warehouse_id' => $to->id,
            'inventory_item_id' => $item->id,
            'quantity' => 2,
        ]);

        $response->assertCreated();

        Event::assertDispatched(LowStockDetected::class, function ($event) use ($item, $from) {
            return $event->inventoryItemId === $item->id &&
                   $event->warehouseId === $from->id &&
                   $event->quantity === 4;
        });
    }
} 