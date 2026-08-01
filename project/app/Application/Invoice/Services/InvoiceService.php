<?php

namespace App\Application\Invoice\Services;


use App\Infrastructure\Invoice\Factories\InvoiceFormatFactory;
use App\Models\Order;

class InvoiceService
{

    public static function invoiceData(Order $order, string $sellingType)
    {
        $invoiceObj = InvoiceFormatFactory::factory($sellingType, $order);
        return $invoiceObj->getData();
    }


}
