<?php

namespace App\Providers;

use App\Events\LowStockDetected;
use App\Listeners\NotifyAdminOfLowStock;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        LowStockDetected::class => [
            NotifyAdminOfLowStock::class,
        ],
    ];
} 