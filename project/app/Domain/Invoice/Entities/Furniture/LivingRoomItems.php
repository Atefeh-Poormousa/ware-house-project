<?php

namespace App\Domain\Invoice\Entities\Furniture;

use App\Domain\Invoice\Rules\TotalPriceRule;

class LivingRoomItems
{

    private const BULK_DISCOUNT = 0.5;
    private const BULK_DISCOUNT_QTY = 5;
    private const SEASONAL_DISCOUNT = 0.85;
    private const MAX_QUANTITY = 10;
    private const MIN_QUANTITY = 1;
    private const FREE_DELIVERY_THRESHOLD = 1000;
    private const WEEKEND_SURCHARGE = 1.2;
    private const MAX_DELIVERY_FEE = 1000;


    /**
     * @param float $price
     * @param int $quantity
     * @param float $deliveryFee
     * @param float $montageFee
     * @param TotalPriceRule $totalPriceRule
     */
    public function __construct
    (
        private float          $price,
        private int            $quantity,
        private float          $deliveryFee,
        private float          $montageFee,
        private TotalPriceRule $totalPriceRule
    )
    {
        $this->validate();
    }

    private function validate(): void
    {
        if ($this->price <= 0) {
            throw new \DomainException('Price must be greater than zero');
        }
        if ($this->quantity <= 0) {
            throw new \DomainException('Quantity must be at least 1');
        }
    }



    public function getPrice(): float
    {
        $price = $this->price;

        if ($this->quantity >= self::BULK_DISCOUNT_QTY) {
            $price *= self::BULK_DISCOUNT; // 10% bulk discount
        }

        if ($this->isSeasonalDiscountActive()) {
            $price *= self::SEASONAL_DISCOUNT; // 15% seasonal discount
        }

        return max(0, $price);
    }


    public function getQuantity(): int
    {
        if ($this->quantity < self::MIN_QUANTITY) {
            throw new \DomainException('quantity must be greater than zero');
        }

        if ($this->quantity > self::MAX_QUANTITY) {
            return self::MAX_QUANTITY;
        }

        return $this->quantity;
    }

    public function getDeliveryFee(): float
    {
        $subtotal = $this->quantity;

        // Free delivery for large orders
        if ($subtotal > self::FREE_DELIVERY_THRESHOLD) {
            return 0;
        }

        $fee = $this->deliveryFee;
        if ($this->isWeekendDelivery()) {
            $fee *= self::WEEKEND_SURCHARGE;
        }

        if ($this->isSeasonalDiscountActive()) {
            $fee *= $this->montageFee;
        }


        return round($fee, 2);
    }


    public function calculateTotal(): float
    {
        return $this->totalPriceRule
            ->execute(
                qty:         $this->getQuantity(),
                price:       $this->getPrice(),
                deliveryFee: $this->getDeliveryFee(),
                montageFee:  $this->montageFee
            );
    }

    private function isSeasonalDiscountActive(): bool
    {
        $month = (int) date('m');
        return in_array($month, [11, 12]);
    }

    private function isWeekendDelivery(): bool
    {
        $day = (int) date('N');
        return in_array($day, [6, 7]); // Saturday, Sunday
    }

    /**
     * @return string
     */
    public function getSpecialInstructions(): string
    {
        return 'Large sofas may require special handling for narrow doorways. deliveryFee:'.$this->getDeliveryFee();

    }
}
