<?php

namespace Simo\Services\Http\Controllers;

use Webkul\Checkout\Facades\Cart;
use Webkul\Shipping\Facades\Shipping;
use Webkul\Shop\Http\Controllers\API\OnepageController;

class MinimalOnepageController extends OnepageController
{
    /**
     * Store the order. The shipping and payment sections are hidden in
     * the minimal checkout, so make sure Flat Rate shipping and Cash on
     * Delivery are stored on the cart before the core validation runs.
     * The front-end chain stores both right after the address step; this
     * is only a safety net for carts that reach place-order without them.
     *
     * The checkout also collects no email address, and the core order
     * confirmation mail crashes on a null recipient (a TypeError, which
     * the listener's catch does not catch), so the cart gets a clearly
     * marked placeholder address instead. The customer never sees it —
     * order updates go to them on WhatsApp.
     */
    public function storeOrder()
    {
        $cart = Cart::getCart();

        if ($cart && ! $cart->customer_email) {
            $cart->customer_email = 'no-email@'.parse_url((string) config('app.url'), PHP_URL_HOST);

            $cart->save();
        }

        if ($cart && $cart->haveStockableItems() && ! $cart->selected_shipping_rate) {
            if (! Cart::saveShippingMethod('flatrate_flatrate')) {
                Shipping::collectRates();

                $firstRate = Cart::getCart()->shipping_rates->first();

                if ($firstRate) {
                    Cart::saveShippingMethod($firstRate->method);
                }
            }
        }

        if ($cart && ! $cart->payment) {
            Cart::savePaymentMethod(['method' => 'cashondelivery']);
        }

        Cart::collectTotals();

        return parent::storeOrder();
    }
}
