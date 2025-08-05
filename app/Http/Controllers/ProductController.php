<?php

namespace App\Http\Controllers;

use App\Jobs\PublishProductJob;
use App\Models\Product;
use App\Services\ProductPublisherService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function __construct(
        private readonly ProductPublisherService $productPublisherService
    ) {}

    /**
     * Публикация товара на маркетплейсах через очередь
     */
    public function publish(Request $request, int $productId): JsonResponse
    {
        $request->validate(['marketplaceId' => 'required|string|exists:marketplaces,code']);
        $marketplace = $request->get('marketplace');

        $product = Product::with('productMarketplaces.marketplace')->find($productId);

        if (! $product) {
            return response()->json(['message' => "Товар с ID {$productId} не найден."], 404);
        }

        dispatch(new PublishProductJob($product, $marketplace));

        return response()->json([
            'message'     => 'Публикация товара отправлена в очередь',
            'product_id'  => $productId,
            'marketplace' => $marketplace,
        ]);
    }

    /**
     * Обновление товара на маркетплейсе (ручной)
     */
    public function update(Request $request, int $productId): JsonResponse
    {
        $marketplace = $request->get('marketplace');
        $request->validate(['marketplace' => 'string|required:exists:marketplaces,code']);

        $product = Product::query()->find($productId);

        if (! $product) {
            return response()->json(['message' => "Товар с ID {$productId} не найден."], 404);
        }

        $success = $this->productPublisherService
            ->updateProductOnMarketplace($product, $marketplace);

        return response()->json([
            'message'     => $success
                ? 'Товар успешно обновлён на маркетплейсе.'
                : 'Не удалось обновить товар на маркетплейсе.',
            'success'     => $success,
            'product_id'  => $productId,
            'marketplace' => $marketplace,
        ], $success ? 200 : 500);
    }
}
