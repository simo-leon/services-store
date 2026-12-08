<?php

namespace Simo\Services\Console;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Simo\Services\Database\Seeders\ServicesDatabaseSeeder;

class InstallServicesCommand extends Command
{
    protected $signature = 'simo:services-install';

    protected $description = 'Install the Simo Services package: migrate the tables and seed services, cities and locales.';

    public function handle(): int
    {
        $this->info('Migration des tables Services…');

        $this->call('migrate', ['--force' => true]);

        $this->info('Seed des services, villes et langues…');

        Artisan::call('db:seed', [
            '--class' => ServicesDatabaseSeeder::class,
            '--force' => true,
        ]);

        $this->line(Artisan::output());

        $this->info('Publication des images…');

        $this->call('vendor:publish', [
            '--tag' => 'simo-services-assets',
            '--force' => true,
        ]);

        $this->info('Services installés. Rendez-vous sur /services.');

        return self::SUCCESS;
    }
}
