<?php

namespace App\Http\Controllers;

use App\Http\Requests\InventoryItemRequest;
use App\Http\Resources\InventoryItemResource;
use App\Models\InventoryItem;
use Illuminate\Http\Request;
use App\Service\InventoryItemFilters\Search as SearchFilter;
use App\Service\InventoryItemFilters\PriceRange as PriceRangeFilter;
use App\Service\InventoryItemFilters\Warehouse as WarehouseFilter;
use Illuminate\Support\Facades\Pipeline;

class InventoryItemController extends Controller
{
    public function index(Request $request)
    {
        $query = InventoryItem::query()
            ->withSum('stocks as total_quantity', 'quantity');

        Pipeline::send($query)
            ->through([
                SearchFilter::class,
                PriceRangeFilter::class,
                WarehouseFilter::class,
            ])
            ->thenReturn();

        $perPage = (int) $request->query('per_page', 15);
        $perPage = max(1, min($perPage, 100));

        $inventoryItems = $query->paginate($perPage)->appends($request->query());

        return InventoryItemResource::collection($inventoryItems);
    }

    public function store(InventoryItemRequest $request)
    {
        $inventoryItem = InventoryItem::create($request->all());
        return InventoryItemResource::make($inventoryItem);
    }

    public function show($id)
    {
        $inventoryItem = InventoryItem::find($id);
        return InventoryItemResource::make($inventoryItem);
    }

    public function update(InventoryItemRequest $request, $id)
    {
        $inventoryItem = InventoryItem::find($id);
        $inventoryItem->update($request->all());
        return InventoryItemResource::make($inventoryItem);
    }

    public function destroy($id)
    {
        $inventoryItem = InventoryItem::find($id);
        $inventoryItem->delete();
        return InventoryItemResource::make($inventoryItem);
    }
}
