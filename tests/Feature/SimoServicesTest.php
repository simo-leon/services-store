<?php

use Simo\Services\Models\Reservation;
use Simo\Services\Models\Service;
use Simo\Services\Repositories\ReservationRepository;
use Simo\Services\Support\PhoneHelper;
use Tests\TestCase;

uses(TestCase::class);

it('normalizes Moroccan phone numbers into WhatsApp format', function () {
    expect(PhoneHelper::normalizeWhatsApp('0664880065'))->toBe('212664880065')
        ->and(PhoneHelper::normalizeWhatsApp('+212 664-880065'))->toBe('212664880065')
        ->and(PhoneHelper::normalizeWhatsApp('00212664880065'))->toBe('212664880065')
        ->and(PhoneHelper::normalizeWhatsApp('2120664880065'))->toBe('212664880065');
});

it('renders the Squidlux home page, estimator, tracker and catalogues in fr, ar and en', function (string $locale) {
    foreach (['/', '/services', '/estimateur', '/suivi', '/catalogues', '/reservation'] as $uri) {
        $this->get("{$uri}?locale={$locale}")->assertOk();
    }
})->with(['fr', 'ar', 'en']);

it('serves translated French category tree and category page', function () {
    $this->getJson('/api/categories/tree?locale=fr')
        ->assertOk()
        ->assertJsonFragment(['name' => 'Lustres', 'slug' => 'lustres']);

    $this->get('/lustres?locale=fr')->assertOk();
});

it('pre-fills reservation form and lets clients track bookings by normalized phone', function () {
    $service = Service::query()->where('is_active', true)->firstOrFail();

    $this->get("/reservation?service={$service->slug}&city=rabat&notes=Estimation+test")
        ->assertOk()
        ->assertSee('Estimation test');

    $response = $this->post('/reservation', [
        'service_id' => $service->id,
        'service_date' => now()->addDays(2)->toDateString(),
        'time_slot' => Reservation::TIME_SLOTS[0],
        'city' => 'casablanca',
        'customer_name' => 'Karim Test',
        'phone' => '0664880065',
        'notes' => 'Test booking',
    ]);

    $reservation = Reservation::query()->latest('id')->firstOrFail();

    $response->assertRedirect(route('simo.reservations.confirmation', ['reference' => $reservation->reference]));

    $this->get('/suivi?reference='.$reservation->reference.'&phone='.urlencode('+212 664 880 065'))
        ->assertOk()
        ->assertSee($reservation->reference);

    $this->get('/suivi?reference='.$reservation->reference.'&phone=0600000000')
        ->assertOk()
        ->assertDontSee($reservation->service_label);
});

it('avoids reference collisions when an earlier reservation is deleted', function () {
    $service = Service::query()->where('is_active', true)->firstOrFail();
    $repo = app(ReservationRepository::class);

    $firstRef = $repo->nextReference();
    $first = $repo->create([
        'reference' => $firstRef,
        'service_id' => $service->id,
        'service_label' => 'Test',
        'customer_name' => 'First',
        'phone' => '0611111111',
        'city' => 'casablanca',
        'service_date' => now()->addDay()->toDateString(),
        'time_slot' => Reservation::TIME_SLOTS[0],
        'status' => 'new',
    ]);

    $secondRef = $repo->nextReference();
    $repo->create([
        'reference' => $secondRef,
        'service_id' => $service->id,
        'service_label' => 'Test',
        'customer_name' => 'Second',
        'phone' => '0622222222',
        'city' => 'casablanca',
        'service_date' => now()->addDay()->toDateString(),
        'time_slot' => Reservation::TIME_SLOTS[0],
        'status' => 'new',
    ]);

    $first->delete();

    expect($repo->nextReference())->not->toBe($secondRef);
});

it('serves a sitemap index at sitemap.xml pointing at the services sitemap', function () {
    $this->get('/sitemap.xml')
        ->assertOk()
        ->assertSee('<sitemapindex', false)
        ->assertSee('/sitemap-services.xml</loc>', false)
        ->assertSee('<lastmod>', false);
});

it('exposes every public page type in all locales in sitemap-services.xml', function () {
    $service = Service::query()->where('is_active', true)->firstOrFail();

    $response = $this->get('/sitemap-services.xml')->assertOk();

    foreach (['fr', 'ar', 'en'] as $locale) {
        $response
            ->assertSee(route('shop.home.index')."?locale={$locale}", false)
            ->assertSee("/services?locale={$locale}", false)
            ->assertSee("/services/electricite?locale={$locale}", false)
            ->assertSee("/services/{$service->slug}?locale={$locale}", false)
            ->assertSee("/villes/casablanca?locale={$locale}", false)
            ->assertSee("/guides/prix-electricien-maroc?locale={$locale}", false)
            ->assertSee("/catalogues?locale={$locale}", false)
            ->assertSee("/realisations?locale={$locale}", false)
            ->assertSee("/avis?locale={$locale}", false)
            ->assertSee("/estimateur?locale={$locale}", false)
            ->assertSee("/lustres?locale={$locale}", false)
            ->assertSee("/table-basse-mdf-dore?locale={$locale}", false);
    }

    $response
        ->assertSee('hreflang="x-default"', false)
        ->assertSee('<lastmod>', false)
        ->assertDontSee('/suivi', false)
        ->assertDontSee('/checkout', false)
        ->assertDontSee('/admin', false)
        ->assertDontSee('/customer', false);

    expect(substr_count($response->getContent(), '<loc>'))->toBeGreaterThan(300);
});

it('lists both sitemaps in robots.txt', function () {
    $robots = file_get_contents(public_path('robots.txt'));

    expect($robots)->toContain('Sitemap: https://squidlux.com/sitemap.xml')
        ->and($robots)->toContain('Sitemap: https://squidlux.com/sitemap-services.xml');
});

it('bidi-isolates thousands prices so they do not flip in Arabic RTL text', function () {
    $service = new Service(['price_from' => 2200, 'unit' => 'm2']);

    expect($service->priceLabel('ar'))->toBe("ابتداء من \u{2066}2 200\u{2069} درهم / م²")
        ->and($service->priceLabel('fr'))->toBe("À partir de \u{2066}2 200\u{2069} DH / m²")
        ->and($service->priceLabel('en'))->toBe("From \u{2066}2 200\u{2069} DH / m²");

    $small = new Service(['price_from' => 800, 'unit' => null]);

    expect($small->priceLabel('ar'))->toBe("ابتداء من \u{2066}800\u{2069} درهم");
});

it('shows real Squidlux facts instead of demo template leftovers', function () {
    $this->get('/table-basse-mdf-dore?locale=ar')
        ->assertOk()
        ->assertSee('الدفع عند الاستلام')
        ->assertSee('التوصيل 45 درهم ومجاني مع التركيب')
        ->assertDontSee('Free Shipping')
        ->assertDontSee('Emi Available')
        ->assertDontSee('email@example.com')
        ->assertSee('href="'.url('/services').'"', false);
});

it('shows category pages without the filters sidebar but keeps sorting', function (string $locale) {
    $this->get("/lustres?locale={$locale}")
        ->assertOk()
        ->assertDontSee('v-filters', false)
        ->assertDontSee('icon-filter-1', false)
        ->assertSee('icon-sort-1', false)
        ->assertSee('simo-category-grid', false);
})->with(['fr', 'ar', 'en']);

it('permanently redirects legacy demo CMS pages to the homepage', function (string $slug, string $locale) {
    $this->get("/page/{$slug}?locale={$locale}")
        ->assertStatus(301)
        ->assertRedirect('/');
})->with([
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
])->with(['fr', 'ar', 'en']);
