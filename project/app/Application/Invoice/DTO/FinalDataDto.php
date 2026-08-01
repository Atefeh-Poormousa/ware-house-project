<?php

namespace App\Application\Invoice\DTO;

class FinalDataDto
{

    public function __construct(
        public readonly string $itemName,
        public readonly string $title,
        public readonly string $code,
        public readonly float  $price,
        public readonly int    $quantity,
        public readonly float  $deliveryFee,
        public readonly float  $total,
        public readonly string $specialInstructions,
    )
    {
    }

    public function toArray()
    {
        return [
            "item_name"           => $this->itemName,
            "title"               => $this->title,
            "code"                => $this->code,
            "price"               => $this->price,
            "quantity"            => $this->quantity,
            "delivery_fee"        => $this->deliveryFee,
            "total"               => $this->total,
            "specialInstructions" => $this->specialInstructions
        ];
    }
}
