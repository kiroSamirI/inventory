<?php

namespace App\Service\InventoryItemFilters;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class PriceRange
{
    public function __construct(
        protected Request $request
    ) {}

    public function handle(Builder $query, $next): Builder
    {
        [$min, $max] = array_pad(array_map('trim', explode(',', (string) $this->request->string('price_range')->value, 2)), 2, null);

        if ($min !== null && $min !== '') {
            $query->where('price', '>=', (float) $min);
        }
        if ($max !== null && $max !== '') {
            $query->where('price', '<=', (float) $max);
        }

        return $next($query);
    }
}