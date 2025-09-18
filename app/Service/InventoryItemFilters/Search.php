<?php

namespace App\Service\InventoryItemFilters;

use App\Models\InventoryItem;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class Search
{
    public function __construct(
        protected Request $request
    ) {}

    /**
     * Handle the filter.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @param  string  $value
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function handle(Builder $query, $next): Builder
    {
        $value = $this->request->filled('search');
        $query->when(
            $value,
            fn ($query) => $query->where(function ($query) use ($value) {   
                $query->where('name', 'like', '%' . $value . '%')
                    ->orWhere('description', 'like', '%' . $value . '%')
                    ->orWhere('sku', 'like', '%' . $value . '%');
            })
        );

        return $next($query);
    }
}