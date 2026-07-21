<?php

namespace App\Services\Invoice\Formats\Concretes\Sale\Furnitures\Domain\Entities;
use App\Models\OrderItem;
use App\Services\Invoice\Configs\CategoryConst as Cat;
use App\Services\Invoice\Formats\Concretes\Sale\Furnitures\Domain\Rules\TotalPriceRule;

class LivingRoomServiceEntity
{

    const LIVING_ROOM_DELIVERY_FEE = 600;
    const LIVING_ROOM_MONTAGE_FEE = 200;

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
        return Cat::LIVING_ROOM;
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
        return self::LIVING_ROOM_DELIVERY_FEE;
    }

    public function calculateTotal(): float
    {
       return $this->totalPriceRule
           ->execute(
               qty:         $this->getQuantity(),
               price:       $this->getPrice(),
               deliveryFee: self::LIVING_ROOM_DELIVERY_FEE,
               montageFee:  self::LIVING_ROOM_MONTAGE_FEE
           );
    }
}
