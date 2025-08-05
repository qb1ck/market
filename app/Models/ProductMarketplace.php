<?php

namespace App\Models;

use App\Enum\MarketplaceCodeEnum;
use App\Enum\PublishProductStatusEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductMarketplace extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'marketplace_id',
        'offer_id',
        'category_id',
        'price_coefficient',
        'is_published',
        'last_published_at',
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
