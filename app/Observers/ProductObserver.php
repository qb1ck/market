<?php

namespace App\Observers;

use App\Jobs\UpdateProductJob;
use App\Models\Product;

class ProductObserver
{
    public function updated(Product $product): void
    {
        if ($product->isDirty(['price', 'name'])) {
            dispatch(new UpdateProductJob($product));
        }
    }
}
