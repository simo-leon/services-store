<?php

namespace Simo\Services\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class InquiryRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'regex:/^(\+212|0)(6|7)\d{8}$/'],
            'question' => ['required', 'string', 'max:1000'],
        ];
    }
}
