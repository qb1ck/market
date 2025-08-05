<?php

namespace App\Services;

use App\Models\ProductMarketplace;

class PriceCalculatorService
{
    /**
     * Рассчитывает цену с учетом коэффициентов.
     * Если коэффициент меньше или равен нулю — используется значение по умолчанию.
     */
    public function calculate(int|float $basePrice, ?ProductMarketplace $productMarketplace = null): int|float
    {
        $priceCoefficient = $productMarketplace->price_coefficient;

        if (!$priceCoefficient) {
            $priceCoefficient = config('marketplaces.coefficients.' . $productMarketplace->marketplace->code);
        }

        if (!$priceCoefficient) {
            $priceCoefficient = config('marketplaces.default_coefficient');
        }

        return round($basePrice * $priceCoefficient, 2);
    }
}
