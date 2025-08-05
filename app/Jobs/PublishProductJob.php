<?php

namespace App\Jobs;

use App\Models\Product;
use App\Services\ProductPublisherService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class PublishProductJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        private readonly Product $product,
        private readonly ?string $marketplaceCode = null
    ){}

    public function handle(ProductPublisherService $publisherService): void
    {
        $success = $publisherService->publishProduct($this->product, $this->marketplaceCode);

        if (! $success) {
            Log::warning("Публикация завершилась с ошибками. Product ID={$this->product->id}, marketplace={$this->marketplaceCode}");
        }
    }
}
