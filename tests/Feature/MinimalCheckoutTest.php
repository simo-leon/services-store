<?php

use Tests\TestCase;
use Webkul\Checkout\Models\Cart;
use Webkul\Checkout\Models\CartItem;
use Webkul\Faker\Helpers\Product as ProductFaker;
use Webkul\Sales\Models\Order;

use function Pest\Laravel\postJson;

uses(TestCase::class);

beforeEach(function () {
    $product = (new ProductFaker([
        'attributes' => [
            5 => 'new',
            26 => 'guest_checkout',
        ],

        'attribute_value' => [
            'new' => [
                'boolean_value' => true,
            ],

            'guest_checkout' => [
                'boolean_value' => true,
            ],
        ],
    ]))
        ->getSimpleProductFactory()
        ->create();

    $cart = Cart::factory()->create();

    CartItem::factory()->create([
        'cart_id' => $cart->id,
        'product_id' => $product->id,
        'sku' => $product->sku,
        'quantity' => 1,
        'name' => $product->name,
        'price' => $convertedPrice = core()->convertPrice($price = $product->price),
        'price_incl_tax' => $convertedPrice,
        'base_price' => $price,
        'base_price_incl_tax' => $price,
        'total' => $convertedPrice,
        'total_incl_tax' => $convertedPrice,
        'base_total' => $price,
        'weight' => $product->weight ?? 0,
        'total_weight' => $product->weight ?? 0,
        'base_total_weight' => $product->weight ?? 0,
        'type' => $product->type,
        'additional' => [
            'product_id' => $product->id,
            'rating' => '0',
            'is_buy_now' => '0',
            'quantity' => '1',
        ],
    ]);

    cart()->setCart($cart);

    $this->minimalAddress = fn (string $fullName = 'Simo Test'): array => [
        'full_name' => $fullName,
        'address' => ['12 Rue Test'],
        'city' => 'Casablanca',
        'country' => 'MA',
        'phone' => '0664880065',
        'use_for_shipping' => 1,
    ];
});

it('stores the address from a full name only, with no email', function () {
    postJson(route('shop.checkout.onepage.addresses.store'), [
        'billing' => ($this->minimalAddress)(),
    ])->assertOk();

    $cart = cart()->getCart()->fresh();

    expect($cart->billing_address->first_name)->toBe('Simo')
        ->and($cart->billing_address->last_name)->toBe('Test')
        ->and($cart->billing_address->email)->toBeNull()
        ->and($cart->customer_email)->toBeNull()
        ->and($cart->shipping_address->first_name)->toBe('Simo');
});

it('keeps a single-word full name for both first and last name', function () {
    postJson(route('shop.checkout.onepage.addresses.store'), [
        'billing' => ($this->minimalAddress)('Simo'),
    ])->assertOk();

    $cart = cart()->getCart()->fresh();

    expect($cart->billing_address->first_name)->toBe('Simo')
        ->and($cart->billing_address->last_name)->toBe('Simo');
});

