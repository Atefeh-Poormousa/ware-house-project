<?php

namespace App\Domain\Invoice\Rules;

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
        $total =  floatval(($qty * $price) + $deliveryFee + $montageFee );
        return round($total, 2);
    }

}
