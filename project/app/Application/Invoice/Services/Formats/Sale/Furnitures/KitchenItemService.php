<?php

namespace App\Application\Invoice\Services\Formats\Sale\Furnitures;

use App\Domain\Invoice\Base\BaseStructureService;
use App\Domain\Invoice\Contracts\ItemServiceInterface;
use App\Domain\Invoice\Entities\Furniture\KitchenItems;
use App\Domain\Invoice\Enums\CategoriesEnum;
use App\Domain\Invoice\Rules\TotalPriceRule;
use App\Models\OrderItem;


class KitchenItemService extends BaseStructureService implements ItemServiceInterface
{

    const KITCHEN_DELIVERY_FEE = 800 ;
    const KITCHEN_MONTAGE_FEE = 2000;
    public KitchenItems $kitchenItems;

    public function __construct(public OrderItem $item)
    {
        parent::__construct($item);
        $totalPriceRule = app(TotalPriceRule::class);
        $this->kitchenItems = new KitchenItems(
            price:       $this->item?->product?->price,
            quantity:    $this->item?->quantity,
            deliveryFee: self::KITCHEN_DELIVERY_FEE,
            montageFee:  self::KITCHEN_MONTAGE_FEE,
            totalPriceRule: $totalPriceRule
        );
    }

    public function getItemName(): string
    {
        return  CategoriesEnum::KITCHEN->value;
    }

    public function getPrice(): float
    {
        return $this->kitchenItems->getPrice();

    }

    public function getQuantity(): int
    {
        return $this->kitchenItems->getQuantity();

    }

    public function getDeliveryFee(): float
    {
        return $this->kitchenItems->getDeliveryFee();

    }

    public function calculateTotal(): float
    {
        return $this->kitchenItems->calculateTotal();
    }

    public function getSpecialInstructions(): string
    {
        return $this->kitchenItems->getSpecialInstructions();
    }
}
