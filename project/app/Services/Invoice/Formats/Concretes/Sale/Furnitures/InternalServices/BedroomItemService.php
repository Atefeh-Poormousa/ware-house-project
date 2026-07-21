<?php

namespace App\Services\Invoice\Formats\Concretes\Sale\Furnitures\InternalServices;

use App\Models\OrderItem;
use App\Services\Invoice\Formats\Base\BaseStructureService;
use App\Services\Invoice\Formats\Concretes\Sale\Furnitures\Domain\Entities\BedroomServiceEntity;
use App\Services\Invoice\Formats\Contract\ItemServiceInterface;

class BedroomItemService extends BaseStructureService implements ItemServiceInterface
{

    public BedroomServiceEntity $bedroomServiceEntity;

    public function __construct(OrderItem $item)
    {
        parent::__construct($item);
        $this->bedroomServiceEntity = new BedroomServiceEntity($item);
    }

    public function getItemName(): string
    {
        return $this->bedroomServiceEntity->getItemName();
    }


    public function getTitle(): string
    {
        return $this->bedroomServiceEntity->getTitle();
    }

    public function getCode(): string
    {
        return $this->bedroomServiceEntity->getCode();

    }

    public function getPrice(): float
    {
        return $this->bedroomServiceEntity->getPrice();

    }

    public function getQuantity(): int
    {
        return $this->bedroomServiceEntity->getQuantity();

    }

    public function getDeliveryFee(): float
    {
        return $this->bedroomServiceEntity->getDeliveryFee();

    }

    public function calculateTotal(): float
    {
        return $this->bedroomServiceEntity->calculateTotal();
    }
}
