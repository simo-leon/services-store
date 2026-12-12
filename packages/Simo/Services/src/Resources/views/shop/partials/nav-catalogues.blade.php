@if (($variant ?? 'desktop') === 'mobile')
    <a href="{{ route('simo.services.index') }}" class="flex items-center justify-between px-6 py-2 text-base font-medium text-gray-900 hover:bg-gray-100">
        @lang('simo-services::app.shop.nav.services')
    </a>

    <a href="{{ route('simo.estimator.index') }}" class="flex items-center justify-between px-6 py-2 text-base font-medium text-gray-900 hover:bg-gray-100">
        @lang('simo-services::app.shop.nav.estimator')
    </a>

    <a href="{{ route('simo.catalogues.index') }}" class="flex items-center justify-between px-6 py-2 text-base font-medium text-amber-600 hover:bg-gray-100">
        @lang('simo-services::app.shop.nav.catalogues')

        <span class="rounded bg-amber-500 px-2 py-0.5 text-[10px] font-bold uppercase text-white">PDF</span>
    </a>

    <a href="{{ route('simo.reservations.track') }}" class="flex items-center justify-between px-6 py-2 text-base font-medium text-gray-900 hover:bg-gray-100">
        @lang('simo-services::app.shop.nav.track')
    </a>

    <a href="{{ route('simo.reservations.create') }}" class="mx-6 my-2 block rounded-md bg-amber-500 px-4 py-2 text-center text-sm font-semibold text-white hover:bg-amber-600">
        @lang('simo-services::app.shop.nav.reservation')
    </a>
@else
    <div class="group relative flex h-[77px] shrink-0 items-center border-b-4 border-transparent hover:border-b-4 hover:border-navyBlue">
        <a href="{{ route('simo.services.index') }}" class="inline-block whitespace-nowrap px-4 uppercase">
            @lang('simo-services::app.shop.nav.services')
        </a>
    </div>

    <div class="group relative flex h-[77px] shrink-0 items-center border-b-4 border-transparent hover:border-b-4 hover:border-navyBlue">
        <a href="{{ route('simo.estimator.index') }}" class="inline-block whitespace-nowrap px-4 uppercase">
            @lang('simo-services::app.shop.nav.estimator')
        </a>
    </div>

    <div class="group relative flex h-[77px] shrink-0 items-center border-b-4 border-transparent hover:border-b-4 hover:border-navyBlue">
        <a href="{{ route('simo.catalogues.index') }}" class="inline-block whitespace-nowrap px-5 font-semibold uppercase text-amber-600">
            @lang('simo-services::app.shop.nav.catalogues')
        </a>
    </div>

    <div class="flex h-[77px] shrink-0 items-center px-2">
        <a href="{{ route('simo.reservations.create') }}" class="simo-header-book">
            @lang('simo-services::app.shop.nav.reservation')
        </a>
    </div>
@endif
