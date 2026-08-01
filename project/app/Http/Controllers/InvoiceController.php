<?php

namespace App\Http\Controllers;

use App\Application\Invoice\Services\InvoiceService;
use App\Models\Order;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{

    public function generate(Order $order, Request $request)
    {
        return InvoiceService::invoiceData($order, $request->selling_type);
    }

}
