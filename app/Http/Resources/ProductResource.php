<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
class ProductResource extends JsonResource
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
            'name' => json_decode($this->name),
            'price' => $this->price,
            'description' => json_decode($this->description),
            'category' => new CategoryResource($this->category),
            'inventory' => InventoryResource::collection($this->inventory),
            'created_at' => $this->created_at,
            'updated_at' =>$this->updated_at,
        ];
    }
}
