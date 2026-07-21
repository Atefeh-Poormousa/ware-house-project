<?php

namespace App\Services\Invoice\Formats\Concretes\Sale\Furnitures\InternalServices;

use App\Models\OrderItem;
use App\Services\Invoice\Formats\Base\BaseStructureService;
use App\Services\Invoice\Formats\Concretes\Sale\Furnitures\Domain\Entities\DiningRoomServiceEntity;
use App\Services\Invoice\Formats\Contract\ItemServiceInterface;

class DiningRoomItemService extends BaseStructureService implements ItemServiceInterface
{

    public DiningRoomServiceEntity $diningRoomServiceEntity;

    public function __construct(OrderItem $item)
    {
        parent::__construct($item);
        $this->diningRoomServiceEntity = new DiningRoomServiceEntity($item);
    }

    public function getItemName(): string
    {
        return $this->diningRoomServiceEntity->getItemName();
    }


    public function getTitle(): string
    {
        return $this->diningRoomServiceEntity->getTitle();
    }

    public function getCode(): string
    {
        return $this->diningRoomServiceEntity->getCode();

    }

    public function getPrice(): float
    {
        return $this->diningRoomServiceEntity->getPrice();

    }

    public function getQuantity(): int
    {
        return $this->diningRoomServiceEntity->getQuantity();

    }

    public function getDeliveryFee(): float
    {
        return $this->diningRoomServiceEntity->getDeliveryFee();

    }

    public function calculateTotal(): float
    {
        return $this->diningRoomServiceEntity->calculateTotal();
    }

}
