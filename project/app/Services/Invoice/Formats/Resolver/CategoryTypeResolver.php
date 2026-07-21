<?php

namespace App\Services\Invoice\Formats\Resolver;

use App\Services\Invoice\Formats\Concretes\Sale\Furnitures\FurnitureService;

class CategoryTypeResolver
{
    const FURNITURE = "Furniture";

    /**
     * @param  string $categoryType
     * @return FurnitureService
     */
    public static function resolve(string $categoryType): FurnitureService
    {
        return match ($categoryType) {
            self::FURNITURE => new FurnitureService(),
            default         => throw new \InvalidArgumentException("Invalid selling type: {$categoryType}")
        };
    }

}