it('rejects the minimal address when the phone is missing', function () {
    $address = ($this->minimalAddress)();

    unset($address['phone']);

    postJson(route('shop.checkout.onepage.addresses.store'), [
        'billing' => $address,
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrorFor('billing.phone');
});

it('creates a cash-on-delivery order with Flat Rate shipping when neither was stored', function () {
    postJson(route('shop.checkout.onepage.addresses.store'), [
        'billing' => ($this->minimalAddress)(),
    ])->assertOk();

    postJson(route('shop.checkout.onepage.orders.store'))
        ->assertOk()
        ->assertJsonPath('data.redirect', true)
        ->assertJsonPath('data.redirect_url', route('shop.checkout.onepage.success'));

    $order = Order::query()->latest('id')->firstOrFail();

    expect($order->shipping_method)->toBe('flatrate_flatrate')
        ->and($order->payment->method)->toBe('cashondelivery')
        ->and($order->customer_email)->toBe('no-email@'.parse_url((string) config('app.url'), PHP_URL_HOST))
        ->and($order->customer_first_name)->toBe('Simo')
        ->and($order->customer_last_name)->toBe('Test');

    expect((float) $order->grand_total)->toEqualWithDelta((float) $order->sub_total + 45.0, 0.01);
});

it('charges no delivery when an item has installation selected', function () {
    $item = cart()->getCart()->items->firstOrFail();

    $additional = $item->additional;

    $additional['formatted_customizable_options'] = [[
        'id' => 1,
        'type' => 'checkbox',
        'label' => ['ar' => 'تركيب', 'fr' => 'Installation', 'en' => 'Installation'],
        'prices' => [['id' => 1, 'label' => 'تركيب', 'price' => 30]],
        'total_price' => 30,
    ]];

    $item->additional = $additional;

    $item->save();

    postJson(route('shop.checkout.onepage.addresses.store'), [
        'billing' => ($this->minimalAddress)(),
    ])->assertOk();

    postJson(route('shop.checkout.onepage.orders.store'))->assertOk();

    $order = Order::query()->latest('id')->firstOrFail();

    expect($order->shipping_method)->toBe('flatrate_flatrate')
        ->and((float) $order->shipping_amount)->toEqualWithDelta(0.0, 0.01)
        ->and((float) $order->grand_total)->toEqualWithDelta((float) $order->sub_total, 0.01);

    $this->get(route('shop.checkout.onepage.success').'?locale=ar')
        ->assertOk()
        ->assertSee('سنتصل بك هاتفيا أو على واتساب لتحديد موعد التركيب');
});

it('charges no delivery for a mixed cart with one installation item', function () {
    $cart = cart()->getCart();

    $second = $cart->items->firstOrFail()->replicate();

    $additional = $second->additional;

    $additional['formatted_customizable_options'] = [[
        'id' => 1,
        'type' => 'checkbox',
        'label' => ['ar' => 'تركيب', 'fr' => 'Installation', 'en' => 'Installation'],
        'prices' => [['id' => 1, 'label' => 'تركيب', 'price' => 30]],
        'total_price' => 30,
    ]];

    $second->additional = $additional;

    $second->save();

    postJson(route('shop.checkout.onepage.addresses.store'), [
        'billing' => ($this->minimalAddress)(),
    ])->assertOk();

    postJson(route('shop.checkout.onepage.orders.store'))->assertOk();

    $order = Order::query()->latest('id')->firstOrFail();

    expect((float) $order->shipping_amount)->toEqualWithDelta(0.0, 0.01)
        ->and((float) $order->grand_total)->toEqualWithDelta((float) $order->sub_total, 0.01);
});

it('charges the fixed 45 DH once per order for a multi-item cart without installation', function () {
    $cart = cart()->getCart();

    $cart->items->firstOrFail()->replicate()->save();

    postJson(route('shop.checkout.onepage.addresses.store'), [
        'billing' => ($this->minimalAddress)(),
    ])->assertOk();

    postJson(route('shop.checkout.onepage.orders.store'))->assertOk();

    $order = Order::query()->latest('id')->firstOrFail();

    expect((float) $order->shipping_amount)->toEqualWithDelta(45.0, 0.01)
        ->and((float) $order->grand_total)->toEqualWithDelta((float) $order->sub_total + 45.0, 0.01);
});

it('shows WhatsApp order details on the success page and no email wording', function () {
    postJson(route('shop.checkout.onepage.addresses.store'), [
        'billing' => ($this->minimalAddress)(),
    ])->assertOk();

    postJson(route('shop.checkout.onepage.orders.store'))->assertOk();

    $order = Order::query()->latest('id')->firstOrFail();

    $this->get(route('shop.checkout.onepage.success').'?locale=ar')
        ->assertOk()
        ->assertSee('سنرسل لك تفاصيل طلبك ومعلومات التتبع على واتساب')
        ->assertSee('https://wa.me/212664880065')
        ->assertSee((string) $order->increment_id)
        ->assertDontSee('سنقوم بإرسال تفاصيل طلبك')
        ->assertDontSee('إلى بريدك الإلكتروني')
        ->assertDontSee('سنتصل بك هاتفيا');
});
