<?php

namespace Simo\Services\Shipping\Carriers;

use Simo\Services\Support\Installation;
use Webkul\Checkout\Facades\Cart;
use Webkul\Checkout\Models\CartShippingRate;
use Webkul\Shipping\Carriers\FlatRate as CoreFlatRate;

class FlatRate extends CoreFlatRate
{
    /**
     * Fixed delivery fee for a small order: an order with no installation
     * selected on any item. Charged once per order, never per item.
     */
    protected const float SMALL_ORDER_FEE = 45.0;

    /**
     * Delivery rule (Simo, 2026-12-11): when any item in the cart has the
     * installation option selected, the order is a big order — Squidlux
     * goes to install it in person, so delivery is free. Otherwise the
     * order is small and delivery is a fixed fee per order.
     *
     * The core Flat Rate carrier is untouched: this subclass replaces
     * only the price computation, and the service provider points the
     * `flatrate` carrier at this class. The admin Flat Rate settings
     * (type and default rate) no longer apply — the fee comes from
     * SMALL_ORDER_FEE here.
     */
    public function getRate(): CartShippingRate
    {
        $cart = Cart::getCart();

        $cartShippingRate = new CartShippingRate;

        $cartShippingRate->carrier = $this->getCode();
        $cartShippingRate->carrier_title = $this->getConfigData('title');
        $cartShippingRate->method = $this->getMethod();
        $cartShippingRate->method_title = $this->getConfigData('title');
        $cartShippingRate->method_description = $this->getConfigData('description');
        $cartShippingRate->price = 0;
        $cartShippingRate->base_price = 0;

        if (! Installation::hasInstallation($cart->items ?? [])) {
            $cartShippingRate->price = core()->convertPrice(self::SMALL_ORDER_FEE);
            $cartShippingRate->base_price = self::SMALL_ORDER_FEE;
        }

        return $cartShippingRate;
    }
}
