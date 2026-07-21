<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\Invoice\InvoiceService;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{

    public function generate(Order $order, Request $request)
    {
        return InvoiceService::invoiceData($order, $request->selling_type);
    }

}
