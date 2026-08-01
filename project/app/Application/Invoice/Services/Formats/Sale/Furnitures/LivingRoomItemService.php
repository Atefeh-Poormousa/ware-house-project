<?php

namespace App\Application\Invoice\Services\Formats\Sale\Furnitures;

use App\Domain\Invoice\Base\BaseStructureService;
use App\Domain\Invoice\Contracts\ItemServiceInterface;
use App\Domain\Invoice\Entities\Furniture\LivingRoomItems;
use App\Domain\Invoice\Enums\CategoriesEnum;
use App\Domain\Invoice\Rules\TotalPriceRule;
use App\Models\OrderItem;


class LivingRoomItemService extends BaseStructureService implements ItemServiceInterface
{

    const LIVINGROOM_DELIVERY_FEE = 600 ;
    const LIVINGROOM_MONTAGE_FEE = 100;
    public LivingRoomItems $livingRoomItems;

    public function __construct(OrderItem $item)
    {
        parent::__construct($item);
        $totalPriceRule = app(TotalPriceRule::class);
        $this->livingRoomItems = new LivingRoomItems(
            price:       $this->item?->product?->price,
            quantity:    $this->item?->quantity,
            deliveryFee: self::LIVINGROOM_DELIVERY_FEE,
            montageFee:  self::LIVINGROOM_MONTAGE_FEE,
            totalPriceRule: $totalPriceRule
        );
    }

    public function getItemName(): string
    {
        return CategoriesEnum::LIVING_ROOM->value;
    }

    public function getPrice(): float
    {
        return $this->livingRoomItems->getPrice();

    }

    public function getQuantity(): int
    {
        return $this->livingRoomItems->getQuantity();

    }

    public function getDeliveryFee(): float
    {
        return $this->livingRoomItems->getDeliveryFee();

    }

    public function calculateTotal(): float
    {
        return $this->livingRoomItems->calculateTotal();
    }

    public function getSpecialInstructions(): string
    {
        return $this->livingRoomItems->getSpecialInstructions();
    }
}
