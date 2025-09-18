<?php

namespace Tests\Feature;

use App\Models\InventoryItem;
use App\Models\User;
use App\Models\Warehouse;
use App\Models\Stock;
use Tests\TestCase;

class StockControllerTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    public function test_can_create_stock(): void
    {
        $this->actingAs(User::factory()->create());
        $inventoryItem = InventoryItem::factory()->create();
        $warehouse = Warehouse::factory()->create();
        $response = $this->postJson('/api/stocks', [
            'inventory_item_id' => $inventoryItem->id,
            'warehouse_id' => $warehouse->id,
            'quantity' => 10,
        ]);

        $response->assertCreated();
        $this->assertDatabaseHas('stocks', [
            'inventory_item_id' => $inventoryItem->id,
            'warehouse_id' => $warehouse->id,
            'quantity' => 10,
        ]);
    }

    public function test_can_update_stock(): void
    {
        $this->actingAs(User::factory()->create());
        $stock = Stock::factory()->create();
        $response = $this->putJson('/api/stocks/' . $stock->id, [
            'inventory_item_id' => $stock->inventory_item_id,
            'warehouse_id' => $stock->warehouse_id,
            'quantity' => 20,
        ]);
        $response->assertStatus(200);
        $this->assertDatabaseHas('stocks', [
            'inventory_item_id' => $stock->inventory_item_id,
            'warehouse_id' => $stock->warehouse_id,
            'quantity' => 20,
        ]);
    }

    public function test_can_delete_stock(): void
    {
        $this->actingAs(User::factory()->create());
        $stock = Stock::factory()->create();
        $response = $this->deleteJson('/api/stocks/' . $stock->id);
        $this->assertDatabaseMissing('stocks', [
            'id' => $stock->id,
        ]);
    }

    public function test_can_list_stocks(): void
    {
        $this->actingAs(User::factory()->create());
        $stock = Stock::factory()->create();
        $response = $this->getJson('/api/stocks');
        $response->assertStatus(200);
        $this->assertDatabaseHas('stocks', [
            'id' => $stock->id,
        ]);
    }

    public function test_can_show_stock(): void
    {
        $this->actingAs(User::factory()->create());
        $stock = Stock::factory()->create();
        $response = $this->getJson('/api/stocks/' . $stock->id);
        $response->assertStatus(200);
        $this->assertDatabaseHas('stocks', [
            'id' => $stock->id,
        ]);
    }
}
