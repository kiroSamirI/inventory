<?php

namespace Tests\Feature;

use App\Models\InventoryItem;
use App\Models\Stock;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthzTransferTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_create_transfer(): void
    {
        $from = Warehouse::factory()->create();
        $to = Warehouse::factory()->create();
        $item = InventoryItem::factory()->create();

        $response = $this->postJson('/api/stock-transfers', [
            'from_warehouse_id' => $from->id,
            'to_warehouse_id' => $to->id,
            'inventory_item_id' => $item->id,
            'quantity' => 1,
        ]);

        $response->assertStatus(401);
    }

    public function test_authenticated_can_create_transfer(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $from = Warehouse::factory()->create();
        $to = Warehouse::factory()->create();
        $item = InventoryItem::factory()->create();
        Stock::factory()->create([
            'warehouse_id' => $from->id,
            'inventory_item_id' => $item->id,
            'quantity' => 2,
        ]);

        $response = $this->postJson('/api/stock-transfers', [
            'from_warehouse_id' => $from->id,
            'to_warehouse_id' => $to->id,
            'inventory_item_id' => $item->id,
            'quantity' => 1,
        ]);

        $response->assertCreated();
    }
} 