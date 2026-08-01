<?php

namespace App\Application\Invoice\Services\Formats\Sale;

use App\Infrastructure\Invoice\Factories\CategoryTypeFactory;
use App\Models\Order;
use App\Application\Invoice\Resolver\ItemServiceResolver;
use App\Application\Invoice\Queries\GetOrdersItemQuery;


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
           $obj    = CategoryTypeFactory::resolve(categoryType: $item->product?->category?->parent?->name);
           $result = ItemServiceResolver::resolveAll(object: $obj, item: $item);
           if (!empty($result)) {
               $data[] = $result;
           }
       }

       return $data;

    }
}
