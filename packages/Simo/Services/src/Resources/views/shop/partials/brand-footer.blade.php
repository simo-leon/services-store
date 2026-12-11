@php
    $business = \Simo\Services\Support\PhoneHelper::businessConfig();
    $telHref = '+'.ltrim($business['whatsapp'] ?: $business['phone'], '+');
@endphp

<div class="simo-brand-footer grid max-w-[360px] content-start gap-3 rounded-xl border border-[#e9decc] bg-[#F1EADF] p-5 text-sm text-gray-800 max-1060:max-w-full">
    <div class="flex items-center gap-3">
        <img src="{{ asset('vendor/simo-services/images/logo-mark.png') }}" alt="{{ $business['name'] }}" class="h-10 w-10 rounded-lg bg-white p-1" />

        <div>
            <p class="text-base font-bold text-navyBlue">{{ $business['name'] }}</p>
            <p class="text-xs text-gray-600">@lang('simo-services::app.shop.brand.tagline')</p>
        </div>
    </div>

    <p class="text-xs leading-relaxed text-gray-600">
        <span class="font-semibold text-navyBlue">@lang('simo-services::app.shop.brand.quality-title')</span> — @lang('simo-services::app.shop.brand.quality-text')
    </p>

    <div class="space-y-1 text-xs text-gray-700">
        <p>
            <span class="font-semibold text-navyBlue">@lang('simo-services::app.shop.common.address-label'):</span>
            {{ $business['address'] }}
        </p>

        <p>
            <span class="font-semibold text-navyBlue">@lang('simo-services::app.shop.common.phone-label'):</span>
            <a href="tel:{{ $telHref }}" class="font-semibold text-navyBlue underline">{{ $business['phone'] }}</a>
        </p>
    </div>

    <div class="pt-1">
        @include('simo-services::shop.partials.whatsapp-button')
    </div>
</div>
