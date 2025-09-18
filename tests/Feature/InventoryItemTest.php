<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use App\Models\Warehouse;
use App\Models\User;
use App\Models\InventoryItem;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class InventoryItemTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    public function test_can_create_inventory_item(): void
    {
        $this->actingAs(User::factory()->create());
        $warehouse = Warehouse::factory()->create();
        $response = $this->postJson('/api/inventory-items', [
            'name' => 'Test Inventory Item',
            'sku' => 'TEST-123',
            'description' => 'Test Description',
            'price' => 100,
            'warehouse_id' => $warehouse->id,
            'image' => UploadedFile::fake()->image('test.jpg'),
        ]);

        $response->assertCreated();
        $this->assertDatabaseHas('inventory_items', [
            'name' => 'Test Inventory Item',
            'sku' => 'TEST-123',
            'description' => 'Test Description',
            'price' => 100,
        ]);
    }

    public function test_can_update_inventory_item(): void
    {
        $this->actingAs(User::factory()->create());
        $inventoryItem = InventoryItem::factory()->create();
        $response = $this->putJson('/api/inventory-items/' . $inventoryItem->id, [
            'name' => 'Updated Inventory Item',
            'sku' => 'UPDATED-123',
            'description' => 'Updated Description',
            'price' => 200,
            'image' => UploadedFile::fake()->image('test.jpg'),
        ]);

        $response->assertOk();
        $this->assertDatabaseHas('inventory_items', [
            'name' => 'Updated Inventory Item',
            'sku' => 'UPDATED-123',
            'description' => 'Updated Description',
            'price' => 200,
        ]);
    }

    public function test_can_delete_inventory_item(): void
    {
        $this->actingAs(User::factory()->create());
        $inventoryItem = InventoryItem::factory()->create();
        $response = $this->deleteJson('/api/inventory-items/' . $inventoryItem->id);

        $this->assertDatabaseMissing('inventory_items', [
            'id' => $inventoryItem->id,
        ]);
    }   

    public function test_can_get_inventory_item(): void
    {
        $this->actingAs(User::factory()->create());
        $inventoryItem = InventoryItem::factory()->create();
        $response = $this->getJson('/api/inventory-items/' . $inventoryItem->id);

        $response->assertOk();
        $this->assertDatabaseHas('inventory_items', [
            'id' => $inventoryItem->id,
        ]);
    }

    public function test_can_filter_inventory_items(): void
    {
        $this->actingAs(User::factory()->create());
        $inventoryItem = InventoryItem::factory()->create();
        $warehouse = Warehouse::factory()->create();    
        $inventoryItem2 = InventoryItem::factory()->create([
            'name' => 'Test Inventory Item 2',
            'sku' => 'TEST-124',
            'description' => 'Test Description 2',
            'price' => 200
        ]);
        $response = $this->getJson('/api/inventory-items?search=Test');
        $response->assertOk();
        $this->assertDatabaseHas('inventory_items', [
            'name' => $inventoryItem->name,
            'price' => $inventoryItem->price,
        ]);
        $response = $this->getJson('/api/inventory-items?price_range=100,200');
        $response->assertOk();
        $this->assertDatabaseHas('inventory_items', [
            'name' => $inventoryItem2->name,
        ]);
        $response = $this->getJson('/api/inventory-items?warehouse_id=' . $warehouse->id);   
        $response->assertOk();
        $this->assertDatabaseHas('inventory_items', [
            'name' => $inventoryItem2->name,
        ]);
    }
}
