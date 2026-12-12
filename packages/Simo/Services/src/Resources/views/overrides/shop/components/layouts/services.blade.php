{{-- Squidlux override of the core features strip: the demo section content
     (free shipping / EMI / returns / 24-7 support) contradicts the real
     business, so the strip shows the actual Squidlux facts from the
     package translations instead of the database section options. --}}

{!! view_render_event('bagisto.shop.layout.features.before') !!}

@php
    $features = [
        ['icon' => 'icon-dollar-sign', 'key' => 'cod'],
        ['icon' => 'icon-pen', 'key' => 'quote'],
        ['icon' => 'icon-location', 'key' => 'install'],
        ['icon' => 'icon-truck', 'key' => 'delivery'],
    ];
@endphp

<!-- Features -->
<div class="container mt-20 max-lg:px-8 max-md:mt-10 max-md:px-4">
    <div class="max-md:max-y-6 flex justify-center gap-6 max-lg:flex-wrap max-md:grid max-md:grid-cols-2 max-md:gap-x-2.5 max-md:text-center">
        @foreach ($features as $feature)
            <div class="flex items-center gap-5 bg-white max-md:grid max-md:gap-2.5 max-sm:gap-1 max-sm:px-2">
                <span
                    class="{{ $feature['icon'] }} flex h-[60px] w-[60px] items-center justify-center rounded-full border border-black bg-white p-2.5 text-4xl text-navyBlue max-md:m-auto max-md:h-16 max-md:w-16 max-sm:h-10 max-sm:w-10 max-sm:text-2xl"
                    role="presentation"
                >
                </span>

                <div class="max-lg:grid max-lg:justify-center">
                    <p class="font-dmserif text-base font-medium max-md:text-xl max-sm:text-sm">
                        @lang('simo-services::app.shop.features.'.$feature['key'].'-title')
                    </p>

                    <p class="mt-2.5 max-w-[217px] text-sm font-medium text-zinc-500 max-md:mt-0 max-md:text-base max-sm:text-xs">
                        @lang('simo-services::app.shop.features.'.$feature['key'].'-text')
                    </p>
                </div>
            </div>
        @endforeach
    </div>
</div>

{!! view_render_event('bagisto.shop.layout.features.after') !!}
