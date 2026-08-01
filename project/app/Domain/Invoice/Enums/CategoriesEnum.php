<?php

namespace App\Domain\Invoice\Enums;


enum CategoriesEnum: string
{

    case  FURNITURE = 'Furniture';
    case  LIVING_ROOM = 'LivingRoom';
    case  BEDROOM     = 'Bedroom';
    case  DINING_ROOM = 'DiningRoom';
    case  KITCHEN     = 'Kitchen';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public static function labels(): array
    {
        return [
            self::LIVING_ROOM->value => 'Living Room',
            self::BEDROOM->value     => 'Bedroom',
            self::DINING_ROOM->value => 'Dining Room',
            self::KITCHEN->value     => 'Kitchen',
        ];
    }

    public function label(): string
    {
        return self::labels()[$this->value];
    }
}
