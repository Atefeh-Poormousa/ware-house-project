<?php

namespace App\Infrastructure\Invoice\Factories;

use App\Application\Invoice\Mapper\FurnitureServiceMapper;

class CategoryTypeFactory
{
    const FURNITURE = "Furniture";

    /**
     * @param  string $categoryType
     * @return FurnitureServiceMapper
     */
    public static function resolve(string $categoryType): FurnitureServiceMapper
    {
        return match ($categoryType) {
            self::FURNITURE => new FurnitureServiceMapper(),
            default         => throw new \InvalidArgumentException("Invalid selling type: {$categoryType}")
        };
    }

}
