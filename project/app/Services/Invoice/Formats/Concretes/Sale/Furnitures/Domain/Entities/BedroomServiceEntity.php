<?php

namespace App\Services\Invoice\Formats\Concretes\Sale\Furnitures\Domain\Entities;
use App\Models\OrderItem;
use App\Services\Invoice\Configs\CategoryConst as Cat;
use App\Services\Invoice\Formats\Concretes\Sale\Furnitures\Domain\Rules\TotalPriceRule;

class BedroomServiceEntity
{

    const BEDROOM_DELIVERY_FEE = 500;
    const BEDROOM_MONTAGE_FEE = 100;

    public TotalPriceRule $totalPriceRule;
    /**
     * @param OrderItem $item
     */
    public function __construct(public OrderItem $item){
       $this->totalPriceRule = new TotalPriceRule();
    }

    /**
     * @return string
     */
    public function getItemName(): string
    {
        return Cat::BEDROOM;
    }

    public function getTitle(): string
    {
       return $this->item?->product?->name;
    }

    public function getCode(): string
    {
        return $this->item?->product?->code;
    }

    public function getPrice(): float
    {
        return $this->item?->product?->price;
    }

    public function getQuantity(): int
    {
        return $this->item?->quantity;
    }

    public function getDeliveryFee(): float
    {
        return self::BEDROOM_DELIVERY_FEE;
    }

    public function calculateTotal(): float
    {
       return $this->totalPriceRule
           ->execute(
               qty:         $this->getQuantity(),
               price:       $this->getPrice(),
               deliveryFee: self::BEDROOM_DELIVERY_FEE,
               montageFee:  self::BEDROOM_MONTAGE_FEE
           );
    }
}
