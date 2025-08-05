<?php

namespace App\Console\Commands;

use App\Models\Product;
use App\Services\ProductPublisherService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Symfony\Component\Console\Command\Command as CommandAlias;

class UpdateProductsCommand extends Command
{
    protected $signature = 'update:products';
    protected $description = 'Обновляет опубликованные товары на всех маркетплейсах';

    public function handle(ProductPublisherService $publisher): int
    {
        $this->info('Начинаем обновление товаров на маркетплейсах...');

        $products = Product::with('productMarketplaces.marketplace')->get();

        foreach ($products as $product) {
            foreach ($product->productMarketplaces as $productMarketplace) {
                if (! $productMarketplace->is_published || ! $productMarketplace->external_id) {
                    continue;
                }

                try {
                    $success = $publisher->updateProductOnMarketplace(
                        $product,
                        $productMarketplace->marketplace->code->value
                    );

                    if (! $success) {
                        $this->warn("Обновление товара {$product->id} на {$productMarketplace->marketplace->code->value} не удалось.");
                    }
                } catch (\Throwable $e) {
                    Log::error("Ошибка обновления товара {$product->id} на маркетплейсе {$productMarketplace->marketplace->code->value}: " . $e->getMessage());
                    $this->error("Ошибка обновления товара {$product->id} — см. логи");
                }
            }
        }

        $this->info('Обновление завершено.');
        return CommandAlias::SUCCESS;
    }
}
