<?php

namespace App\Application\Invoice\Queries;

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
