<?php

namespace App\Services\Invoice\Formats\Base;

use App\Models\OrderItem;
use App\Services\Invoice\DTO\FinalDataDto;

abstract class BaseStructureService
{

    public function __construct(protected OrderItem $item)
    {
    }

    public function getData(): array
    {

        $data = new FinalDataDto(
            itemName:    $this->getItemName(),
            title:       $this->getTitle(),
            code:        $this->getCode(),
            price:       $this->getPrice(),
            quantity:    $this->getQuantity(),
            deliveryFee: $this->getDeliveryFee(),
            total:       $this->calculateTotal()
        );

        return $data->toArray();

    }
}
