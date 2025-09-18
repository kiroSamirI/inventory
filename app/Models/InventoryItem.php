<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InventoryItem extends Model
{
    use HasFactory;
    protected $fillable = ['name', 'sku', 'description', 'price'];

    public function warehouses()
    {
        return $this->belongsToMany(Warehouse::class, 'stocks', 'inventory_item_id', 'warehouse_id');
    }

    public function stocks()
    {
        return $this->hasMany(Stock::class);
    }
}
