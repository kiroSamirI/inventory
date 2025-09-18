<?php

namespace App\Observers;

use App\Models\Stock;
use App\Models\StockTransfer;
use Illuminate\Support\Facades\Auth;

class StockObserver
{
    public function created(Stock $stock)
    {
        // StockTransfer::create([
        //     'inventory_item_id' => $stock->inventory_item_id,
        //     'from_warehouse_id' => $stock->warehouse_id,
        //     'to_warehouse_id' => $stock->warehouse_id,
        //     'quantity' => $stock->quantity,
        //     'transfer_date' => now(),
        //     'transfer_by' => (string) (Auth::id() ?? 0),
        // ]);
    }
}
