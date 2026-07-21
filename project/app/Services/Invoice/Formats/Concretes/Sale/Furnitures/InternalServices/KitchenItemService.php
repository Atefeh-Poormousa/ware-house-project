<?php

namespace App\Services\Invoice\Formats\Concretes\Sale\Furnitures\InternalServices;

use App\Models\OrderItem;
use App\Services\Invoice\Formats\Base\BaseStructureService;
use App\Services\Invoice\Formats\Concretes\Sale\Furnitures\Domain\Entities\KitchenItemServiceEntity;
use App\Services\Invoice\Formats\Contract\ItemServiceInterface;

class KitchenItemService extends BaseStructureService implements ItemServiceInterface
{

    public KitchenItemServiceEntity $kitchenItemServiceEntity;

    public function __construct(OrderItem $item)
    {
        parent::__construct($item);
        $this->kitchenItemServiceEntity = new kitchenItemServiceEntity($item);
    }

    public function getItemName(): string
    {
        return $this->kitchenItemServiceEntity->getItemName();
    }


    public function getTitle(): string
    {
        return $this->kitchenItemServiceEntity->getTitle();
    }

    public function getCode(): string
    {
        return $this->kitchenItemServiceEntity->getCode();

    }

    public function getPrice(): float
    {
        return $this->kitchenItemServiceEntity->getPrice();

    }

    public function getQuantity(): int
    {
        return $this->kitchenItemServiceEntity->getQuantity();

    }

    public function getDeliveryFee(): float
    {
        return $this->kitchenItemServiceEntity->getDeliveryFee();

    }

    public function calculateTotal(): float
    {
        return $this->kitchenItemServiceEntity->calculateTotal();
    }

}
