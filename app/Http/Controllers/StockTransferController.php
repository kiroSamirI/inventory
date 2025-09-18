<?php

namespace App\Http\Controllers;

use App\Events\LowStockDetected;
use App\Http\Requests\StockTransferRequest;
use App\Models\InventoryItem;
use App\Models\Stock;
use App\Models\StockTransfer;
use App\Models\Warehouse;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class StockTransferController extends Controller
{
    public function store(StockTransferRequest $request): JsonResponse
    {
        $fromWarehouseId = (int) $request->input('from_warehouse_id');
        $toWarehouseId = (int) $request->input('to_warehouse_id');
        $inventoryItemId = (int) $request->input('inventory_item_id');
        $quantity = (int) $request->input('quantity');

        $result = DB::transaction(function () use ($fromWarehouseId, $toWarehouseId, $inventoryItemId, $quantity) {
            $fromStock = Stock::lockForUpdate()->firstOrCreate([
                'warehouse_id' => $fromWarehouseId,
                'inventory_item_id' => $inventoryItemId,
            ], [
                'quantity' => 0,
            ]);

            if ($fromStock->quantity < $quantity) {
                abort(response()->json(['message' => 'Insufficient stock to transfer'], 422));
            }

            $toStock = Stock::lockForUpdate()->firstOrCreate([
                'warehouse_id' => $toWarehouseId,
                'inventory_item_id' => $inventoryItemId,
            ], [
                'quantity' => 0,
            ]);

            $fromStock->decrement('quantity', $quantity);
            $toStock->increment('quantity', $quantity);
            
            $transfer = StockTransfer::create([
                'from_warehouse_id' => $fromWarehouseId,
                'to_warehouse_id' => $toWarehouseId,
                'inventory_item_id' => $inventoryItemId,
                'quantity' => $quantity,
                'transfer_date' => now()->toDateTimeString(),
                'transfer_by' => (string) (Auth::id() ?? 0),
            ]);

            $lowStockThreshold = 5;
            if ($fromStock->quantity < $lowStockThreshold) {
                LowStockDetected::dispatch($inventoryItemId, $fromWarehouseId, $fromStock->quantity);
            }

            return $transfer;
        });

        return response()->json(['data' => $result], 201);
    }
} 