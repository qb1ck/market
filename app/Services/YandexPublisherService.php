<?php

namespace App\Services;

use App\Data\ProductPublishData;
use App\Data\ProductPublishResultData;
use App\Services\Interfaces\ProductPublisherInterface;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;
use Exception;

class YandexPublisherService implements ProductPublisherInterface
{
    private Client $client;
    private string $businessId;
    private string $apiToken;

    public function __construct()
    {
        $this->client = new Client([
            'base_uri' => 'https://api.market.yandex.ru/v2/',
        ]);

        $this->businessId = config('services.yandex.business_id');
        $this->apiToken = config('services.yandex.api_token');
    }

    public function publish(ProductPublishData $data): ProductPublishResultData
    {
        try {
            $response = $this->client->post('products', [
                'json' => [
                    'offerId'          => $data->offerId,
                    'marketCategoryId' => $data->categoryId,
                    'price'            => $data->price,
                    'quantity'         => $data->quantity,
                    'name'             => $data->name,
                    'description'      => $data->description,
                    'images'           => $data->images,
                ],
                'headers' => [
                    'Authorization' => 'Bearer ' . $this->apiToken,
                ],
            ]);

            $body = json_decode($response->getBody(), true);
            $externalId = $body['result']['product_id'] ?? null;

            return ProductPublishResultData::success(
                $data->offerId,
                $data->categoryId,
                $externalId,
                $body
            );
        } catch (Exception $e) {
            Log::error('Ошибка при публикации на Яндекс.Маркет: ' . $e->getMessage());

            return ProductPublishResultData::error(
                $e->getMessage(),
                method_exists($e, 'getResponse') ? json_decode((string)$e->getResponse()?->getBody(), true) : null
            );
        }
    }

    public function update(ProductPublishData $dto, string $externalId): ProductPublishResultData
    {
        try {
            $payload = [[
                'offerMappingId' => $externalId,
                'price'          => $dto->price,
                'name'           => $dto->name,
            ]];

            $response = $this->client->put("businesses/{$this->businessId}/offer-prices/updates", [
                'json' => $payload,
                'headers' => [
                    'Authorization' => 'Bearer ' . $this->apiToken,
                ],
            ]);

            $body = json_decode($response->getBody(), true);

            return ProductPublishResultData::success(
                $dto->offerId,
                $dto->categoryId,
                $externalId,
                $body
            );
        } catch (Exception $e) {
            Log::error('Ошибка при обновлении на Яндекс.Маркете: ' . $e->getMessage());

            return ProductPublishResultData::error(
                $e->getMessage(),
                method_exists($e, 'getResponse') ? json_decode((string)$e->getResponse()?->getBody(), true) : null
            );
        }
    }
}
