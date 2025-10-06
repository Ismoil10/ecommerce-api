<?php

namespace App\Http\Resources;

use App\Models\Attribute;
use App\Models\Value;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class InventoryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $result = [
            'quantity' => $this->quantity,
        ];

        return $this->getAttributes($result);
    }

    public function getAttributes(array $result): array {
        $attributes = json_decode($this->attributes);
        foreach($attributes as $v){
            
        $attr = Attribute::find($v->attribute_id);
        $value = Value::find($v->value_id);
        
        $result[$attr->name] = json_decode($value->name);
        }

        return $result;
    }
}
