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
     * Same minimal rules as the guest checkout: the form posts a single
     * full-name field, email is optional in the address form, and
     * country/state/postcode are not asked.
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
     * The checkout address form posts one full-name field, so split it
     * before validation. A saved customer address keeps the account email
     * when the customer leaves the optional email field empty.
     */
    protected function prepareForValidation(): void
    {
        if (
            $this->filled('full_name')
            && ! $this->filled('first_name')
            && ! $this->filled('last_name')
        ) {
            [$firstName, $lastName] = $this->splitFullName($this->input('full_name'));

            $this->merge([
                'first_name' => $firstName,
                'last_name' => $lastName,
            ]);
        }

        if (! $this->filled('email')) {
            $this->merge(['email' => auth()->guard('customer')->user()?->email]);
        }
    }
}
