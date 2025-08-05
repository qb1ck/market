<?php

namespace App\Services;

use App\Data\ProductPublishData;
use App\Data\ProductPublishResultData;
use App\Services\Interfaces\ProductPublisherInterface;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;
use Exception;

class OzonPublisherService implements ProductPublisherInterface
{
    private Client $client;
    private string $clientId;
    private string $apiToken;

    public function __construct()
    {
        $this->client = new Client([
            'base_uri' => 'https://api-seller.ozon.ru/',
            'timeout'  => 10.0,
        ]);

        $this->clientId = config('services.ozon.client_id');
        $this->apiToken = config('services.ozon.api_token');
    }

    public function publish(ProductPublishData $data): ProductPublishResultData
    {
        try {
            $response = $this->client->post('v1/product/import', [
                'json' => [
                    'offer_id'    => $data->offerId,
                    'category_id' => $data->categoryId,
                    'price'       => $data->price,
                    'quantity'    => $data->quantity,
                    'name'        => $data->name,
                    'description' => $data->description,
                    'images'      => $data->images,
                ],
                'headers' => [
                    'Client-Id'     => $this->clientId,
                    'Api-Key'       => $this->apiToken,
                    'Content-Type'  => 'application/json',
                ],
            ]);

            $body = json_decode($response->getBody(), true);
            return ProductPublishResultData::success(
                $data->offerId,
                $data->categoryId,
                $data->offerId,
                $body
            );
        } catch (Exception $e) {
            Log::error('Ошибка при публикации на Ozon: ' . $e->getMessage());

            return ProductPublishResultData::error(
                $e->getMessage(),
                method_exists($e, 'getResponse') ? json_decode((string)$e->getResponse()?->getBody(), true) : null
            );
        }
    }

    public function update(ProductPublishData $dto, string $externalId): ProductPublishResultData
    {
        try {
            $response = $this->client->post('v1/product/import/prices', [
                'json' => [
                    [
                        'offer_id' => $dto->offerId,
                        'price'    => $dto->price,
                    ]
                ],
                'headers' => [
                    'Client-Id'     => $this->clientId,
                    'Api-Key'       => $this->apiToken,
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
            Log::error('Ошибка при обновлении товара на Ozon: ' . $e->getMessage());

            return ProductPublishResultData::error(
                $e->getMessage(),
                method_exists($e, 'getResponse') ? json_decode((string)$e->getResponse()?->getBody(), true) : null
            );
        }
    }
}
