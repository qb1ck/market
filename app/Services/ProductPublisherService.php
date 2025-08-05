<?php

namespace App\Services;

use App\Data\ProductPublishData;
use App\Enum\MarketplaceCodeEnum;
use App\Enum\PublishProductStatusEnum;
use App\Models\Product;
use App\Models\ProductMarketplace;
use App\Models\ProductPublication;
use App\Services\Interfaces\ProductPublisherInterface;
use Exception;
use Illuminate\Support\Facades\Log;

class ProductPublisherService
{
    protected ProductPublisherInterface $yandexPublisher;
    protected ProductPublisherInterface $ozonPublisher;
    protected ProductPublisherInterface $wildberriesPublisher;

    public function __construct(
        YandexPublisherService      $yandexPublisher,
        OzonPublisherService        $ozonPublisher,
        WildberriesPublisherService $wildberriesPublisher
    ) {
        $this->yandexPublisher = $yandexPublisher;
        $this->ozonPublisher = $ozonPublisher;
        $this->wildberriesPublisher = $wildberriesPublisher;
    }

    /**
     * Публикация товара на всех маркетплейсах или только на указанном.
     */
    public function publishProduct(Product $product, ?string $marketplaceCode = null): bool
    {
        $productMarketplaces = $product->productMarketplaces()->with('marketplace')->get();
        $hasErrors = false;

        foreach ($productMarketplaces as $productMarketplace) {

            if ($marketplaceCode && strtolower($productMarketplace->marketplace->code->value) !== strtolower($marketplaceCode)) {
                continue;
            }

            if ($productMarketplace->is_published && $productMarketplace->last_published_at) {
                continue;
            }

            $success = $this->publishToMarketplace($product, $productMarketplace);
            if (! $success) {
                $hasErrors = true;
            }
        }

        return ! $hasErrors;
    }

    /**
     * Публикация на один маркетплейс.
     */
    public function publishToMarketplace(Product $product, ProductMarketplace $productMarketplace): bool
    {
        try {
            $publisher = $this->getPublisherForMarketplace($productMarketplace->marketplace->code->value);
            $dto = ProductPublishData::fromModel($product, $productMarketplace);
            $response = $publisher->publish($dto);

            $productMarketplace->update([
                'external_id' => $response->externalId ?? null,
                'is_published' => true,
                'last_published_at' => now(),
            ]);

            ProductPublication::query()->create([
                'product_id' => $product->id,
                'marketplace_id' => $productMarketplace->marketplace_id,
                'status' => $response->success ? PublishProductStatusEnum::SUCCESS : PublishProductStatusEnum::FAILED,
                'message' => $response->error,
                'response' => $response->raw,
                'published_at' => now(),
            ]);

            return $response->success;
        } catch (Exception $e) {
            ProductPublication::query()->create([
                'product_id' => $product->id,
                'marketplace_id' => $productMarketplace->marketplace_id,
                'status' => PublishProductStatusEnum::ERROR,
                'message' => $e->getMessage(),
                'response' => null,
                'published_at' => now(),
            ]);
            return false;
        }
    }

    public function updateProductOnMarketplace(Product $product, string $marketplaceCode): bool
    {
        $productMarketplace = $product->productMarketplaces()
            ->with('marketplace')
            ->whereHas('marketplace', fn ($q) => $q->where('code', $marketplaceCode))
            ->first();

        if (! $productMarketplace) {
            Log::warning("Marketplace '{$marketplaceCode}' не найден для продукта #{$product->id}");
            return false;
        }

        return $this->updateProductMarketplace($product, $productMarketplace);
    }

    public function updateProductMarketplace(Product $product, ProductMarketplace $productMarketplace): bool
    {
        if (! $productMarketplace->is_published || ! $productMarketplace->external_id) {
            Log::info("Продукт #{$product->id} не опубликован или не имеет external_id на {$productMarketplace->marketplace->code->value}.");
            return false;
        }

        try {
            $publisher = $this->getPublisherForMarketplace($productMarketplace->marketplace->code->value);
            $dto = ProductPublishData::fromModel($product, $productMarketplace);
            $result = $publisher->update($dto, $productMarketplace->external_id);

            ProductPublication::create([
                'product_id'     => $product->id,
                'marketplace_id' => $productMarketplace->marketplace_id,
                'status'         => $result->success ? 'updated' : 'update_failed',
                'message'        => $result->error,
                'response'       => $result->raw,
                'published_at'   => now(),
            ]);

            if (! $result->success && $this->shouldFallbackToRepublish($result->error)) {
                Log::warning("Перепубликация товара #{$product->id} на {$productMarketplace->marketplace->code->value} из-за 404");
                return $this->publishToMarketplace($product, $productMarketplace);
            }

            return $result->success;
        } catch (Exception $e) {
            ProductPublication::query()->create([
                'product_id' => $product->id,
                'marketplace_id' => $productMarketplace->marketplace_id,
                'status' => 'error',
                'message' => $e->getMessage(),
                'response' => null,
                'published_at' => now(),
            ]);
            return false;
        }
    }

    private function shouldFallbackToRepublish(?string $error): bool
    {
        return str_contains(strtolower($error ?? ''), 'not found')
            || str_contains(strtolower($error ?? ''), '404');
    }

    public function getPublisherForMarketplace(string $marketplace): ProductPublisherInterface
    {
        return match ($marketplace) {
            MarketplaceCodeEnum::YANDEX->value      => $this->yandexPublisher,
            MarketplaceCodeEnum::OZON->value        => $this->ozonPublisher,
            MarketplaceCodeEnum::WILDBERRIES->value => $this->wildberriesPublisher,
        };
    }
}
