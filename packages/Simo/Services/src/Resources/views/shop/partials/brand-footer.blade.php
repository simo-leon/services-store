@php
    $footerPhone = core()->getConfigData('general.services.business.whatsapp_number');
@endphp

<div class="bg-darlux-navy text-white">
    <div class="mx-auto flex max-w-7xl flex-col gap-4 px-4 py-8 md:flex-row md:items-center md:justify-between">
        <div class="flex items-center gap-4">
            <img src="{{ asset('vendor/simo-services/images/logo-mark.png') }}" alt="DarLux" class="h-12 w-12 rounded-lg bg-white p-1" />

            <div>
                <p class="text-lg font-bold">DarLux</p>
                <p class="text-sm text-gray-300">@lang('simo-services::app.shop.brand.tagline')</p>
                <p class="mt-1 text-xs text-gray-400">@lang('simo-services::app.shop.brand.quality-title') — @lang('simo-services::app.shop.brand.quality-text')</p>
            </div>
        </div>

        <div class="text-sm">
            <p>
                <span class="text-gray-400">@lang('simo-services::app.shop.common.address-label'):</span>
                @lang('simo-services::app.shop.common.address')
            </p>

            <p class="mt-1">
                <span class="text-gray-400">@lang('simo-services::app.shop.common.phone-label'):</span>
                @if (! empty($footerPhone))
                    <a href="tel:+{{ $footerPhone }}" class="font-semibold underline">@lang('simo-services::app.shop.common.phone')</a>
                @else
                    @lang('simo-services::app.shop.common.phone')
                @endif
            </p>

            <p class="mt-2">
                @include('simo-services::shop.partials.whatsapp-button')
            </p>
        </div>
    </div>

    <div class="border-t border-white/10">
        <div class="mx-auto flex max-w-7xl flex-wrap gap-x-6 gap-y-2 px-4 py-4 text-sm">
            <a href="{{ route('simo.services.index') }}" class="hover:underline">@lang('simo-services::app.shop.nav.services')</a>
            <a href="{{ route('simo.catalogues.index') }}" class="font-semibold text-amber-400 hover:underline">@lang('simo-services::app.shop.nav.catalogues')</a>
            <a href="{{ route('simo.reservations.create') }}" class="hover:underline">@lang('simo-services::app.shop.nav.reservation')</a>
            <a href="{{ route('simo.pages.how-it-works') }}" class="hover:underline">@lang('simo-services::app.shop.nav.how-it-works')</a>
            <a href="{{ route('simo.pages.realisations') }}" class="hover:underline">@lang('simo-services::app.shop.nav.realisations')</a>
        </div>
    </div>
</div>
