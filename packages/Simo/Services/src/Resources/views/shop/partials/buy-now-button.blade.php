{{--
    Buy Now button, injected next to "Add to cart" on product pages through the
    `bagisto.shop.products.view.add_to_cart.after` render event.

    It submits the same product form as "Add to cart" (same quantity and same
    selected options: installation / delivery), only with `is_buy_now` set to 1,
    so the cart API adds the product and redirects straight to the checkout.
    The native Bagisto Buy Now button stays disabled (see InstallServicesCommand)
    so the customer never sees two buy-now buttons.
--}}
<button
    type="submit"
    class="simo-buy-now"
    @click="is_buy_now=1;"
    :disabled="isStoring.buyNow || isStoring.addToCart"
>
    @lang('simo-services::app.shop.buy-now')
</button>
