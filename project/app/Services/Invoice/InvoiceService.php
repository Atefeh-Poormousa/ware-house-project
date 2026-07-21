<?php

namespace App\Services\Invoice;


use App\Models\Order;
use App\Services\Invoice\FormatInitialization\InvoiceFormatFactory;

class InvoiceService
{

    public static function invoiceData(Order $order, string $sellingType)
    {
        $invoiceObj = InvoiceFormatFactory::factory($sellingType, $order);
        return $invoiceObj->getData();
    }


}
