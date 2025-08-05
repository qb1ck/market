<?php

namespace App\Models;

use App\Enum\PublishProductStatusEnum;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductPublication extends Model
{
    protected $fillable = [
        'product_id',
        'marketplace_id',
        'status',
        'message',
        'response',
        'published_at',
    ];

    protected $casts = [
        'status' => PublishProductStatusEnum::class,
        'response' => 'array',
        'published_at' => 'datetime',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function marketplace(): BelongsTo
    {
        return $this->belongsTo(Marketplace::class);
    }
}
