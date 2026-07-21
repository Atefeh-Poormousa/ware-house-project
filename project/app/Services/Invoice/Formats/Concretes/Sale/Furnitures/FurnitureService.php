<?php

namespace App\Services\Invoice\Formats\Concretes\Sale\Furnitures;

use App\Services\Invoice\Formats\Concretes\Sale\Furnitures\Domain\Entities\FurnitureEntity;
use App\Services\Invoice\Formats\Concretes\Sale\Furnitures\InternalServices\BedroomItemService;
use App\Services\Invoice\Formats\Concretes\Sale\Furnitures\InternalServices\DiningRoomItemService;
use App\Services\Invoice\Formats\Concretes\Sale\Furnitures\InternalServices\KitchenItemService;
use App\Services\Invoice\Formats\Concretes\Sale\Furnitures\InternalServices\LivingRoomItemService;

class FurnitureService
{

    public FurnitureEntity $furnitureEntity;
    public function __construct()
    {
        $this->furnitureEntity = new FurnitureEntity();
    }

    public function itemsServiceTerm(): array
    {
        return [
            BedroomItemService::class    => fn($item) => $this->furnitureEntity->isBedroomItemService($item),
            KitchenItemService::class    => fn($item) => $this->furnitureEntity->isKitchenItemService($item),
            DiningRoomItemService::class => fn($item) => $this->furnitureEntity->isDiningRoomItemService($item),
            LivingRoomItemService::class => fn($item) => $this->furnitureEntity->isLivingRoomItemService($item),

        ];

    }


}
