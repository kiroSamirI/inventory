<?php

namespace App\Listeners;

use App\Events\LowStockDetected;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class NotifyAdminOfLowStock implements ShouldQueue
{
    use InteractsWithQueue;

    public function handle(LowStockDetected $event): void
    {
        // Placeholder: log the low stock event. In production, dispatch a notification or mail.
        Log::info('Low stock detected', [
            'inventory_item_id' => $event->inventoryItemId,
            'warehouse_id' => $event->warehouseId,
            'quantity' => $event->quantity,
        ]);
    }
} 