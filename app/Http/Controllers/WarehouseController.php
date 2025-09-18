<?php

namespace App\Http\Controllers;

use App\Models\Warehouse;
use App\Http\Requests\WarehouseRequest;
use App\Http\Resources\WarehouseResource;
use App\Http\Resources\InventoryItemResource;
use App\Models\InventoryItem;
use Illuminate\Support\Facades\Cache;

class WarehouseController extends Controller
{
    public function index()
    {
        $warehouses = Warehouse::query()->paginate(10);
        return WarehouseResource::collection($warehouses);
    }
    public function store(WarehouseRequest $request)
    {
        $warehouse = Warehouse::create($request->all());
        return WarehouseResource::make($warehouse);
    }
    public function show($id)
    {
        $warehouse = Warehouse::find($id);
        return WarehouseResource::make($warehouse);
    }
    public function update(WarehouseRequest $request, $id)
    {
        $warehouse = Warehouse::find($id);
        $warehouse->update($request->all());
        return WarehouseResource::make($warehouse);
    }
    public function destroy($id)
    {
        $warehouse = Warehouse::find($id);
        $warehouse->delete();
        return WarehouseResource::make($warehouse);
    }

    public function inventory($id)
    {
        $cacheKey = 'warehouse_inventory_' . $id;
        $data = Cache::remember($cacheKey, now()->addMinutes(5), function () use ($id) {
            $query = InventoryItem::query()
                ->withSum(['stocks as total_quantity' => function ($q) use ($id) {
                    $q->where('warehouse_id', $id);
                }], 'quantity');
            $items = $query->paginate(15);
            return InventoryItemResource::collection($items)->response()->getData(true);
        });

        return response()->json($data);
    }
}
