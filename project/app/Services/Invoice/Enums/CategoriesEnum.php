<?php

namespace App\Services\Invoice\Enums;

use App\Services\Invoice\Configs\CategoryConst as C;

enum CategoriesEnum: string
{

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public static function labels(): array
    {
        return [
            C::LIVING_ROOM => 'Living Room',
            C::BEDROOM     => 'Bedroom',
            C::DINING_ROOM => 'Dining Room',
            C::KITCHEN     => 'Kitchen',
        ];
    }

    public function label(): string
    {
        return self::labels()[$this->value];
    }
}
