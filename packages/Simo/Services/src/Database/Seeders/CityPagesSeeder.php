<?php

namespace Simo\Services\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Simo\Services\Models\CityPage;

class CityPagesSeeder extends Seeder
{
    public function run(): void
    {
        $cities = require __DIR__.'/data/cities.php';

        foreach ($cities as $city) {
            CityPage::updateOrCreate(
                ['slug' => $city['slug']],
                $city
            );
        }

        DB::table('simo_city_pages')
            ->whereNotIn('slug', array_column($cities, 'slug'))
            ->delete();
    }
}
