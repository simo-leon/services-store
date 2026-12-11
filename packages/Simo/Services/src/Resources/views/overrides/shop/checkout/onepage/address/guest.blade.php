{{--
    Guest checkout address step. This overrides the Bagisto core view
    `shop::checkout.onepage.address.guest` (registered through
    `prependNamespace('shop', ...)` in the Simo service provider; the core
    file itself is untouched).

    Compared to the core view, there is a single address section: the heading
    says "Delivery address" instead of "Billing address", and the
    "use billing address for shipping" checkbox is gone — the delivery
    address is always the one the customer just typed, so the separate
    shipping address form never shows. After the address is stored, the
    shipping method (Flat Rate) and the payment method (Cash on Delivery)
    are stored automatically and the order is placed right away: the
    button on this step is the place-order button, so there is one click
    from the address form to the order, and no separate review step.
    The shipping and payment sections stay hidden.
--}}
{!! view_render_event('bagisto.shop.checkout.onepage.address.guest.before') !!}

<!-- Guest Address Vue Component -->
<v-checkout-address-guest
    :cart="cart"
    :current-step="currentStep"
    @processing="stepForward"
    @processed="stepProcessed"
></v-checkout-address-guest>

{!! view_render_event('bagisto.shop.checkout.onepage.address.guest.after') !!}

@include('shop::checkout.onepage.address.form')

@pushOnce('scripts')
    <script
        type="text/x-template"
        id="v-checkout-address-guest-template"
    >
        <!-- Address Form -->
        <x-shop::form
            v-slot="{ meta, errors, handleSubmit }"
            as="div"
        >
            <form
                @submit="handleSubmit($event, addAddress)"
                @input="handleAddressChange"
            >
                <!-- Delivery Address -->
                <div class="mb-4">
                    {!! view_render_event('bagisto.shop.checkout.onepage.address.guest.billing.before') !!}

                    <!-- Delivery Address Header -->
                    <div class="flex items-center justify-between">
                        <h2 class="text-xl font-medium max-md:text-lg max-sm:text-base">
                            @lang('simo-services::app.shop.checkout.delivery-address')
                        </h2>
                    </div>

                    <!-- Delivery Address Form -->
                    <v-checkout-address-form
                        control-name="billing"
                        :address="cart.billing_address || undefined"
                    ></v-checkout-address-form>

                    {!! view_render_event('bagisto.shop.checkout.onepage.address.guest.billing.after') !!}
                </div>

                <!-- Address Updated Notice -->
                <transition
                    enter-from-class="scale-95 opacity-0"
                    enter-active-class="transform transition duration-200 ease-in-out"
                    leave-active-class="transform transition duration-200 ease-in-out"
                    leave-to-class="scale-95 opacity-0"
                >
                    <div
                        class="mt-4 flex items-start gap-3 rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900"
                        role="status"
                        v-if="isAddressUpdated"
                    >
                        <span class="icon-toast-info flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-amber-100 text-xl text-amber-800"></span>

                        <div>
                            <p class="font-medium">
                                @lang('shop::app.checkout.onepage.address.address-updated-title')
                            </p>

                            <p class="mt-1 text-amber-800">
                                <template v-if="cart.have_stockable_items">
                                    @lang('shop::app.checkout.onepage.address.address-updated-shipping-info')
                                </template>

                                <template v-else>
                                    @lang('shop::app.checkout.onepage.address.address-updated-payment-info')
                                </template>
                            </p>
                        </div>
                    </div>
                </transition>

                <!-- Place Order Button -->
                <div
                    class="mt-4 flex justify-end"
                    v-if="currentStep == 'address' || isStoring"
                >
                    <x-shop::button
                        class="primary-button rounded-2xl px-11 py-3 max-md:w-full max-md:max-w-full max-md:rounded-lg"
                        :title="trans('simo-services::app.shop.checkout.place-order')"
                        ::loading="isStoring"
                        ::disabled="isStoring"
                    />
                </div>
            </form>
        </x-shop::form>
    </script>

    <script type="module">
        app.component('v-checkout-address-guest', {
            template: '#v-checkout-address-guest-template',

            props: ['cart', 'currentStep'],

            emits: ['processing', 'processed'],

            data() {
                return {
                    useBillingAddressForShipping: true,

                    isStoring: false,

                    isAddressUpdated: false,
                }
            },

            methods: {
                addAddress(params, { setErrors }) {
                    this.isStoring = true;

                    params['billing']['use_for_shipping'] = this.useBillingAddressForShipping;

                    this.$axios.post('{{ route('shop.checkout.onepage.addresses.store') }}', params)
                        .then((response) => {
                            if (response.data.data.redirect_url) {
                                window.location.href = response.data.data.redirect_url;

                                return;
                            }

                            return this.storeShippingAndPayment();
                        })
                        .then((paymentResponse) => {
                            if (! paymentResponse) {
                                return;
                            }

                            this.isAddressUpdated = false;

                            this.$emit('processed', paymentResponse.data);

                            return this.placeOrder();
                        })
                        .catch(error => {
                            this.isStoring = false;

                            this.$emit('processing', 'address');

                            if (error.response && error.response.status == 422) {
                                setErrors(error.response.data.errors);
                            } else if (error.response && error.response.data && error.response.data.redirect_url) {
                                window.location.href = error.response.data.redirect_url;
                            } else if (error.response && error.response.data && error.response.data.message) {
                                this.$emitter.emit('add-flash', { type: 'error', message: error.response.data.message });
                            }
                        });
                },

                storeShippingAndPayment() {
                    if (! this.cart.have_stockable_items) {
                        return this.$axios.post('{{ route('shop.checkout.onepage.payment_methods.store') }}', {
                            payment: { method: 'cashondelivery' },
                        });
                    }

                    return this.$axios.post('{{ route('shop.checkout.onepage.shipping_methods.store') }}', {
                        shipping_method: 'flatrate_flatrate',
                    })
                        .then((response) => {
                            if (response.data.redirect_url) {
                                window.location.href = response.data.redirect_url;

                                return;
                            }

                            return this.$axios.post('{{ route('shop.checkout.onepage.payment_methods.store') }}', {
                                payment: { method: 'cashondelivery' },
                            });
                        });
                },

                placeOrder() {
                    return this.$axios.post('{{ route('shop.checkout.onepage.orders.store') }}')
                        .then((response) => {
                            this.isStoring = false;

                            if (response.data.data.redirect) {
                                window.location.href = response.data.data.redirect_url;
                            } else {
                                window.location.href = '{{ route('shop.checkout.onepage.success') }}';
                            }
                        });
                },

                handleAddressChange() {
                    if (this.currentStep != 'address') {
                        this.isAddressUpdated = true;
                    }

                    this.$emit('processing', 'address');
                },
            }
        });
    </script>
@endPushOnce
