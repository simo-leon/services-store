@php
    $whatsappNumber = core()->getConfigData('general.services.business.whatsapp_number');
@endphp

@if (! empty($whatsappNumber))
    <a
        href="https://wa.me/{{ $whatsappNumber }}{{ isset($message) ? '?text='.urlencode($message) : '' }}"
        target="_blank"
        rel="noopener"
        class="inline-flex items-center gap-2 rounded-md bg-green-600 px-4 py-2 text-sm font-medium text-white hover:bg-green-700"
    >
        @lang('simo-services::app.shop.common.whatsapp')
    </a>
@endif
