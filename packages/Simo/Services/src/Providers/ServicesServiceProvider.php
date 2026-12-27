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
use Simo\Services\Http\Controllers\LegacyPageRedirectController;
use Simo\Services\Http\Middleware\RedirectPublicPrefix;
use Simo\Services\Http\Controllers\MinimalOnepageController;
use Simo\Services\Http\Controllers\RandomRelatedProductController;
use Simo\Services\Http\Requests\MinimalCartAddressRequest;
use Simo\Services\Http\Requests\MinimalCustomerAddressRequest;
use Simo\Services\Shipping\Carriers\FlatRate;
use Webkul\Core\Core;
use Webkul\Core\Http\Middleware\NoCacheMiddleware;
use Webkul\Shop\Http\Controllers\API\OnepageController;
use Webkul\Shop\Http\Controllers\API\ProductController;
use Webkul\Shop\Http\Controllers\PageController;
use Webkul\Shop\Http\Requests\CartAddressRequest;
use Webkul\Shop\Http\Requests\Customer\AddressRequest;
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

        /*
         * Minimal checkout: the shop address form only asks for a full
         * name, phone, city and street address, with no email field. The
         * shipping method (Flat Rate) and the payment method (Cash on
         * Delivery) are stored automatically after the address step, and
         * the order controller makes sure both are stored before the
         * order is created. The core classes are untouched; the
         * container resolves these subclasses instead, wherever the core
         * classes are type-hinted or resolved.
         */
        $this->app->bind(CartAddressRequest::class, MinimalCartAddressRequest::class);
        $this->app->bind(AddressRequest::class, MinimalCustomerAddressRequest::class);
        $this->app->bind(OnepageController::class, MinimalOnepageController::class);

        /*
         * Related products (Simo, 2026-12-12): random products from the
         * viewed product's categories on every visit, instead of the
         * core manually-linked relations (none are set up, so the
         * section was always empty). Only the related endpoint is
         * overridden; listing and up-sell stay core.
         */
        $this->app->bind(ProductController::class, RandomRelatedProductController::class);

        /*
         * Legacy demo CMS pages (Simo, 2026-12-16): the ten English-only
         * Bagisto demo pages left over from the Jemla copy permanently
         * redirect (301) to the homepage — return-policy alone carries
         * 4,211 historical external links. Every other CMS page is
         * served by core unchanged; the slug list lives in the
         * controller and removing a slug restores that page.
         */
        $this->app->bind(PageController::class, LegacyPageRedirectController::class);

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
        /*
         * Delivery rule (Simo, 2026-12-11): the Flat Rate carrier is the
         * package subclass, which charges a fixed 45 DH per order when no
         * item has installation selected, and 0 DH when any item does.
         * The shipping module reads the carrier class from this config,
         * so pointing it here replaces the rate everywhere it is
         * collected. The core carrier class itself is untouched.
         */
        config(['carriers.flatrate.class' => FlatRate::class]);

        $this->makeHeaderOfferLocaleBased();

        $this->app['router']->pushMiddlewareToGroup('web', RedirectPublicPrefix::class);

        Route::middleware(['web', 'shop'])->group(function () {
            $this->loadRoutesFrom(__DIR__.'/../Routes/shop-routes.php');
        });

        Route::group(['middleware' => ['web', 'admin', NoCacheMiddleware::class], 'prefix' => config('app.admin_url')], function () {
            $this->loadRoutesFrom(__DIR__.'/../Routes/admin-routes.php');
        });

        $this->loadTranslationsFrom(__DIR__.'/../Resources/lang', 'simo-services');

        $this->loadViewsFrom(__DIR__.'/../Resources/views', 'simo-services');

        /*
         * Minimal checkout views. These override core Shop views (address
         * form, guest + customer address steps, onepage layout, success
         * page) without touching the core files: the Simo path is checked
         * first for the `shop` namespace.
         */
        $this->app['view']->getFinder()->prependNamespace('shop', __DIR__.'/../Resources/views/overrides/shop');

        Event::listen('bagisto.shop.products.view.add_to_cart.after', function (ViewRenderEventManager $viewRenderEventManager) {
            $product = $viewRenderEventManager->getParam('product');

            if (
                ! $product
                || ! core()->getConfigData('sales.checkout.shopping_cart.cart_page')
                || ! $product->isSaleable(1)
            ) {
                return;
            }

            $viewRenderEventManager->addTemplate('simo-services::shop.partials.buy-now-button');
        });

        $this->publishes([
            __DIR__.'/../Resources/assets/images' => public_path('vendor/simo-services/images'),
            __DIR__.'/../Resources/assets/catalogues' => public_path('vendor/simo-services/catalogues'),
            __DIR__.'/../Resources/assets/css' => public_path('vendor/simo-services/css'),
        ], 'simo-services-assets');

        Event::listen('bagisto.shop.layout.head.after', function (ViewRenderEventManager $viewRenderEventManager) {
            $viewRenderEventManager->addTemplate('simo-services::shop.partials.meta-pixel');

            /*
             * Google tracking stays off until Simo creates the Google
             * accounts and enters a GTM ID in admin. The view-exists
             * check matters: addTemplate prints the template name as
             * raw text when the view file is missing on the host
             * (seen live 2026-12-27), so never register it blindly.
             */
            $gtmId = trim((string) core()->getConfigData('general.services.google.gtm_id'));

            if (
                preg_match('/^GTM-[A-Z0-9]+$/', $gtmId)
                && view()->exists('simo-services::shop.partials.google-tracking')
            ) {
                $viewRenderEventManager->addTemplate('simo-services::shop.partials.google-tracking');
            }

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
