<?php

namespace App\Models;

use App\Enum\MarketplaceCodeEnum;
use Illuminate\Database\Eloquent\Model;


/**
 * @method static where(string $string, int $id)
 */
class Marketplace extends Model
{
    protected $fillable = ['code', 'name'];

    protected $casts = [
        'code' => MarketplaceCodeEnum::class,
    ];
}
