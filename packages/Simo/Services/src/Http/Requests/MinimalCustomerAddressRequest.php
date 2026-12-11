<?php

namespace Simo\Services\Http\Requests;

use Webkul\Core\Rules\PhoneNumber;
use Webkul\Core\Rules\PostCode;
use Webkul\Core\Rules\StateBelongsToCountry;
use Webkul\Customer\Rules\VatIdRule;
use Webkul\Shop\Http\Requests\Customer\AddressRequest;

class MinimalCustomerAddressRequest extends AddressRequest
{
    /**
     * Same minimal rules as the guest checkout: email is optional in the
     * address form, country/state/postcode are not asked.
     */
    public function rules(): array
    {
        return [
            'company_name' => ['nullable'],
            'first_name' => ['required'],
            'last_name' => ['required'],
            'address' => ['required', 'array', 'min:1'],
            'country' => ['nullable'],
            'state' => ['nullable', new StateBelongsToCountry($this->input('country'))],
            'city' => ['required', 'string'],
            'postcode' => [new PostCode],
            'phone' => ['required', new PhoneNumber],
            'vat_id' => [(new VatIdRule)->setCountry($this->input('country'))],
            'email' => ['nullable', 'email'],
        ];
    }

    /**
     * A saved customer address keeps the account email when the customer
     * leaves the optional email field empty.
     */
    protected function prepareForValidation(): void
    {
        if (! $this->filled('email')) {
            $this->merge(['email' => auth()->guard('customer')->user()?->email]);
        }
    }
}
