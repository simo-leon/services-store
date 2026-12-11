<?php

namespace Simo\Services\Http\Requests;

use Webkul\Checkout\Facades\Cart;
use Webkul\Core\Rules\PhoneNumber;
use Webkul\Core\Rules\PostCode;
use Webkul\Core\Rules\StateBelongsToCountry;
use Webkul\Shop\Http\Requests\CartAddressRequest;

class MinimalCartAddressRequest extends CartAddressRequest
{
    /**
     * Minimal checkout rules: the customer only types first name, last name,
     * phone, city and street address. Email is optional, the country is
     * always Morocco (sent as a hidden field), state and postcode are not
     * asked, company name and VAT ID are not asked either.
     */
    public function rules(): array
    {
        $rules = [];

        if ($this->has('billing')) {
            $rules = array_merge($rules, $this->minimalAddressRules('billing'));
        }

        if (
            ! $this->input('billing.use_for_shipping')
            && Cart::getCart()?->haveStockableItems()
        ) {
            $rules = array_merge($rules, $this->minimalAddressRules('shipping'));
        }

        return $rules;
    }

    /**
     * Rules for one address block of the minimal checkout form.
     */
    protected function minimalAddressRules(string $addressType): array
    {
        return [
            "{$addressType}.company_name" => ['nullable'],
            "{$addressType}.first_name" => ['required'],
            "{$addressType}.last_name" => ['required'],
            "{$addressType}.email" => ['nullable', 'email'],
            "{$addressType}.address" => ['required', 'array', 'min:1'],
            "{$addressType}.city" => ['required'],
            "{$addressType}.country" => ['nullable'],
            "{$addressType}.state" => ['nullable', new StateBelongsToCountry($this->input("{$addressType}.country"))],
            "{$addressType}.postcode" => [new PostCode],
            "{$addressType}.phone" => ['required', new PhoneNumber],
        ];
    }
}
