<?php

namespace Gal\Models\Order\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'address' => $this->whenLoaded('address'),
            'payment_method' => $this->whenLoaded('paymentMethod'),
            'change_for' => $this->change_for,
            'type' => $this->type,
            'status' => $this->status,
            'total' => $this->total,
            'products' => $this->whenLoaded('products'),
        ];
    }
}
