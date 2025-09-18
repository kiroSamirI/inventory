<?php

namespace App\Observers;

use App\Models\Stock;
use App\Models\StockTransfer;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class StockObserver
{
    public function created(Stock $stock)
    {
        Log::info('Stock created', ['stock' => $stock]);
    }
}
