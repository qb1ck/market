<?php

namespace App\Services;

use App\Data\ProductPublishData;
use App\Data\ProductPublishResultData;
use App\Services\Interfaces\ProductPublisherInterface;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;
use Exception;

class WildberriesPublisherService implements ProductPublisherInterface
{
    private Client $client;
    private string $apiToken;

    public function __construct()
    {
        $this->client = new Client([
            'base_uri' => 'https://suppliers-api.wildberries.ru/',
        ]);

        $this->apiToken = config('services.wildberries.api_token');
    }

    public function publish(ProductPublishData $data): ProductPublishResultData
    {
        try {
            $response = $this->client->post('content/v1/cards/upload', [
                'json' => [[
                    'vendorCode'  => $data->offerId,
                    'subjectId'   => (int)$data->categoryId,
                    'price'       => (int)$data->price,
                    'stocks'      => [['warehouseId' => 123456, 'quantity' => $data->quantity]], // уточни warehouseId
                    'title'       => $data->name,
                    'description' => $data->description,
                    'mediaFiles'  => $data->images,
                ]],
                'headers' => [
                    'Authorization' => $this->apiToken,
                    'Content-Type'  => 'application/json',
                ],
            ]);

            $body = json_decode((string)$response->getBody(), true);
            $externalId = $body['data'][0]['nmId'] ?? null;

            return ProductPublishResultData::success(
                $data->offerId,
                $data->categoryId,
                $externalId,
                $body
            );
        } catch (Exception $e) {
            Log::error('Ошибка при публикации на Wildberries: ' . $e->getMessage());

            return ProductPublishResultData::error(
                $e->getMessage(),
                method_exists($e, 'getResponse') ? json_decode((string)$e->getResponse()?->getBody(), true) : null
            );
        }
    }

    public function update(ProductPublishData $dto, string $externalId): ProductPublishResultData
    {
        try {
            $response = $this->client->post('public/api/v1/prices', [
                'json' => [[
                    'nmId'  => (int)$externalId,
                    'price' => (int)$dto->price,
                ]],
                'headers' => [
                    'Authorization' => $this->apiToken,
                    'Content-Type'  => 'application/json',
                ],
            ]);

            return ProductPublishResultData::success(
                $dto->offerId,
                $dto->categoryId,
                $externalId,
                json_decode($response->getBody(), true)
            );
        } catch (Exception $e) {
            Log::error('Ошибка при обновлении Wildberries: ' . $e->getMessage());

            return ProductPublishResultData::error(
                $e->getMessage(),
                method_exists($e, 'getResponse') ? json_decode((string)$e->getResponse()?->getBody(), true) : null
            );
        }
    }
}
