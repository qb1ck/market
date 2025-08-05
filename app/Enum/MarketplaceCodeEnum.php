<?php

namespace App\Enum;

enum MarketplaceCodeEnum: string
{
    case OZON = 'ozon';
    case WILDBERRIES = 'wildberries';
    case YANDEX = 'yandex';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public function displayName(): string
    {
        return match ($this) {
            self::OZON => 'Ozon',
            self::WILDBERRIES => 'Wildberries',
            self::YANDEX => 'Yandex Маркет',
        };
    }
}
