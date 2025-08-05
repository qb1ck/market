<?php

namespace App\Services\Interfaces;

use App\Data\ProductPublishData;
use App\Data\ProductPublishResultData;

interface ProductPublisherInterface
{
    public function publish(ProductPublishData $data): ProductPublishResultData;

    public function update(ProductPublishData $dto, string $externalId): ProductPublishResultData;

}
