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
     * Minimal checkout rules: the customer only types a full name, phone,
     * city and street address. There is no email field, the country is
     * always Morocco (sent as a hidden field), state and postcode are not
     * asked, company name and VAT ID are not asked either. The single
     * full-name field is split into first/last name before validation.
     */
    public function prepareForValidation(): void
    {
        foreach (['billing', 'shipping'] as $addressType) {
            if (! $this->filled("{$addressType}.full_name")) {
                continue;
            }

            if (
                $this->filled("{$addressType}.first_name")
                || $this->filled("{$addressType}.last_name")
            ) {
                continue;
            }

            [$firstName, $lastName] = $this->splitFullName($this->input("{$addressType}.full_name"));

            $this->merge([
                $addressType => array_merge($this->input($addressType, []), [
                    'first_name' => $firstName,
                    'last_name' => $lastName,
                ]),
            ]);
        }
    }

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
     * Split a full name into first and last name. The first word becomes
     * the first name, the remainder the last name; a single word is used
     * for both, so the name is never lost.
     */
    protected function splitFullName(string $fullName): array
    {
        $parts = preg_split('/\s+/', trim($fullName)) ?: [];

        $firstName = array_shift($parts) ?? $fullName;

        return [$firstName, $parts ? implode(' ', $parts) : $firstName];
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
            "{$addressType}.address" => ['required', 'array', 'min:1'],
            "{$addressType}.city" => ['required'],
            "{$addressType}.country" => ['nullable'],
            "{$addressType}.state" => ['nullable', new StateBelongsToCountry($this->input("{$addressType}.country"))],
            "{$addressType}.postcode" => [new PostCode],
            "{$addressType}.phone" => ['required', new PhoneNumber],
        ];
    }
}
