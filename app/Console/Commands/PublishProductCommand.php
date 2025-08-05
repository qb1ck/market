<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Jobs\PublishProductJob;
use App\Models\Product;

class PublishProductCommand extends Command
{
    protected $signature = 'publish:product {productId : ID продукта для публикации} {--marketplace=}';
    protected $description = 'Публикует продукт на выбранный маркетплейс (или все) через очередь';

    public function handle(): int
    {
        $productId = $this->argument('productId');
        $marketplace = $this->option('marketplace');

        $product = Product::with('productMarketplaces.marketplace')->find($productId);

        if (! $product) {
            $this->error("Товар с ID {$productId} не найден.");
            return self::FAILURE;
        }

        dispatch(new PublishProductJob($product, $marketplace));

        $this->info("Публикация товара отправлена в очередь (product_id={$productId}, marketplace={$marketplace}).");

        return self::SUCCESS;
    }
}
