<?php

namespace Gal\Models\OrderItem\Resources;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OrderItemResource extends JsonResponse
{
    public function toArray(Request $request):array {
        return [
            'product' => $this->whenLoaded('product', fn () => [
                'uuid' => $this->product->uuid,
                'name' => $this->product->name,
                'description' => $this->product->description,
            ]),
            'quantity' => $this->quantity,
            'price' => $this->unit_price,
            'size' => $this->size,
        ];
    }
}
