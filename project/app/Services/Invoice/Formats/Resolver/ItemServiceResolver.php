<?php

namespace App\Services\Invoice\Formats\Resolver;

use App\Models\OrderItem;

class ItemServiceResolver
{
    public static function resolveAll($object, OrderItem $item): array
    {
        $data = array();
        foreach ($object->itemsServiceTerm() as $serviceName => $term){
            if ($term($item)){
                $serviceObj = new $serviceName($item);
                $data = $serviceObj->getdata();
            }
        }

        return $data;
    }

}
