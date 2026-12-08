<?php

namespace Simo\Services\Console;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;
use Simo\Services\Database\Seeders\ServicesDatabaseSeeder;
use Webkul\Core\Repositories\ChannelRepository;
use Webkul\Core\Repositories\CoreConfigRepository;

class InstallServicesCommand extends Command
{
    protected $signature = 'simo:services-install';

    protected $description = 'Install the Simo Services package: migrate the tables and seed services, cities and locales.';

    public function __construct(
        protected CoreConfigRepository $coreConfigRepository,
        protected ChannelRepository $channelRepository
    ) {
        parent::__construct();
    }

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

        $this->info('Configuration DarLux (nom, WhatsApp, téléphone, adresse, logo)…');

        $this->setBusinessConfig();
        $this->setChannelBranding();

        $this->info('Services installés. Rendez-vous sur /services.');

        return self::SUCCESS;
    }

    /**
     * Real business details given by Simo: DarLux, WhatsApp/phone 0664880065,
     * address Hay El Fellah, Casablanca.
     */
    protected function setBusinessConfig(): void
    {
        $business = [
            'general.services.business.business_name' => 'DarLux',
            'general.services.business.whatsapp_number' => '212664880065',
            'general.services.business.phone' => '0664880065',
            'general.services.business.address' => 'حي الفلاح، الدار البيضاء',
        ];

        foreach ($business as $code => $value) {
            $this->coreConfigRepository->updateOrCreate([
                'code' => $code,
                'channel_code' => 'default',
                'locale_code' => null,
            ], [
                'value' => $value,
            ]);
        }

        $this->coreConfigRepository->updateOrCreate([
            'code' => 'general.design.admin_logo.logo_image',
            'channel_code' => null,
            'locale_code' => null,
        ], [
            'value' => 'channel/darlux-logo.png',
        ]);

        $this->coreConfigRepository->updateOrCreate([
            'code' => 'general.design.admin_logo.favicon',
            'channel_code' => null,
            'locale_code' => null,
        ], [
            'value' => 'channel/darlux-logo-mark.png',
        ]);
    }

    /**
     * Copy the DarLux logo into storage and point the default channel at it,
     * so the shop header (desktop + mobile) and the favicon show the brand.
     */
    protected function setChannelBranding(): void
    {
        $sourceDir = __DIR__.'/../Resources/assets/images';

        Storage::disk('public')->put(
            'channel/darlux-logo.png',
            file_get_contents($sourceDir.'/logo.png')
        );

        Storage::disk('public')->put(
            'channel/darlux-logo-mark.png',
            file_get_contents($sourceDir.'/logo-mark.png')
        );

        $channel = $this->channelRepository->findOneByField('code', 'default');

        if (! $channel) {
            $this->warn('Default channel not found, logo not set on the channel.');

            return;
        }

        $channel->logo = 'channel/darlux-logo.png';
        $channel->favicon = 'channel/darlux-logo-mark.png';
        $channel->save();

        foreach (['ar', 'fr', 'en'] as $locale) {
            $channel->translateOrNew($locale)->logo_alt = 'DarLux';
        }

        $channel->save();
    }
}
