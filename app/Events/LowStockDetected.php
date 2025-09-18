<?php

namespace App\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class LowStockDetected
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public int $inventoryItemId;
    public int $warehouseId;
    public int $quantity;

    public function __construct(int $inventoryItemId, int $warehouseId, int $quantity)
    {
        $this->inventoryItemId = $inventoryItemId;
        $this->warehouseId = $warehouseId;
        $this->quantity = $quantity;
    }
} 