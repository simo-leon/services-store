<?php

namespace Simo\Services\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Simo\Services\Models\Reservation;
use Simo\Services\Repositories\CityPageRepository;

class ReservationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $citySlugs = app(CityPageRepository::class)
            ->getAllActiveOrdered()
            ->pluck('slug')
            ->all();

        return [
            'service_id' => ['required', Rule::exists('simo_services', 'id')->where('is_active', true)],
            'service_date' => ['required', 'date', 'after:today'],
            'time_slot' => ['required', 'in:'.implode(',', Reservation::TIME_SLOTS)],
            'city' => ['required', 'in:'.implode(',', $citySlugs)],
            'customer_name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'regex:/^(\+212|0)(6|7)\d{8}$/'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'design_files' => ['nullable', 'array', 'max:5'],
            'design_files.*' => ['file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:5120'],
        ];
    }

    public function messages(): array
    {
        return [
            'phone.regex' => trans('simo-services::app.shop.reservations.phone-invalid'),
        ];
    }
}
