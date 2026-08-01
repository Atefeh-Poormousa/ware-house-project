<?php

namespace App\Application\Invoice\Services\Formats\Sale\Furnitures;

use App\Domain\Invoice\Base\BaseStructureService;
use App\Domain\Invoice\Contracts\ItemServiceInterface;
use App\Domain\Invoice\Entities\Furniture\BedroomItems;
use App\Domain\Invoice\Enums\CategoriesEnum;
use App\Domain\Invoice\Rules\TotalPriceRule;
use App\Models\OrderItem;


class BedroomItemService extends BaseStructureService implements ItemServiceInterface
{
    const BEDROOM_DELIVERY_FEE = 600 ;
    const BEDROOM_MONTAGE_FEE = 100;
    public BedroomItems $BedroomItems;

    public function __construct(public OrderItem $item)
    {
        parent::__construct($item);
        $totalPriceRule = app(TotalPriceRule::class);
        $this->BedroomItems = new BedroomItems(
            price:       $this->item?->product?->price,
            quantity:    $this->item?->quantity,
            deliveryFee: self::BEDROOM_DELIVERY_FEE,
            montageFee:  self::BEDROOM_MONTAGE_FEE,
            totalPriceRule: $totalPriceRule
        );
    }

    public function getItemName(): string
    {
        return CategoriesEnum::BEDROOM->value;
    }

    public function getPrice(): float
    {
        return $this->BedroomItems->getPrice();
    }

    public function getQuantity(): int
    {
        return $this->BedroomItems->getQuantity();
    }

    public function getDeliveryFee(): float
    {
        return $this->BedroomItems->getDeliveryFee();
    }

    public function calculateTotal(): float
    {
        return $this->BedroomItems->calculateTotal();
    }

    public function getSpecialInstructions(): string
    {
        return $this->BedroomItems->getSpecialInstructions();

    }
}
