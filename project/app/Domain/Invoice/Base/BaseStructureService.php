<?php

namespace App\Domain\Invoice\Base;

use App\Models\OrderItem;
use App\Application\Invoice\DTO\FinalDataDto;

abstract class BaseStructureService
{

    public function __construct(protected OrderItem $item)
    {
    }


    public function getTitle(): string
    {
        return $this->item->product?->name;
    }

    public function getCode(): string
    {
        return $this->item->product?->code;
    }


    public function getData(): array
    {

        $data = new FinalDataDto(
            itemName:            $this->getItemName(),
            title:               $this->getTitle(),
            code:                $this->getCode(),
            price:               $this->getPrice(),
            quantity:            $this->getQuantity(),
            deliveryFee:         $this->getDeliveryFee(),
            total:               $this->calculateTotal(),
            specialInstructions: $this->getSpecialInstructions()
        );

        return $data->toArray();

    }
}
