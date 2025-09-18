<?php
namespace App\Service\InventoryItemFilters;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class Warehouse
{
    public function __construct(
        protected Request $request
    ) {}

    public function handle(Builder $query, $next): Builder
    {
        $value = $this->request->filled('warehouse_id');
        $query->when(
            $value,
            fn ($query) => $query->whereHas('warehouses', function (Builder $q) use ($value) {
                $q->where('warehouses.id', $value);
            })
        );

        return $next($query);
    }
}