<?php

namespace App\Services\Invoice\Formats\Concretes\Sale;

use App\Models\Order;
use App\Services\Invoice\Formats\Concretes\Sale\Queries\GetOrdersItemQuery;
use App\Services\Invoice\Formats\Resolver\CategoryTypeResolver;
use App\Services\Invoice\Formats\Resolver\ItemServiceResolver;

class SaleInvoiceService
{

    public GetOrdersItemQuery $getOrdersItemQuery;

    /**
     * @param Order $order
     */
    public function __construct(
        public Order $order
    )
    {
        $this->getOrdersItemQuery = new GetOrdersItemQuery();
    }


    /**
     * @return array
     */
    public function getData(): array
    {
       $items =  $this->getOrdersItemQuery->execute(order: $this->order);

       $data = array();
       foreach ($items as $item){
           $obj    = CategoryTypeResolver::resolve(categoryType: $item->product?->category?->parent?->name);
           $result = ItemServiceResolver::resolveAll(object: $obj, item: $item);
           if (!empty($result)) {
               $data[] = $result;
           }
       }

       return $data;

    }
}
