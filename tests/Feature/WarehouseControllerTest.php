<?php

namespace Tests\Feature;

use App\Models\InventoryItem;
use App\Models\User;
use App\Models\Warehouse;
use App\Models\Stock;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class WarehouseControllerTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    public function test_inventory_items_can_be_listed_with_cache(): void
    {
        $this->actingAs(User::factory()->create());
        $warehouse = Warehouse::factory()->create();
        $cacheKey = 'warehouse_inventory_' . $warehouse->id;

        $this->assertFalse(Cache::has($cacheKey));

        $response = $this->get('/api/warehouses/' . $warehouse->id . '/inventory');

        $response->assertStatus(200);

        $response = $this->get('/api/warehouses/' . $warehouse->id . '/inventory');
        $response->assertStatus(200);
        $this->assertTrue(Cache::has($cacheKey));
    }

    public function test_can_create_warehouse(): void
    {
        $this->actingAs(User::factory()->create());
        $response = $this->postJson('/api/warehouses', [
            'name' => 'Test Warehouse',
            'address' => 'Test Address',
            'longitude' => 10.0,
            'latitude' => 10.0,
        ]);
        $response->assertStatus(201);
        $this->assertDatabaseHas('warehouses', [
            'name' => 'Test Warehouse',
        ]);
    }

    public function test_can_update_warehouse(): void
    {
        $this->actingAs(User::factory()->create());
        $warehouse = Warehouse::factory()->create();
        $response = $this->putJson('/api/warehouses/' . $warehouse->id, [
            'name' => 'Updated Warehouse',
            'address' => 'Updated Address',
            'longitude' => 10.0,
            'latitude' => 10.0,
        ]);
        $response->assertStatus(200);
        $this->assertDatabaseHas('warehouses', [
            'name' => 'Updated Warehouse',
            'address' => 'Updated Address',
            'longitude' => 10.0,
            'latitude' => 10.0,
        ]);
    }

    public function test_can_delete_warehouse(): void
    {
        $this->actingAs(User::factory()->create());
        $warehouse = Warehouse::factory()->create();
        $response = $this->deleteJson('/api/warehouses/' . $warehouse->id);
        $response->assertStatus(200);
        $this->assertDatabaseMissing('warehouses', [
            'id' => $warehouse->id,
        ]);
    }

    public function test_can_list_warehouses(): void
    {
        $this->actingAs(User::factory()->create());
        Warehouse::factory()->create([
            'name' => 'Test Warehouse',
        ]);
        $response = $this->getJson('/api/warehouses');
        $response->assertStatus(200);
        $this->assertDatabaseHas('warehouses', [
            'name' => 'Test Warehouse',
        ]);
    }

    public function test_can_show_warehouse(): void
    {
        $this->actingAs(User::factory()->create());
        $warehouse = Warehouse::factory()->create([
            'name' => 'Test Warehouse',
        ]);
        $response = $this->getJson('/api/warehouses/' . $warehouse->id);
        $response->assertStatus(200);
        $this->assertDatabaseHas('warehouses', [
            'name' => 'Test Warehouse',
        ]);
    }
}
