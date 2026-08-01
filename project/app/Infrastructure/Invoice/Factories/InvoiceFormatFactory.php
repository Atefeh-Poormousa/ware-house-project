<?php

namespace App\Infrastructure\Invoice\Factories;


use App\Application\Invoice\Services\Formats\Sale\SaleInvoiceService;
use App\Models\Order;

class InvoiceFormatFactory
{

    const SALE = "sale";
    const RENTAL = "rental";

    public static function factory(string $sellingType, Order $order)
    {
        return match ($sellingType) {
            self::SALE   => new SaleInvoiceService($order),
//            self::RENTAL => new RentalInvoice(),
            default      => throw new \InvalidArgumentException("Invalid selling type: {$sellingType}")
        };
    }
}
