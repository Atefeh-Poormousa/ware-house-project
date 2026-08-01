<?php

namespace App\Application\Invoice\Mapper;
use App\Application\Invoice\Services\Formats\Sale\Furnitures\BedroomItemService;
use App\Application\Invoice\Services\Formats\Sale\Furnitures\DiningRoomItemService;
use App\Application\Invoice\Services\Formats\Sale\Furnitures\KitchenItemService;
use App\Application\Invoice\Services\Formats\Sale\Furnitures\LivingRoomItemService;
use App\Domain\Invoice\Enums\CategoriesEnum;
use App\Models\OrderItem;


class FurnitureServiceMapper
{
    public function itemsServiceTerm(): array
    {
        return [
            BedroomItemService::class    => fn($item) => $this->isBedroomItem($item),
            KitchenItemService::class    => fn($item) => $this->isKitchenItem($item),
            DiningRoomItemService::class => fn($item) => $this->isDiningRoomItem($item),
            LivingRoomItemService::class => fn($item) => $this->isLivingRoomItem($item),

        ];

    }

    private function isBedroomItem(OrderItem $item): bool
    {
        return $item->product?->category?->name === CategoriesEnum::BEDROOM->value;
    }

    private function isKitchenItem(OrderItem $item): bool
    {
        return $item->product?->category?->name === CategoriesEnum::KITCHEN->value;
    }

    private function isDiningRoomItem(OrderItem $item): bool
    {
        return $item->product?->category?->name === CategoriesEnum::DINING_ROOM->value;
    }

    private function isLivingRoomItem(OrderItem $item): bool
    {
        return $item->product?->category?->name === CategoriesEnum::BEDROOM->value;
    }


}
