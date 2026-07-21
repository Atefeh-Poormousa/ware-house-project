<?php

namespace App\Services\Invoice\FormatInitialization;


use App\Models\Order;
use App\Services\Invoice\Formats\Concretes\Sale\SaleInvoiceService;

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
