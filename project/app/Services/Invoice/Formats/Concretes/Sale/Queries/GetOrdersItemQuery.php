<?php

namespace App\Services\Invoice\Formats\Concretes\Sale\Queries;

use App\Models\Order;

class GetOrdersItemQuery
{

    public function execute(Order $order)
    {
        return $order
            ->items()
            ->with(['product.category'])
            ->get();
    }
}
