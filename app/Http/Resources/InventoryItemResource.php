<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class InventoryItemResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'sku' => $this->sku,
            'description' => $this->description,
            'price' => $this->when(isset($this->price), (float) $this->price),
            'quantity' => $this->when(isset($this->total_quantity), (int) $this->total_quantity),
            'image' => $this->getFirstMediaUrl('images'),
        ];
    }
}
