<?php

namespace Simo\Services\Database\Seeders;

use Illuminate\Database\Seeder;

class ServicesDatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            LocalesSeeder::class,
            ServicesSeeder::class,
            CityPagesSeeder::class,
        ]);
    }
}
