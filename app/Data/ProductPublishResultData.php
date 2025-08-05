<?php

namespace App\Data;

use Spatie\LaravelData\Data;

class ProductPublishResultData extends Data
{
    public function __construct(
        public bool $success,
        public ?string $offerId,
        public ?string $categoryId,
        public ?string $externalId,
        public ?array $raw = null,
        public ?string $error = null,
    ) {}

    /**
     * Успешный результат.
     */
    public static function success(
        ?string $offerId,
        ?string $categoryId,
        ?string $externalId,
        ?array $raw = null
    ): self {
        return new self(true, $offerId, $categoryId, $externalId, $raw, null);
    }

    /**
     * Ошибка.
     */
    public static function error(string $message, ?array $raw = null): self
    {
        return new self(false, null, null, null, $raw, $message);
    }
}
