<?php

use App\Enum\MarketplaceCodeEnum;

return [

    'default_price_coefficient' => 1.15,

    'coefficients' => [
        MarketplaceCodeEnum::OZON->value => 1.25,
        MarketplaceCodeEnum::WILDBERRIES->value => 1.12,
        MarketplaceCodeEnum::YANDEX->value => null,
    ],

];
