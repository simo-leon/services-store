<?php

namespace Simo\Services\Providers;

use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Simo\Services\Console\GenerateCataloguesCommand;
use Simo\Services\Console\GenerateLlmsTxtCommand;
use Simo\Services\Console\InstallServicesCommand;
use Simo\Services\Console\SeedTestDataCommand;
use Simo\Services\Core\LatinDigitsCore;
use Webkul\Core\Core;
use Webkul\Core\Http\Middleware\NoCacheMiddleware;
use Webkul\Theme\ViewRenderEventManager;

class ServicesServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        /*
         * Prices must render with Western (Latin) digits even in the
         * Arabic locale, while Arabic text and RTL stay unchanged.
         * Core itself is untouched: the facade resolves this subclass,
         * which only transliterates Eastern digits in formatted prices.
         */
        $this->app->singleton(Core::class, LatinDigitsCore::class);
        $this->mergeConfigFrom(
            __DIR__.'/../Config/menu.php',
            'menu.admin'
        );

        $this->mergeConfigFrom(
            __DIR__.'/../Config/acl.php',
            'acl'
        );

        $this->mergeConfigFrom(
            __DIR__.'/../Config/system.php',
            'core'
        );

        $this->commands([
            InstallServicesCommand::class,
            SeedTestDataCommand::class,
            GenerateCataloguesCommand::class,
            GenerateLlmsTxtCommand::class,
        ]);
    }

    public function boot(): void
    {
        $this->makeHeaderOfferLocaleBased();

        Route::middleware(['web', 'shop'])->group(function () {
            $this->loadRoutesFrom(__DIR__.'/../Routes/shop-routes.php');
        });

        Route::group(['middleware' => ['web', 'admin', NoCacheMiddleware::class], 'prefix' => config('app.admin_url')], function () {
            $this->loadRoutesFrom(__DIR__.'/../Routes/admin-routes.php');
        });

        $this->loadTranslationsFrom(__DIR__.'/../Resources/lang', 'simo-services');

        $this->loadViewsFrom(__DIR__.'/../Resources/views', 'simo-services');

        $this->publishes([
            __DIR__.'/../Resources/assets/images' => public_path('vendor/simo-services/images'),
            __DIR__.'/../Resources/assets/catalogues' => public_path('vendor/simo-services/catalogues'),
            __DIR__.'/../Resources/assets/css' => public_path('vendor/simo-services/css'),
        ], 'simo-services-assets');

        Event::listen('bagisto.shop.layout.head.after', function (ViewRenderEventManager $viewRenderEventManager) {
            $viewRenderEventManager->addTemplate('simo-services::shop.partials.meta-pixel');
            $viewRenderEventManager->addTemplate('simo-services::shop.partials.brand-head');
        });

        Event::listen('bagisto.shop.layout.body.after', function (ViewRenderEventManager $viewRenderEventManager) {
            $viewRenderEventManager->addTemplate('simo-services::shop.partials.whatsapp-float');
        });

        Event::listen('bagisto.shop.layout.footer.newsletter_subscription.before', function (ViewRenderEventManager $viewRenderEventManager) {
            $viewRenderEventManager->addTemplate('simo-services::shop.partials.brand-footer');
        });

        Event::listen('bagisto.shop.components.layouts.header.desktop.bottom.category.after', function (ViewRenderEventManager $viewRenderEventManager) {
            $viewRenderEventManager->addTemplate('simo-services::shop.partials.nav-catalogues', ['variant' => 'desktop']);
        });

        Event::listen('bagisto.shop.components.layouts.header.mobile.drawer.categories.after', function (ViewRenderEventManager $viewRenderEventManager) {
            $viewRenderEventManager->addTemplate('simo-services::shop.partials.nav-catalogues', ['variant' => 'mobile']);
        });
    }

    /**
     * The header announcement bar showed the French offer in every
     * locale: the core `general.content.header_offer` fields are not
     * locale-based, so the config lookup returns the first row for the
     * code (the French one) whatever the current locale is. The
     * per-locale rows already exist (written by the install command),
     * so marking the fields locale-based here — core itself untouched —
     * makes the lookup return the current locale's row, and the admin
     * form gains its locale tabs for the offer.
     */
    protected function makeHeaderOfferLocaleBased(): void
    {
        $items = config('core', []);

        foreach ($items as $index => $item) {
            if (($item['key'] ?? null) !== 'general.content.header_offer') {
                continue;
            }

            foreach ($item['fields'] as $fieldIndex => $field) {
                $items[$index]['fields'][$fieldIndex]['locale_based'] = true;
            }
        }

        config(['core' => $items]);
    }
}
