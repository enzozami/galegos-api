<?php

namespace Gal\Models\OrderItem\DTOs;

use Illuminate\Http\Request;

final readonly class OrderItemDto
{
    public function __construct(
        public int $productId,
        public int $priceVariationId,
        public int $quantity,
        public string $productName,
        public string $size,
        public float $unitPrice,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            productId: (int) $data['product_id'],
            priceVariationId: (int) $data['price_variation_id'],
            quantity: (int) $data['quantity'],
            productName: (string) $data['product_name'],
            size: (string) $data['size'],
            unitPrice: (float) $data['unit_price'],
        );
    }

    public function toArray(): array {
        return [
            'product_id' => $this->productId,
            'price_variation_id' => $this->priceVariationId,
            'quantity' => $this->quantity,
            'product_name' => $this->productName,
            'size' => $this->size,
            'unit_price' => $this->unitPrice,
        ];
    }
}
