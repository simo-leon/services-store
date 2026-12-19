<?php

use Illuminate\Support\Facades\Route;
use Simo\Services\Http\Controllers\Shop\CatalogueController;
use Simo\Services\Http\Controllers\Shop\CityController;
use Simo\Services\Http\Controllers\Shop\EstimatorController;
use Simo\Services\Http\Controllers\Shop\GuideController;
use Simo\Services\Http\Controllers\Shop\InquiryController;
use Simo\Services\Http\Controllers\Shop\PageController;
use Simo\Services\Http\Controllers\Shop\QuartierController;
use Simo\Services\Http\Controllers\Shop\ReservationController;
use Simo\Services\Http\Controllers\Shop\ServiceController;
use Simo\Services\Http\Controllers\Shop\SitemapController;

Route::get('/', [ServiceController::class, 'index'])->name('shop.home.index');

Route::group(['prefix' => 'services'], function () {
    Route::get('', [ServiceController::class, 'index'])->name('simo.services.index');

    Route::get('electricite', [ServiceController::class, 'pillarElectricite'])
        ->name('simo.services.pillar.electricite');

    Route::get('menuiserie-mdf', [ServiceController::class, 'pillarMdf'])
        ->name('simo.services.pillar.mdf');

    Route::get('amenagement-salon', [ServiceController::class, 'pillarSalon'])
        ->name('simo.services.pillar.salon');

    Route::get('climatisation', [ServiceController::class, 'pillarClimatisation'])
        ->name('simo.services.pillar.climatisation');

    Route::get('conception-maison', [ServiceController::class, 'pillarDesign'])
        ->name('simo.services.pillar.design');

    Route::get('electricite-industrielle', [ServiceController::class, 'pillarIndustrie'])
        ->name('simo.services.pillar.industrie');

    Route::get('maintenance', [ServiceController::class, 'pillarMaintenance'])
        ->name('simo.services.pillar.maintenance');

    Route::get('piscines', [ServiceController::class, 'pillarPiscines'])
        ->name('simo.services.pillar.piscines');

    Route::get('puits', [ServiceController::class, 'pillarPuits'])
        ->name('simo.services.pillar.puits');

    Route::get('{slug}', [ServiceController::class, 'show'])->name('simo.services.show');
});

Route::get('reservation', [ReservationController::class, 'create'])->name('simo.reservations.create');
Route::post('reservation', [ReservationController::class, 'store'])->middleware('throttle:10,1')->name('simo.reservations.store');
Route::get('reservation/{reference}', [ReservationController::class, 'confirmation'])->name('simo.reservations.confirmation');
Route::get('reservation/{reference}/avis', [ReservationController::class, 'review'])->name('simo.reservations.review.show');
Route::post('reservation/{reference}/avis', [ReservationController::class, 'storeReview'])->middleware('throttle:10,1')->name('simo.reservations.review.store');
Route::get('suivi', [ReservationController::class, 'track'])->name('simo.reservations.track');

Route::get('estimateur', [EstimatorController::class, 'index'])->name('simo.estimator.index');
Route::get('catalogues', [CatalogueController::class, 'index'])->name('simo.catalogues.index');

Route::post('inquiries', [InquiryController::class, 'store'])->middleware('throttle:10,1')->name('simo.inquiries.store');

Route::get('villes/{slug}', [CityController::class, 'show'])->name('simo.cities.show');
Route::get('guides/{slug}', [GuideController::class, 'show'])->name('simo.guides.show');
Route::get('quartiers/{slug}', [QuartierController::class, 'show'])->name('simo.quartiers.show');

Route::get('comment-ca-marche', [PageController::class, 'howItWorks'])->name('simo.pages.how-it-works');
Route::get('realisations', [PageController::class, 'realisations'])->name('simo.pages.realisations');
Route::get('avis', [PageController::class, 'reviews'])->name('simo.pages.reviews');
Route::get('zones-intervention', [PageController::class, 'zones'])->name('simo.pages.zones');

/*
 * Legacy demo CMS pages from the Jemla copy (Simo, 2026-12-16):
 * permanent redirects to the homepage so return-policy's 4,211
 * historical external links pass their signal there and the other
 * nine English-only demo pages stop serving stray content. The
 * matching controller binding (LegacyPageRedirectController)
 * guarantees the redirects even when these literal routes are
 * matched after core `page/{slug}`. Removing a slug here and from
 * the controller list restores that CMS page.
 */
foreach ([
    'return-policy',
    'about-us',
    'refund-policy',
    'terms-conditions',
    'terms-of-use',
    'customer-service',
    'whats-new',
    'payment-policy',
    'shipping-policy',
    'privacy-policy',
] as $legacySlug) {
    Route::redirect("page/{$legacySlug}", '/', 301)->name("simo.legacy.{$legacySlug}");
}

Route::get('sitemap.xml', [SitemapController::class, 'sitemapIndex'])->name('simo.sitemap.index');
Route::get('sitemap-services.xml', [SitemapController::class, 'index'])->name('simo.sitemap');
