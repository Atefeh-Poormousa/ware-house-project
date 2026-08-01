<?php

namespace App\Domain\Invoice\Contracts;

interface ItemServiceInterface
{


    /**
     * @return string
     */
    public function getItemName(): string;
/**
     * @return string
     */
    public function getTitle(): string;


    /**
     * @return string
     */
    public function getCode(): string;


    /**
     * @return float
     */
    public function getPrice(): float;


    /**
     * @return int
     */
    public function getQuantity(): int;


    /**
     * @return float
     */
    public function getDeliveryFee(): float;


    /**
     * @return float
     */
    public function calculateTotal(): float;

    /**
     * @return string
     */
    public function getSpecialInstructions() : string;

}
