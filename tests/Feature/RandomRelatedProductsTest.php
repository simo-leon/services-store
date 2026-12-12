<?php

use Tests\TestCase;
use Webkul\Product\Models\Product;

uses(TestCase::class);

it('returns random related products from the same categories, excluding the product itself', function () {
    $product = Product::query()->whereHas('categories')->firstOrFail();

    $sameCategoryIds = Product::query()
        ->whereHas('categories', fn ($query) => $query->whereIn('categories.id', $product->categories->pluck('id')))
        ->where('products.id', '!=', $product->id)
        ->pluck('products.id')
        ->all();

    $response = $this->getJson("/api/products/{$product->id}/related")->assertOk();

    $ids = collect($response->json('data'))->pluck('id')->all();

    expect($ids)->not->toBeEmpty()
        ->and($ids)->not->toContain($product->id)
        ->and(count($ids))->toBeLessThanOrEqual(12)
        ->and(array_slice($ids, 0, count($sameCategoryIds)))
        ->toEqualCanonicalizing($sameCategoryIds);
});

it('shows the catalogue carousel with all nine PDF cards on the home page', function () {
    $response = $this->get('/?locale=ar')->assertOk();

    $response->assertSee('data-simo-carousel', false)
        ->assertSee('data-simo-carousel-next', false)
        ->assertSee('data-simo-carousel-prev', false);

    expect(substr_count($response->getContent(), 'catalogue-'))->toBeGreaterThanOrEqual(9);
});
