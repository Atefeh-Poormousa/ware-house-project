<?php

namespace App\Services\Invoice\Formats\Concretes\Sale\Furnitures\InternalServices;

use App\Models\OrderItem;
use App\Services\Invoice\Formats\Base\BaseStructureService;
use App\Services\Invoice\Formats\Concretes\Sale\Furnitures\Domain\Entities\LivingRoomServiceEntity;
use App\Services\Invoice\Formats\Contract\ItemServiceInterface;

class LivingRoomItemService extends BaseStructureService implements ItemServiceInterface
{

    public LivingRoomServiceEntity $livingRoomServiceEntity;

    public function __construct(OrderItem $item)
    {
        parent::__construct($item);
        $this->livingRoomServiceEntity = new LivingRoomServiceEntity($item);
    }

    public function getItemName(): string
    {
        return $this->livingRoomServiceEntity->getItemName();
    }


    public function getTitle(): string
    {
        return $this->livingRoomServiceEntity->getTitle();
    }

    public function getCode(): string
    {
        return $this->livingRoomServiceEntity->getCode();

    }

    public function getPrice(): float
    {
        return $this->livingRoomServiceEntity->getPrice();

    }

    public function getQuantity(): int
    {
        return $this->livingRoomServiceEntity->getQuantity();

    }

    public function getDeliveryFee(): float
    {
        return $this->livingRoomServiceEntity->getDeliveryFee();

    }

    public function calculateTotal(): float
    {
        return $this->livingRoomServiceEntity->calculateTotal();
    }

}
