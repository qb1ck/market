<?php

namespace App\Data;

use App\Models\Product;
use App\Models\ProductMarketplace;
use App\Services\PriceCalculatorService;
use Spatie\LaravelData\Attributes\Validation\Min;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Data;

class ProductPublishData extends Data
{
    public function __construct(
        #[Required]
        public string $offerId,

        #[Required]
        public string $categoryId,

        #[Required, Min(0.01)]
        public float $price,

        #[Required, Min(0)]
        public int $quantity,

        #[Required]
        public string $name,

        public ?string $description = null,

        #[Required]
        public array $images,
    ) {}

    public static function fromModel(Product $product, ProductMarketplace $productMarketplace): self
    {
        $priceCalculator = app(PriceCalculatorService::class);
        $calculatedPrice = $priceCalculator->calculate($product->price, $productMarketplace);

        return new self(
            offerId: $productMarketplace->offer_id,
            categoryId: $productMarketplace->category_id ?? 'uncategorized',
            price: $calculatedPrice,
            quantity: $product->quantity,
            name: $product->name,
            description: $product->description ?? '',
            images: json_decode($product->images ?? '[]', true) ?? [],
        );
    }
}
