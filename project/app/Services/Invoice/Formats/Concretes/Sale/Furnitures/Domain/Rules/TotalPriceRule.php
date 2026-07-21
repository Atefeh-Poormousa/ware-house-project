<?php

namespace App\Services\Invoice\Formats\Concretes\Sale\Furnitures\Domain\Rules;

class TotalPriceRule
{

    /**
     * @param float $qty
     * @param float $price
     * @param float $deliveryFee
     * @param float $montageFee
     * @return float
     */
    public function execute(float $qty, float $price, float $deliveryFee, float $montageFee): float
    {
        return floatval(($qty * $price) + $deliveryFee + $montageFee );
    }

}
