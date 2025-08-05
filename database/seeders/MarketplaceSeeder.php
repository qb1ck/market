<?php

namespace Database\Seeders;

use App\Models\Marketplace;
use Illuminate\Database\Seeder;

class MarketplaceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            ['code' => 'ozon', 'name' => 'Ozon'],
            ['code' => 'wildberries', 'name' => 'Wildberries'],
            ['code' => 'yandex', 'name' => 'Яндекс.Маркет'],
        ];

        foreach ($data as $marketplace) {
            Marketplace::updateOrCreate(['code' => $marketplace['code']], $marketplace);
        }
    }
}
