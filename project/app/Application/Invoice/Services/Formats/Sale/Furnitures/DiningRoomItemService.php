<?php

namespace App\Application\Invoice\Services\Formats\Sale\Furnitures;

use App\Domain\Invoice\Base\BaseStructureService;
use App\Domain\Invoice\Contracts\ItemServiceInterface;
use App\Domain\Invoice\Entities\Furniture\DiningRoomItems;
use App\Domain\Invoice\Enums\CategoriesEnum;
use App\Domain\Invoice\Rules\TotalPriceRule;
use App\Models\OrderItem;


class DiningRoomItemService extends BaseStructureService implements ItemServiceInterface
{

    const DININGROOM_DELIVERY_FEE = 600 ;
    const DININGROOM_MONTAGE_FEE = 100;
    public DiningRoomItems $diningRoomItems;

    public function __construct(public OrderItem $item)
    {
        parent::__construct($item);
        $totalPriceRule = app(TotalPriceRule::class);
        $this->diningRoomItems = new DiningRoomItems(
            price:       $this->item?->product?->price,
            quantity:    $this->item?->quantity,
            deliveryFee: self::DININGROOM_DELIVERY_FEE,
            montageFee:  self::DININGROOM_MONTAGE_FEE,
            totalPriceRule: $totalPriceRule
        );
    }

    public function getItemName(): string
    {
        return CategoriesEnum::DINING_ROOM->value;
    }


    public function getPrice(): float
    {
        return $this->diningRoomItems->getPrice();

    }

    public function getQuantity(): int
    {
        return $this->diningRoomItems->getQuantity();

    }

    public function getDeliveryFee(): float
    {
        return $this->diningRoomItems->getDeliveryFee();

    }

    public function calculateTotal(): float
    {
        return $this->diningRoomItems->calculateTotal();
    }

    public function getSpecialInstructions(): string
    {
        return $this->diningRoomItems->getSpecialInstructions();
    }
}
