<?php

namespace App\Jobs;

use App\Data\ProductPublishData;
use App\Models\Product;
use App\Models\ProductPublication;
use App\Services\ProductPublisherService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class UpdateProductJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        private readonly Product $product,
        private readonly ?string $marketplaceCode = null
    ) {}

    public function handle(ProductPublisherService $publisherService): void
    {
        $marketplaces = $this->product->productMarketplaces()->with('marketplace')->get();

        foreach ($marketplaces as $productMarketplace) {
            if (
                $this->marketplaceCode &&
                strtolower($productMarketplace->marketplace->code->value) !== strtolower($this->marketplaceCode)
            ) {
                continue;
            }

            $publisherService->updateProductMarketplace($this->product, $productMarketplace);
        }
    }
}
