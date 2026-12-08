@if (($variant ?? 'desktop') === 'mobile')
    <a href="{{ route('simo.catalogues.index') }}" class="flex items-center justify-between px-6 py-2 text-base font-medium text-amber-600 hover:bg-gray-100">
        @lang('simo-services::app.shop.nav.catalogues')

        <span class="rounded bg-amber-500 px-2 py-0.5 text-[10px] font-bold uppercase text-white">PDF</span>
    </a>
@else
    <div class="group relative flex h-[77px] items-center border-b-4 border-transparent hover:border-b-4 hover:border-navyBlue">
        <a href="{{ route('simo.catalogues.index') }}" class="inline-block px-5 font-semibold uppercase text-amber-600">
            @lang('simo-services::app.shop.nav.catalogues')
        </a>
    </div>
@endif
