<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Warehouse extends Model
{
    use HasFactory;
    protected $fillable = ['name', 'address', 'longitude', 'latitude'];

    public function inventoryItems()
    {
        return $this->belongsToMany(InventoryItem::class, 'stocks', 'warehouse_id', 'inventory_item_id');
    }
    
}
