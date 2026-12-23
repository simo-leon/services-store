<?php

namespace Simo\Services\Console;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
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

        $this->info('Configuration Squidlux (nom, WhatsApp, téléphone, adresse, logo)…');

        $this->setBusinessConfig();
        $this->setChannelBranding();
        $this->setFooterThemeLinks();

        $this->info('Services installés. Rendez-vous sur /services.');

        return self::SUCCESS;
    }

    /**
     * Real business details given by Simo: Squidlux, WhatsApp/phone 0645174924,
     * address Hay El Fellah, Casablanca.
     *
     * The address is locale-based (see system.php): one row per locale,
     * so the footer shows "Hay El Fellah, Casablanca" in French and
     * English instead of the Arabic text everywhere. The locale-less
     * Arabic row stays as the fallback.
     */
    protected function setBusinessConfig(): void
    {
        $business = [
            'general.services.business.business_name' => 'Squidlux',
            'general.services.business.whatsapp_number' => '212645174924',
            'general.services.business.phone' => '0645174924',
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

        $addresses = [
            'ar' => 'حي الفلاح، الدار البيضاء',
            'fr' => 'Hay El Fellah, Casablanca',
            'en' => 'Hay El Fellah, Casablanca',
        ];

        foreach ($addresses as $locale => $address) {
            $this->coreConfigRepository->updateOrCreate([
                'code' => 'general.services.business.address',
                'channel_code' => 'default',
                'locale_code' => $locale,
            ], [
                'value' => $address,
            ]);
        }

        $this->coreConfigRepository->updateOrCreate([
            'code' => 'general.services.business.address',
            'channel_code' => 'default',
            'locale_code' => null,
        ], [
            'value' => $addresses['ar'],
        ]);

        $this->coreConfigRepository->updateOrCreate([
            'code' => 'general.design.admin_logo.logo_image',
            'channel_code' => null,
            'locale_code' => null,
        ], [
            'value' => 'channel/squidlux-logo-v2.png',
        ]);

        $this->coreConfigRepository->updateOrCreate([
            'code' => 'general.design.admin_logo.favicon',
            'channel_code' => null,
            'locale_code' => null,
        ], [
            'value' => 'channel/squidlux-logo-mark-v2.png',
        ]);

        /*
         * The native Bagisto Buy Now button stays off: the shop shows the
         * Simo package's own amber Buy Now button next to "Add to cart"
         * instead, so the customer never sees two buy-now buttons.
         */
        $this->coreConfigRepository->updateOrCreate([
            'code' => 'catalog.products.storefront.buy_now_button_display',
            'channel_code' => 'default',
            'locale_code' => null,
        ], [
            'value' => '0',
        ]);

        $headerOffers = [
            'fr' => [
                'title' => 'Devis écrit sous 24 h · Paiement à la livraison —',
                'redirection_title' => 'Réserver une visite',
            ],
            'ar' => [
                'title' => 'عرض سعر مكتوب خلال 24 ساعة · الدفع عند التسليم —',
                'redirection_title' => 'احجز زيارة',
            ],
            'en' => [
                'title' => 'Written quote within 24h · Pay on delivery —',
                'redirection_title' => 'Book a visit',
            ],
        ];

        foreach ($headerOffers as $locale => $offer) {
            $this->coreConfigRepository->updateOrCreate([
                'code' => 'general.content.header_offer.title',
                'channel_code' => 'default',
                'locale_code' => $locale,
            ], [
                'value' => $offer['title'],
            ]);

            $this->coreConfigRepository->updateOrCreate([
                'code' => 'general.content.header_offer.redirection_title',
                'channel_code' => 'default',
                'locale_code' => $locale,
            ], [
                'value' => $offer['redirection_title'],
            ]);

            $this->coreConfigRepository->updateOrCreate([
                'code' => 'general.content.header_offer.redirection_link',
                'channel_code' => 'default',
                'locale_code' => $locale,
            ], [
                'value' => '/reservation',
            ]);
        }
    }

    /**
     * Copy the Squidlux logo into storage and point the default channel at it,
     * so the shop header (desktop + mobile) and the favicon show the brand.
     */
    protected function setChannelBranding(): void
    {
        $sourceDir = __DIR__.'/../Resources/assets/images';

        Storage::disk('public')->put(
            'channel/squidlux-logo-v2.png',
            file_get_contents($sourceDir.'/logo.png')
        );

        Storage::disk('public')->put(
            'channel/squidlux-logo-mark-v2.png',
            file_get_contents($sourceDir.'/logo-mark.png')
        );

        $channel = $this->channelRepository->findOneByField('code', 'default');

        if (! $channel) {
            $this->warn('Default channel not found, logo not set on the channel.');

            return;
        }

        $channel->logo = 'channel/squidlux-logo-v2.png';
        $channel->favicon = 'channel/squidlux-logo-mark-v2.png';
        $channel->save();

        foreach (['ar', 'fr', 'en'] as $locale) {
            $channel->translateOrNew($locale)->logo_alt = 'Squidlux';
        }

        $channel->save();
    }

    /**
     * Replace Bagisto's demo footer links and copyright with Squidlux's localized links
     * inside the original beige footer.
     */
    protected function setFooterThemeLinks(): void
    {
        $copyrights = [
            'fr' => '© '.date('Y').' Squidlux — Casablanca. Tous droits réservés.',
            'ar' => '© '.date('Y').' Squidlux — الدار البيضاء. جميع الحقوق محفوظة.',
            'en' => '© '.date('Y').' Squidlux — Casablanca. All rights reserved.',
        ];

        foreach ($copyrights as $locale => $text) {
            $this->coreConfigRepository->updateOrCreate([
                'code' => 'general.content.footer.copyright_content',
                'channel_code' => 'default',
                'locale_code' => $locale,
            ], [
                'value' => $text,
            ]);
        }

        $footerSection = DB::table('theme_sections')->where('type', 'footer_links')->first();

        if (! $footerSection) {
            return;
        }

        $columnsByLocale = [
            'fr' => [
                'column_1' => [
                    ['url' => '/', 'title' => 'Services'],
                    ['url' => '/estimateur', 'title' => 'Estimateur de devis'],
                    ['url' => '/catalogues', 'title' => 'Catalogues PDF'],
                    ['url' => '/reservation', 'title' => 'Réserver une visite'],
                    ['url' => '/suivi', 'title' => 'Suivre ma réservation'],
                ],
                'column_2' => [
                    ['url' => '/services/electricite', 'title' => 'Électricité'],
                    ['url' => '/services/menuiserie-mdf', 'title' => 'Menuiserie MDF'],
                    ['url' => '/services/climatisation', 'title' => 'Climatisation'],
                    ['url' => '/services/amenagement-salon', 'title' => 'Aménagement de salon'],
                    ['url' => '/services/conception-maison', 'title' => 'Design de maison'],
                ],
                'column_3' => [
                    ['url' => '/comment-ca-marche', 'title' => 'Comment ça marche'],
                    ['url' => '/realisations', 'title' => 'Nos réalisations'],
                    ['url' => '/zones-intervention', 'title' => 'Zones d’intervention'],
                    ['url' => '/avis', 'title' => 'Avis clients'],
                    ['url' => '/contact-us', 'title' => 'Contact'],
                ],
            ],
            'ar' => [
                'column_1' => [
                    ['url' => '/', 'title' => 'الخدمات'],
                    ['url' => '/estimateur', 'title' => 'حاسبة الثمن'],
                    ['url' => '/catalogues', 'title' => 'الكتالوجات PDF'],
                    ['url' => '/reservation', 'title' => 'احجز زيارة'],
                    ['url' => '/suivi', 'title' => 'تتبع حجزي'],
                ],
                'column_2' => [
                    ['url' => '/services/electricite', 'title' => 'الكهرباء'],
                    ['url' => '/services/menuiserie-mdf', 'title' => 'نجارة MDF'],
                    ['url' => '/services/climatisation', 'title' => 'التكييف'],
                    ['url' => '/services/amenagement-salon', 'title' => 'تجهيز الصالون'],
                    ['url' => '/services/conception-maison', 'title' => 'تصميم المنزل'],
                ],
                'column_3' => [
                    ['url' => '/comment-ca-marche', 'title' => 'كيف نعمل'],
                    ['url' => '/realisations', 'title' => 'أعمالنا'],
                    ['url' => '/zones-intervention', 'title' => 'مناطق التدخل'],
                    ['url' => '/avis', 'title' => 'آراء الزبائن'],
                    ['url' => '/contact-us', 'title' => 'اتصل بنا'],
                ],
            ],
            'en' => [
                'column_1' => [
                    ['url' => '/', 'title' => 'Services'],
                    ['url' => '/estimateur', 'title' => 'Price estimator'],
                    ['url' => '/catalogues', 'title' => 'PDF Catalogues'],
                    ['url' => '/reservation', 'title' => 'Book a visit'],
                    ['url' => '/suivi', 'title' => 'Track booking'],
                ],
                'column_2' => [
                    ['url' => '/services/electricite', 'title' => 'Electricity'],
                    ['url' => '/services/menuiserie-mdf', 'title' => 'MDF woodwork'],
                    ['url' => '/services/climatisation', 'title' => 'Air conditioning'],
                    ['url' => '/services/amenagement-salon', 'title' => 'Salon furnishing'],
                    ['url' => '/services/conception-maison', 'title' => 'Complete home design'],
                ],
                'column_3' => [
                    ['url' => '/comment-ca-marche', 'title' => 'How it works'],
                    ['url' => '/realisations', 'title' => 'Our work'],
                    ['url' => '/zones-intervention', 'title' => 'Areas we serve'],
                    ['url' => '/avis', 'title' => 'Reviews'],
                    ['url' => '/contact-us', 'title' => 'Contact'],
                ],
            ],
        ];

        foreach ($columnsByLocale as $locale => $options) {
            DB::table('theme_section_translations')->updateOrInsert(
                ['section_id' => $footerSection->id, 'locale' => $locale],
                ['options' => json_encode($options, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)]
            );
        }
    }
}
