<?php

namespace App\Services\Invoice\Formats\Concretes\Sale\Furnitures\Domain\Entities;

use App\Services\Invoice\Configs\CategoryConst as C;
use App\Models\OrderItem;

class FurnitureEntity
{

    /**
     * @param OrderItem $item
     * @return bool
     */
    public function isBedroomItemService(OrderItem $item): bool
    {
        // you can check any business logic here to receive invoice to this service
        return $item->product?->category?->name === C::BEDROOM;
    }

    /**
     * @param OrderItem $item
     * @return bool
     */
    public function isKitchenItemService(OrderItem $item): bool
    {
        // you can check any business logic here to receive invoice to this service
        return $item->product?->category?->name === C::KITCHEN;
    }

    /**
     * @param OrderItem $item
     * @return bool
     */
    public function isDiningRoomItemService(OrderItem $item): bool
    {
        // you can check any business logic here to receive invoice to this service
        return $item->product?->category?->name === C::DINING_ROOM;
    }

    /**
     * @param OrderItem $item
     * @return bool
     */
    public function isLivingRoomItemService(OrderItem $item): bool
    {
        // you can check any business logic here to receive invoice to this service
        return $item->product?->category?->name === C::BEDROOM;
    }
}
