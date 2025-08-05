<?php

namespace App\Enum;

enum PublishProductStatusEnum: string
{
    case SUCCESS = 'success';
    case FAILED = 'failed';
    case ERROR = 'error';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public function displayName(): string
    {
        return match ($this) {
            self::SUCCESS => 'Success',
            self::FAILED => 'Failed',
            self::ERROR => 'Error',
        };
    }
}
